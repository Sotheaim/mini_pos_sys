@extends('layouts.admin')

@section('content')
<h3>Branches</h3>

<!-- Add / Edit Form -->
<form method="POST" action="{{ isset($editBranch) ? '/branches/'.$editBranch->id : '/branches' }}" class="row g-2 mb-4">
    @csrf
    @if(isset($editBranch)) @method('PUT') @endif
    <div class="col-md-3">
        <input type="text" name="name" class="form-control" placeholder="Branch Name" required value="{{ $editBranch->name ?? '' }}">
    </div>
    <div class="col-md-3">
        <input type="text" name="phone" class="form-control" placeholder="Phone" value="{{ $editBranch->phone ?? '' }}">
    </div>
    <div class="col-md-4">
        <input type="text" name="address" class="form-control" placeholder="Address" value="{{ $editBranch->address ?? '' }}">
    </div>
    <div class="col-md-2">
        <button type="submit" class="btn btn-primary w-100">{{ isset($editBranch) ? 'Update' : 'Add' }}</button>
    </div>
</form>

<!-- Table -->
<table class="table table-striped table-hover text-white">
    <thead>
        <tr>
            <th>Name</th><th>Phone</th><th>Address</th><th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($branches as $b)
        <tr>
            <td>{{ $b->name }}</td>
            <td>{{ $b->phone }}</td>
            <td>{{ $b->address }}</td>
            <td>
                <a href="/branches/{{ $b->id }}/edit" class="btn btn-primary btn-sm">Edit</a>
                <form method="POST" action="/branches/{{ $b->id }}" class="d-inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
