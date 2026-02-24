<!DOCTYPE html>
<html>
<head>
    <title>Beauty Hub Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { background:#f4f6f9; }
        .sidebar {
            width:250px;
            height:100vh;
            background:#111827;
            position:fixed;
            color:white;
        }
        .sidebar a {
            display:block;
            padding:12px;
            color:white;
            text-decoration:none;
        }
        .sidebar a:hover {
            background:#1f2937;
        }
        .content {
            margin-left:260px;
            padding:20px;
        }
        .card-box {
            border-radius:10px;
            padding:20px;
            color:white;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h4 class="p-3">Beauty Hub</h4>
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <a href="{{ route('admin.users') }}">Users</a>
    <a href="{{ route('admin.brands') }}">Brands</a>
    <a href="{{ route('admin.categories') }}">Categories</a>
    <a href="{{ route('admin.subcategories.index') }}">SubCategories</a>
    <a href="{{ route('admin.products.index') }}">Products</a>
    <a href="{{ route('admin.orders.index') }}">Orders</a>
    <a href="{{ route('admin.coupons.index') }}">Coupons</a>

    <form action="{{ route('admin.logout') }}" method="POST" class="mt-4">
    @csrf
    <button type="submit" 
            class="btn btn-danger w-100"
            onclick="return confirm('Are you sure you want to logout?')">
        Logout
    </button>
    </form>

    <a href="{{ url('/') }}" class="btn btn-secondary w-100 mt-2">View Site</a>

</div>

<div class="content">
    @yield('content')
</div>

</body>
</html>
