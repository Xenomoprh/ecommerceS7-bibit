<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductSpecification;
use App\Models\ProductImage;
use App\Helpers\ImageHelper;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category', 'images')->paginate(10);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(StoreProductRequest $request)
    {
        try {
            $validated = $request->validated();

            $validated['slug'] = Str::slug($validated['name']);
            
            // Create product first
            $product = Product::create($validated);

            // Handle multiple images
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $index => $image) {
                    $path = ImageHelper::convertToWebp($image);
                    ProductImage::create([
                        'product_id' => $product->id,
                        'image_path' => $path,
                        'is_primary' => $index === 0,
                        'order' => $index,
                    ]);
                }
                
                // Update legacy image field with first image
                $firstImagePath = ProductImage::where('product_id', $product->id)
                                              ->where('is_primary', true)
                                              ->value('image_path');
                if ($firstImagePath) {
                    $product->update(['image' => $firstImagePath]);
                }
            }

            return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan!');
        } catch (\Exception $e) {
            \Log::error('Product creation failed: ' . $e->getMessage(), ['exception' => $e]);
            return back()->with('error', 'Gagal menambahkan produk: ' . $e->getMessage())->withInput();
        }
    }

    public function show(string $id)
    {
        $product = Product::with('specifications', 'category', 'images')->findOrFail($id);
        return view('admin.products.show', compact('product'));
    }

    public function edit(string $id)
    {
        $product = Product::with('specifications', 'images')->findOrFail($id);
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(UpdateProductRequest $request, string $id)
    {
        try {
            $product = Product::findOrFail($id);

            $validated = $request->validated();

            $validated['slug'] = Str::slug($validated['name']);

            \Log::info('Product update started', ['product_id' => $id, 'has_files' => $request->hasFile('images')]);

            // Handle new images
            if ($request->hasFile('images')) {
                \Log::info('Processing images', ['count' => count($request->file('images'))]);
                
                // Delete old images
                foreach ($product->images as $oldImage) {
                    \Storage::disk('public')->delete($oldImage->image_path);
                }
                ProductImage::where('product_id', $product->id)->delete();
                
                // Add new images
                foreach ($request->file('images') as $index => $image) {
                    try {
                        $path = ImageHelper::convertToWebp($image);
                        \Log::info('Image converted', ['index' => $index, 'path' => $path]);
                        
                        ProductImage::create([
                            'product_id' => $product->id,
                            'image_path' => $path,
                            'is_primary' => $index === 0,
                            'order' => $index,
                        ]);
                    } catch (\Exception $e) {
                        \Log::error('Image conversion error', ['error' => $e->getMessage(), 'file' => $image->getClientOriginalName()]);
                        throw $e;
                    }
                }
                
                // Update legacy image field
                $validated['image'] = ProductImage::where('product_id', $product->id)
                                                ->where('is_primary', true)
                                                ->value('image_path');
                \Log::info('Images processed successfully', ['count' => count($request->file('images'))]);
            } else {
                \Log::info('No images to process');
            }

            $product->update($validated);

            // Update specifications
            ProductSpecification::where('product_id', $product->id)->delete();
            
            if ($request->has('specifications')) {
                foreach ($request->specifications as $spec) {
                    if (!empty($spec['key']) && !empty($spec['value'])) {
                        ProductSpecification::create([
                            'product_id' => $product->id,
                            'key' => $spec['key'],
                            'value' => $spec['value'],
                        ]);
                    }
                }
            }

            return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui!');
        } catch (\Exception $e) {
            \Log::error('Product update failed: ' . $e->getMessage(), ['exception' => $e]);
            return back()->with('error', 'Gagal memperbarui produk: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);
        
        // Delete specifications
        ProductSpecification::where('product_id', $product->id)->delete();
        
        // Delete images
        foreach ($product->images as $image) {
            \Storage::disk('public')->delete($image->image_path);
        }
        ProductImage::where('product_id', $product->id)->delete();
        
        // Delete legacy image field
        if ($product->image) {
            \Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus!');
    }
}
