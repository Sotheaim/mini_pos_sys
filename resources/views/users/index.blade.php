@extends('layouts.admin')

@section('content')
<h3>Users</h3>

<form method="POST" action="{{ isset($editUser) ? '/users/'.$editUser->id : '/users' }}" class="row g-2 mb-4">
    @csrf
    @if(isset($editUser)) @method('PUT') @endif
    <div class="col-md-3">
        <select name="branch_id" class="form-select" required>
            @foreach($branches as $b)
                <option value="{{ $b->id }}" {{ isset($editUser) && $editUser->branch_id==$b->id ? 'selected':'' }}>{{ $b->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <input type="text" name="username" class="form-control" placeholder="Username" required value="{{ $editUser->username ?? '' }}">
    </div>
    <div class="col-md-3">
        <input type="password" name="password" class="form-control" placeholder="{{ isset($editUser) ? 'New Password':'Password' }}">
    </div>
    <div class="col-md-3">
        <button type="submit" class="btn btn-primary w-100">{{ isset($editUser) ? 'Update' : 'Add' }}</button>
    </div>
</form>

<table class="table table-striped table-hover text-white">
    <thead>
        <tr>
            <th>Username</th><th>Branch</th><th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($users as $u)
        <tr>
            <td>{{ $u->username }}</td>
            <td>{{ $u->branch->name }}</td>
            <td>
                <a href="/users/{{ $u->id }}/edit" class="btn btn-primary btn-sm">Edit</a>
                <form method="POST" action="/users/{{ $u->id }}" class="d-inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
