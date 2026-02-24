@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <h3>My Orders</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($orders->isEmpty())
        <div class="alert alert-info">
            You have not placed any orders yet.
        </div>
    @else

        @foreach($orders as $order)
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between">
                    <div>
                        <strong>Order #{{ $order->id }}</strong><br>
                        <small>{{ $order->created_at->format('d M Y, h:i A') }}</small>
                    </div>

                    <div>
    <span class="badge 
        @if($order->order_status == 'pending') bg-warning text-dark
        @elseif($order->order_status == 'cancelled') bg-danger
        @else bg-success
        @endif">
        {{ ucfirst($order->order_status) }}
    </span>

    @if($order->order_status == 'pending')
        <form action="{{ route('order.cancel', $order->id) }}" 
              method="POST" 
              class="d-inline">
            @csrf
            <button class="btn btn-sm btn-danger ms-2"
                onclick="return confirm('Are you sure you want to cancel this order?')">
                Cancel
            </button>
        </form>
    @endif
</div>
                    
                </div>

                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Qty</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                                <tr>
                                    <td>{{ $item->product->name ?? 'Product Deleted' }}</td>
                                    <td>₹{{ number_format($item->price,2) }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>₹{{ number_format($item->price * $item->quantity,2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="text-end">
                        <h5>Total: ₹{{ number_format($order->total_amount,2) }}</h5>
                    </div>

                </div>
            </div>
        @endforeach

    @endif

</div>
@endsection