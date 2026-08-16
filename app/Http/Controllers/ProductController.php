<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use \App\Models\Product;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('Dashboard.items', compact('products'));
    }
    public function index_2()
    {
        $products = Product::all();
        return view('products', compact('products'));
    }
    public function index_3()
    {
        $products = Product::all();
        return view('welcome', compact('products'));
    }

    public function create()
    {
        return view('Dashboard.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'photo' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        if ($request->hasFile('photo')) {
            try {
                // Store the image
                $path = $request->file('photo')->store('products', 'public');
                
                // Log the storage path
                \Log::info('Image stored at: ' . $path);
                \Log::info('Full path: ' . storage_path('app/public/' . $path));
                
                // Verify the file exists
                if (!Storage::disk('public')->exists($path)) {
                    \Log::error('Failed to store image at: ' . $path);
                    return back()->with('error', 'Failed to store the image.');
                }
                
                $validated['photo'] = $path;
            } catch (\Exception $e) {
                \Log::error('Image storage error: ' . $e->getMessage());
                return back()->with('error', 'Error storing image: ' . $e->getMessage());
            }
        }

        $product = Product::create($validated);
        \Log::info('Product created with image path: ' . $product->photo);

        return redirect()->route('products.index')->with('success', 'Product added successfully!');
    }
}
