<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Branch;

class UserController extends Controller
{
    public function index()
    {
        return view('users.index', [
            'users' => User::with('branch')->get(),
            'branches' => Branch::all()
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->only('username','branch_id');
        $data['password'] = bcrypt($request->password);
        User::create($data);
        return redirect('/users')->with('success','User added successfully!');
    }

    public function edit($id)
    {
        return view('users.index', [
            'users' => User::with('branch')->get(),
            'branches' => Branch::all(),
            'editUser' => User::findOrFail($id)
        ]);
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $user->username = $request->username;
        $user->branch_id = $request->branch_id;
        if($request->password) $user->password = bcrypt($request->password);
        $user->save();
        return redirect('/users')->with('success','User updated successfully!');
    }

    public function destroy($id)
    {
        User::findOrFail($id)->delete();
        return redirect('/users')->with('success','User deleted successfully!');
    }
}
