<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function landing()
    {
        return view('landing');
    }

    public function index(Request $request)
    {
        $categories = Category::all();
        $products = Product::query()->with(['category', 'images']);

        if ($request->has('category') && $request->category != '') {
            $category = Category::where('slug', $request->category)->first();
            if ($category) {
                $products->where('category_id', $category->id);
            }
        }

        if ($request->has('search') && $request->search != '') {
            $products->where('name', 'like', '%' . $request->search . '%')
                     ->orWhere('description', 'like', '%' . $request->search . '%');
        }

        $products = $products->paginate(12);

        return view('products.index', compact('products', 'categories'));
    }

    public function show($slug)
    {
        $product = Product::where('slug', $slug)->with(['specifications', 'category', 'images', 'orderItems'])->firstOrFail();
        $relatedProducts = Product::where('category_id', $product->category_id)
                                   ->where('id', '!=', $product->id)
                                   ->with(['category', 'images'])
                                   ->limit(4)
                                   ->get();

        return view('products.show', compact('product', 'relatedProducts'));
    }
}
