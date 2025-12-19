@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <h3 class="mb-3 text-primary">Point of Sale</h3>

    {{-- Messages --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="row">
        <!-- PRODUCTS -->
        <div class="col-md-7">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    Products
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>Name</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th width="150">Qty</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($products as $p)
                            <tr>
                                <td>{{ $p->name }}</td>
                                <td>${{ number_format($p->price,2) }}</td>
                                <td>{{ $p->stock }}</td>
                                <td>
                                    <form method="POST" action="/pos/add-item" class="d-flex">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $p->id }}">
                                        <input type="number" name="qty" value="1" min="1" max="{{ $p->stock }}" class="form-control form-control-sm me-1">
                                </td>
                                <td>
                                        <button class="btn btn-primary btn-sm">Add</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- CART -->
        <div class="col-md-5">
            <div class="card shadow">
                <div class="card-header bg-dark text-white">
                    Cart
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="table-secondary">
                            <tr>
                                <th>Item</th>
                                <th>Qty</th>
                                <th>Total</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $grandTotal = 0; @endphp
                            @foreach($cart as $item)
                                @php
                                    $lineTotal = $item['qty'] * $item['price'];
                                    $grandTotal += $lineTotal;
                                @endphp
                                <tr>
                                    <td>{{ $item['name'] }}</td>
                                    <td>{{ $item['qty'] }}</td>
                                    <td>${{ number_format($lineTotal,2) }}</td>
                                    <td>
                                        <form method="POST" action="/pos/remove-item/{{ $item['id'] }}">
                                            @csrf
                                            <button class="btn btn-danger btn-sm">X</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach

                            <tr class="fw-bold table-dark">
                                <td colspan="2">TOTAL</td>
                                <td colspan="2">${{ number_format($grandTotal,2) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="card-footer">
                    <form method="POST" action="/pos/checkout">
                        @csrf
                        <div class="row g-2">
                            <div class="col-md-6">
                                <input type="number" name="paid" step="0.01" class="form-control" placeholder="Paid amount" required>
                            </div>
                            <div class="col-md-6">
                                <button class="btn btn-success w-100">Checkout</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
