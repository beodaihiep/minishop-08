@extends('layouts.admin')

@section('title', 'Products - MiniShop Admin')
@section('page_heading', 'Products Management')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary">Them moi</a>
</div>

<!-- fake data P07; thay Eloquent P09–11 -->
<div class="table-responsive">
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td>iPhone 14 Pro</td>
                <td>Electronics</td>
                <td>25,000,000</td>
                <td>
                    <button class="btn btn-sm btn-warning">Edit</button>
                    <button class="btn btn-sm btn-danger">Delete</button>
                </td>
            </tr>
            <tr>
                <td>2</td>
                <td>T-Shirt</td>
                <td>Clothing</td>
                <td>200,000</td>
                <td>
                    <button class="btn btn-sm btn-warning">Edit</button>
                    <button class="btn btn-sm btn-danger">Delete</button>
                </td>
            </tr>
        </tbody>
    </table>
</div>
@endsection
