@extends('layouts.admin')

@section('content')
<h3>Sale Items</h3>

<!-- Add / Edit Form -->
<form method="POST" action="{{ isset($editItem) ? '/sale-items/'.$editItem->id : '/sale-items' }}" class="row g-2 mb-4">
    @csrf
    @if(isset($editItem)) @method('PUT') @endif

    <div class="col-md-3">
        <select name="sale_id" class="form-select" required>
            @foreach($sales as $s)
                <option value="{{ $s->id }}" {{ isset($editItem) && $editItem->sale_id==$s->id ? 'selected':'' }}>
                    {{ $s->id }} - {{ $s->date_time }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-3">
        <select name="product_id" class="form-select" required>
            @foreach($products as $p)
                <option value="{{ $p->id }}" {{ isset($editItem) && $editItem->product_id==$p->id ? 'selected':'' }}>
                    {{ $p->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-2">
        <input type="number" name="qty" class="form-control" placeholder="Qty" value="{{ $editItem->qty ?? '' }}">
    </div>

    <div class="col-md-2">
        <input type="number" step="0.01" name="cost" class="form-control" placeholder="Cost" value="{{ $editItem->cost ?? '' }}">
    </div>

    <div class="col-md-2">
        <input type="number" step="0.01" name="price" class="form-control" placeholder="Price" value="{{ $editItem->price ?? '' }}">
    </div>

    <div class="col-md-1">
        <button class="btn btn-primary w-100">{{ isset($editItem) ? 'Update' : 'Add' }}</button>
    </div>
</form>

<table class="table table-striped table-hover text-white">
    <thead>
        <tr>
            <th>Sale ID</th>
            <th>Product</th>
            <th>Qty</th>
            <th>Cost</th>
            <th>Price</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($saleItems as $item)
        <tr>
            <td>{{ $item->sale_id }}</td>
            <td>{{ $item->product->name }}</td>
            <td>{{ $item->qty }}</td>
            <td>{{ $item->cost }}</td>
            <td>{{ $item->price }}</td>
            <td>
                <a href="/sale-items/{{ $item->id }}/edit" class="btn btn-primary btn-sm">Edit</a>
                <form method="POST" action="/sale-items/{{ $item->id }}" class="d-inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
