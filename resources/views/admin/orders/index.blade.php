@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <h3>All Orders</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Total</th>
                <th>Status</th>
                <th>Change Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
                <tr>
                    <td>#{{ $order->id }}</td>
                    <td>{{ $order->user->name ?? 'User Deleted' }}</td>
                    <td>₹{{ number_format($order->total_amount,2) }}</td>
                    <td>
                        <span class="badge 
                            @if($order->order_status == 'pending') bg-warning text-dark
                            @elseif($order->order_status == 'cancelled') bg-danger
                            @elseif($order->order_status == 'shipped') bg-info
                            @else bg-success
                            @endif">
                            {{ ucfirst($order->order_status) }}
                        </span>
                    </td>
                    <td>
                        <form action="{{ route('admin.orders.status', $order->id) }}" method="POST">
                            @csrf
                            <select name="status" class="form-select form-select-sm">
                                <option value="pending">Pending</option>
                                <option value="shipped">Shipped</option>
                                <option value="delivered">Delivered</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                            <button class="btn btn-sm btn-primary mt-1">Update</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

</div>
@endsection