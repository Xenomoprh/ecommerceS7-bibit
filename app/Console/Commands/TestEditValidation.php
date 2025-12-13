<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use App\Http\Requests\UpdateProductRequest;

class TestEditValidation extends Command
{
    protected $signature = 'app:test-edit-validation';
    protected $description = 'Test edit product validation';

    public function handle()
    {
        $this->info('Testing UpdateProductRequest validation...');

        $request = new UpdateProductRequest();

        // Check the unique rule format
        $rules = $request->rules();
        
        $this->info('Current unique rule for name:');
        $this->line('  ' . $rules['name']);
        
        $this->info("\nExpected format should be:");
        $this->line('  required|string|max:255|unique:products,name,{ID}');
        
        // Test the rule generation
        $this->info("\nTesting route parameter extraction...");
        
        // Manually test what the rule should be
        $productId = 1;
        $expectedRule = 'required|string|max:255|unique:products,name,' . $productId;
        
        $this->info("For Product ID 1:");
        $this->line("  Expected: $expectedRule");
        $this->line("  Current:  " . $rules['name']);
        
        if (strpos($rules['name'], ',' . $productId) !== false) {
            $this->info('✓ ID correctly included in unique rule');
        } else {
            $this->warn('⚠ ID might not be correctly included');
        }
    }
}
