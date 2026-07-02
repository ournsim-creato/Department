<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {

        // $products = Product::all();  // fetch all products data (Old way without category relationship)
        $products = Product::with('category')->get();  // 'category' come from function category() in Product model
        $categories = Category::all();
        return view('products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();  // fetch all categories data 
        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'category_id' => 'required|exists:categories,id',
            'year' => 'required|integer|between:1,4',
            'image' => 'nullable|image',
            'price' => 'nullable|numeric|min:0',
        ]);

        $data['price'] = $data['price'] ?? 0;

        if ($request->hasFile('image')) {
            $filename = $request->file('image')->getClientOriginalName();
            $data['image'] = $request->file('image')->storeAs(
                'products',
                $filename,
                'public'
            );
        }

        Product::create($data);

        return redirect()->route('products.index');
    }

    public function edit(Product $product)
    {
        $categories = Category::all(); // fetch all categories data
        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'category_id' => 'required|exists:categories,id',
            'year' => 'required|integer|between:1,4',
            'image' => 'nullable|image',
            'price' => 'nullable|numeric|min:0',
        ]);

        $data['price'] = $data['price'] ?? 0;

        if ($request->hasFile('image')) {

            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }

            $filename = $request->file('image')->getClientOriginalName();
            $data['image'] = $request->file('image')->storeAs(
                'products',
                $filename,
                'public'
            );
        }

        $product->update($data);

        return redirect()->route('products.index');
    }

    public function destroy(Product $product)
    {

        $product->delete();

        return redirect()->route('products.index');
    }
}
