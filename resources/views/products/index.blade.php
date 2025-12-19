@extends('layouts.admin')

@section('content')
<h3>Products</h3>

<form method="POST" action="{{ isset($editProduct) ? '/products/'.$editProduct->id : '/products' }}" class="row g-2 mb-4">
    @csrf
    @if(isset($editProduct)) @method('PUT') @endif
    <div class="col-md-3">
        <input type="text" name="name" class="form-control" placeholder="Product Name" required value="{{ $editProduct->name ?? '' }}">
    </div>
    <div class="col-md-3">
        <select name="category_id" class="form-select" required>
            @foreach($categories as $c)
                <option value="{{ $c->id }}" {{ isset($editProduct) && $editProduct->category_id==$c->id ? 'selected':'' }}>{{ $c->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <input type="number" step="0.01" name="cost" class="form-control" placeholder="Cost" value="{{ $editProduct->cost ?? '' }}">
    </div>
    <div class="col-md-2">
        <input type="number" step="0.01" name="price" class="form-control" placeholder="Price" value="{{ $editProduct->price ?? '' }}">
    </div>
    <div class="col-md-1">
        <input type="number" name="stock" class="form-control" placeholder="Stock" value="{{ $editProduct->stock ?? '' }}">
    </div>
    <div class="col-md-1">
        <button class="btn btn-primary w-100">{{ isset($editProduct) ? 'Update' : 'Add' }}</button>
    </div>
</form>

<table class="table table-striped table-hover text-white">
    <thead>
        <tr>
            <th>Name</th><th>Category</th><th>Cost</th><th>Price</th><th>Stock</th><th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($products as $p)
        <tr>
            <td>{{ $p->name }}</td>
            <td>{{ $p->category->name }}</td>
            <td>{{ $p->cost }}</td>
            <td>{{ $p->price }}</td>
            <td>{{ $p->stock }}</td>
            <td>
                <a href="/products/{{ $p->id }}/edit" class="btn btn-primary btn-sm">Edit</a>
                <form method="POST" action="/products/{{ $p->id }}" class="d-inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
