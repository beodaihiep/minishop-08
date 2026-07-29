@extends('layouts.admin')

@section('title', 'Categories - MiniShop Admin')
@section('page_heading', 'Categories Management')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">Them moi</a>
</div>

<!-- fake data P07; thay Eloquent P09–11 -->
<div class="table-responsive">
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td>Electronics</td>
                <td>Electronic devices and gadgets</td>
                <td>
                    <button class="btn btn-sm btn-warning">Edit</button>
                    <button class="btn btn-sm btn-danger">Delete</button>
                </td>
            </tr>
            <tr>
                <td>2</td>
                <td>Clothing</td>
                <td>Apparel and fashion items</td>
                <td>
                    <button class="btn btn-sm btn-warning">Edit</button>
                    <button class="btn btn-sm btn-danger">Delete</button>
                </td>
            </tr>
        </tbody>
    </table>
</div>
@endsection
