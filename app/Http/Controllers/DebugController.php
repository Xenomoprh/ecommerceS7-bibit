<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DebugController extends Controller
{
    public function testForm(Request $request)
    {
        if ($request->isMethod('get')) {
            return view('debug.test-form');
        }

        try {
            // Simulate form submission
            $data = $request->all();
            
            return response()->json([
                'success' => true,
                'message' => 'Form data received',
                'data' => $data,
                'has_files' => $request->allFiles(),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ], 500);
        }
    }
}
