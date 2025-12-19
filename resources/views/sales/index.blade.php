@extends('layouts.admin')

@section('content')
<h3>Sales</h3>

<!-- Success message -->
@if(session('success'))
<div class="alert alert-success mt-2">
    {{ session('success') }}
</div>
@endif

<!-- Add / Edit Sale Form -->
<form method="POST" action="{{ isset($editSale) ? url('/sales/'.$editSale->id) : url('/sales') }}" class="row g-2 mb-4">
    @csrf
    @if(isset($editSale)) @method('PUT') @endif

    <div class="col-md-3">
        <input type="datetime-local" name="date_time" class="form-control" required
               value="{{ isset($editSale) ? \Carbon\Carbon::parse($editSale->date_time)->format('Y-m-d\TH:i') : '' }}">
    </div>
    <div class="col-md-3">
        <select name="user_id" class="form-select" required>
            @foreach($users as $u)
                <option value="{{ $u->id }}" {{ isset($editSale) && $editSale->user_id==$u->id ? 'selected' : '' }}>
                    {{ $u->username }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <input type="number" step="0.01" name="total" class="form-control" placeholder="Total"
               value="{{ $editSale->total ?? '' }}" required>
    </div>
    <div class="col-md-2">
        <input type="number" step="0.01" name="paid" class="form-control" placeholder="Paid"
               value="{{ $editSale->paid ?? '' }}" required>
    </div>
    <div class="col-md-2">
        <button type="submit" class="btn btn-primary w-100">{{ isset($editSale) ? 'Update' : 'Add Sale' }}</button>
    </div>
</form>

<!-- Sales Table -->
<table class="table table-striped table-hover text-white">
    <thead>
    <tr>
        <th>Date</th>
        <th>User</th>
        <th>Total</th>
        <th>Paid</th>
        <th>Actions</th>
    </tr>
    </thead>
    <tbody>
    @foreach($sales as $s)
    <tr>
        <td>{{ $s->date_time }}</td>
        <td>{{ $s->user->username ?? 'N/A' }}</td>
        <td>{{ $s->total }}</td>
        <td>{{ $s->paid }}</td>
        <td>
            <a href="{{ url('/sales/'.$s->id.'/edit') }}" class="btn btn-primary btn-sm">Edit</a>
            <form method="POST" action="{{ url('/sales/'.$s->id) }}" class="d-inline">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
    </tbody>
</table>
@endsection
