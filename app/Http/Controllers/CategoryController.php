<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        return view('categories.index', ['categories' => Category::all()]);
    }

    public function store(Request $request)
    {
        Category::create($request->only('name'));
        return redirect('/categories')->with('success','Category added successfully!');
    }

    public function edit($id)
    {
        return view('categories.index', [
            'categories' => Category::all(),
            'editCategory' => Category::findOrFail($id)
        ]);
    }

    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);
        $category->update($request->only('name'));
        return redirect('/categories')->with('success','Category updated successfully!');
    }

    public function destroy($id)
    {
        Category::findOrFail($id)->delete();
        return redirect('/categories')->with('success','Category deleted successfully!');
    }
}
