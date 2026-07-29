<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MiniShop Admin')</title>
    <!-- Bootstrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .sidebar {
            min-height: 100vh;
            background-color: #343a40;
        }
        .sidebar .nav-link {
            color: #c2c7d0;
        }
        .sidebar .nav-link.active {
            color: #fff;
            background-color: #0d6efd;
            border-radius: 0.25rem;
        }
        .sidebar .nav-link:hover {
            color: #fff;
        }
    </style>
</head>
<body>

<div class="container-fluid flex-grow-1 d-flex p-0">
    <!-- Sidebar -->
    <div class="sidebar p-3 text-white" style="width: 250px;">
        <h3 class="mb-4 text-center">MiniShop</h3>
        <ul class="nav flex-column">
            <li class="nav-item mb-2">
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ route('admin.categories.index') }}" class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">Categories</a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ route('admin.products.index') }}" class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">Products</a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ route('admin.about') }}" class="nav-link {{ request()->routeIs('admin.about') ? 'active' : '' }}">About</a>
            </li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="flex-grow-1 p-4 bg-light">
        <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">
            <h1>@yield('page_heading')</h1>
        </div>
        
        <!-- Flash Messages -->
        @include('partials.flash')
        
        <!-- Dynamic Content -->
        @yield('content')
    </div>
</div>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
