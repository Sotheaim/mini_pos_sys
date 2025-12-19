<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    public function index()
    {
        return view('products.index', [
            'products' => Product::with('category')->get(),
            'categories' => Category::all()
        ]);
    }

    public function store(Request $request)
    {
        Product::create($request->only('name','category_id','cost','price','stock'));
        return redirect('/products')->with('success','Product added successfully!');
    }

    public function edit($id)
    {
        return view('products.index', [
            'products' => Product::with('category')->get(),
            'categories' => Category::all(),
            'editProduct' => Product::findOrFail($id)
        ]);
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $product->update($request->only('name','category_id','cost','price','stock'));
        return redirect('/products')->with('success','Product updated successfully!');
    }

    public function destroy($id)
    {
        Product::findOrFail($id)->delete();
        return redirect('/products')->with('success','Product deleted successfully!');
    }
}
