@extends('layouts.admin')

@section('content')
<h2 class="mb-4">Admin Dashboard</h2>

<div class="row g-4">
    @foreach([
        ['name'=>'Branches','url'=>'/branches'],
        ['name'=>'Users','url'=>'/users'],
        ['name'=>'Categories','url'=>'/categories'],
        ['name'=>'Products','url'=>'/products'],
        ['name'=>'Sales','url'=>'/sales'],
        ['name'=>'Sale Items','url'=>'/sale-items']
    ] as $card)
    <div class="col-md-4">
        <div class="sidebar-card">
            <h3>{{ $card['name'] }}</h3>
            <a href="{{ $card['url'] }}" class="btn btn-primary">Manage</a>
        </div>
    </div>
    @endforeach
</div>
@endsection
