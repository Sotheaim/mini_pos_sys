<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\User;

class SaleController extends Controller
{
    /**
     * Display a listing of the sales.
     */
    public function index()
    {
        return view('sales.index', [
            'sales' => Sale::with('user')->get(),
            'users' => User::all() // For dropdown in Add/Edit form
        ]);
    }

    /**
     * Store a newly created sale in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'date_time' => 'required|date',
            'user_id' => 'required|exists:users,id',
            'total' => 'required|numeric',
            'paid' => 'required|numeric'
        ]);

        Sale::create($request->only('date_time', 'user_id', 'total', 'paid'));

        return redirect('/sales')->with('success', 'Sale added successfully!');
    }

    /**
     * Show the form for editing the specified sale.
     */
    public function edit($id)
    {
        return view('sales.index', [
            'sales' => Sale::with('user')->get(),
            'users' => User::all(),
            'editSale' => Sale::findOrFail($id)
        ]);
    }

    /**
     * Update the specified sale in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'date_time' => 'required|date',
            'user_id' => 'required|exists:users,id',
            'total' => 'required|numeric',
            'paid' => 'required|numeric'
        ]);

        $sale = Sale::findOrFail($id);
        $sale->update($request->only('date_time', 'user_id', 'total', 'paid'));

        return redirect('/sales')->with('success', 'Sale updated successfully!');
    }

    /**
     * Remove the specified sale from storage.
     */
    public function destroy($id)
    {
        Sale::findOrFail($id)->delete();
        return redirect('/sales')->with('success', 'Sale deleted successfully!');
    }
}
