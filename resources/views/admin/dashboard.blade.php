@extends('layouts.admin')

@section('title', 'Dashboard - MiniShop Admin')
@section('page_heading', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card text-bg-primary mb-3">
            <div class="card-body">
                <h5 class="card-title">Categories</h5>
                <p class="card-text fs-3">{{ $stats['categories'] }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-bg-success mb-3">
            <div class="card-body">
                <h5 class="card-title">Products</h5>
                <p class="card-text fs-3">{{ $stats['products'] }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-bg-info mb-3">
            <div class="card-body">
                <h5 class="card-title">Inventory Value</h5>
                <p class="card-text fs-3">{{ number_format($stats['inventory_value'], 0, ',', '.') }} VNĐ</p>
            </div>
        </div>
    </div>
</div>
@endsection
