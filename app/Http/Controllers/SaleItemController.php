<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SaleItem;
use App\Models\Sale;
use App\Models\Product;

class SaleItemController extends Controller
{
    public function index()
    {
        return view('sale_items.index', [
            'saleItems' => SaleItem::with('sale','product')->get(),
            'sales' => Sale::all(),
            'products' => Product::all()
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->only('sale_id','product_id','qty','cost','price');
        SaleItem::create($data);
        return redirect('/sale-items')->with('success','Sale item added successfully!');
    }

    public function edit($id)
    {
        return view('sale_items.index', [
            'saleItems' => SaleItem::with('sale','product')->get(),
            'sales' => Sale::all(),
            'products' => Product::all(),
            'editItem' => SaleItem::findOrFail($id)
        ]);
    }

    public function update(Request $request, $id)
    {
        $item = SaleItem::findOrFail($id);
        $item->update($request->only('sale_id','product_id','qty','cost','price'));
        return redirect('/sale-items')->with('success','Sale item updated successfully!');
    }

    public function destroy($id)
    {
        SaleItem::findOrFail($id)->delete();
        return redirect('/sale-items')->with('success','Sale item deleted successfully!');
    }
}
