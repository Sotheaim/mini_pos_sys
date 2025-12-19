@extends('layouts.admin')

@section('content')
<h3>Categories</h3>

<form method="POST" action="{{ isset($editCategory) ? '/categories/'.$editCategory->id : '/categories' }}" class="row g-2 mb-4">
    @csrf
    @if(isset($editCategory)) @method('PUT') @endif
    <div class="col-md-6">
        <input type="text" name="name" class="form-control" placeholder="Category Name" required value="{{ $editCategory->name ?? '' }}">
    </div>
    <div class="col-md-6">
        <button class="btn btn-primary w-100">{{ isset($editCategory) ? 'Update' : 'Add' }}</button>
    </div>
</form>

<table class="table table-striped table-hover text-white">
    <thead>
        <tr>
            <th>Name</th><th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($categories as $c)
        <tr>
            <td>{{ $c->name }}</td>
            <td>
                <a href="/categories/{{ $c->id }}/edit" class="btn btn-primary btn-sm">Edit</a>
                <form method="POST" action="/categories/{{ $c->id }}" class="d-inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
