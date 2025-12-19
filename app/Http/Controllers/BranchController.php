<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Branch;

class BranchController extends Controller
{
    public function index()
    {
        return view('branches.index', ['branches' => Branch::all()]);
    }

    public function store(Request $request)
    {
        Branch::create($request->only('name','phone','address'));
        return redirect('/branches')->with('success','Branch added successfully!');
    }

    public function edit($id)
    {
        return view('branches.index', [
            'branches' => Branch::all(),
            'editBranch' => Branch::findOrFail($id)
        ]);
    }

    public function update(Request $request, $id)
    {
        $branch = Branch::findOrFail($id);
        $branch->update($request->only('name','phone','address'));
        return redirect('/branches')->with('success','Branch updated successfully!');
    }

    public function destroy($id)
    {
        Branch::findOrFail($id)->delete();
        return redirect('/branches')->with('success','Branch deleted successfully!');
    }
}
