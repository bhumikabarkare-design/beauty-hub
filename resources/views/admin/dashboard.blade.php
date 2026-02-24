@extends('admin.layout')

@section('content')

<h3 class="mb-4">Admin Dashboard</h3>

<div class="row">

    <div class="col-md-3">
        <div class="card-box bg-primary">
            <h6>Total Users</h6>
            <h4>{{ $totalUsers }}</h4>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card-box bg-success">
            <h6>Total Products</h6>
            <h4>{{ $totalProducts }}</h4>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card-box bg-warning">
            <h6>Total Orders</h6>
            <h4>{{ $totalOrders }}</h4>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card-box bg-danger">
            <h6>Today Sales</h6>
            <h4>₹{{ $todaySales }}</h4>
        </div>
    </div>

</div>

<br>

<div class="row">

    <div class="col-md-8">
        <div class="card p-3">
            <h5>Revenue Graph</h5>
            <canvas id="salesChart"></canvas>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-3">
            <h5>Pending Orders</h5>
            <h4>{{ $pendingOrders }}</h4>
        </div>
    </div>

</div>

<br>

<div class="card p-3">
    <h5>Low Stock Products</h5>
    <table class="table">
        <tr>
            <th>Name</th>
            <th>Stock</th>
        </tr>
        @foreach($lowStock as $product)
        <tr>
            <td>{{ $product->name }}</td>
            <td class="text-danger">{{ $product->stock }}</td>
        </tr>
        @endforeach
    </table>
</div>

<br>

<div class="card p-3">
    <h5>Recent Orders</h5>
    @if($recentOrders->count() > 0)
    <table class="table">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Total</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($recentOrders as $order)
            <tr>
                <td><strong>#{{ $order->id }}</strong></td>
                <td>{{ $order->user->name ?? 'Unknown' }}</td>
                <td>₹{{ number_format($order->total_amount, 2) }}</td>
                <td>
                    @if($order->order_status == 'pending')
                        <span class="badge bg-warning">Pending</span>
                    @elseif($order->order_status == 'confirmed')
                        <span class="badge bg-info">Confirmed</span>
                    @elseif($order->order_status == 'cancelled')
                        <span class="badge bg-danger">Cancelled</span>
                    @else
                        <span class="badge bg-success">{{ ucfirst($order->order_status) }}</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <p class="text-muted">No orders yet</p>
    @endif
</div>

<script>
    const ctx = document.getElementById('salesChart');
    
    if(ctx) {
        const monthLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        const salesData = {!! json_encode(array_values($monthlySales->toArray())) !!};

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: monthLabels,
                datasets: [{
                    label: 'Monthly Revenue (₹)',
                    data: salesData,
                    borderColor: '#667eea',
                    backgroundColor: 'rgba(102, 126, 234, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: true
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }
</script>

@endsection
