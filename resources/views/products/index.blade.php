@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>All Products</h3>

    <div class="row">
        @foreach($products as $product)
            <div class="col-md-3 mb-4">
                <div class="card">
                    @if($product->images->first())
                        <img src="{{ asset('uploads/products/'.$product->images->first()->image) }}" class="card-img-top" style="height:160px;object-fit:cover">
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $product->name }}</h5>
                        <p class="mb-1 text-muted">{{ $product->brand->name ?? '-' }}</p>
                        <p class="mb-1 text-muted">{{ $product->category->name ?? '-' }} / {{ $product->subcategory->name ?? '-' }}</p>
                        <p class="fw-bold">₹{{ number_format($product->price,2) }}</p>

                        <form action="{{ route('cart.add') }}" method="POST" class="d-inline">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="quantity" value="1">
                            <button class="btn btn-sm btn-primary">Add to Cart</button>
                        </form>

                        <a href="{{ route('products.show', $product->id) }}" class="btn btn-sm btn-outline-secondary">View</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    
</div>
@endsection
