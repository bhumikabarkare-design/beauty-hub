@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-md-6">
            @if($product->images->first())
                <img src="{{ asset('uploads/products/'.$product->images->first()->image) }}" class="img-fluid">
            @endif
        </div>

        <div class="col-md-6">
            <h3>{{ $product->name }}</h3>
            <p class="text-muted">{{ $product->brand->name ?? '-' }}</p>
            <p class="text-muted">
                {{ $product->category->name ?? '-' }} /
                {{ $product->subcategory->name ?? '-' }}
            </p>
            <p class="fw-bold">₹{{ number_format($product->price,2) }}</p>
            <p>{{ $product->description }}</p>

            <form action="{{ route('cart.add') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                
                <div class="mb-2">
                    <label>Quantity</label>
                    <input type="number" name="quantity" value="1" min="1"
                           class="form-control" style="width:120px;">
                </div>

                <button class="btn btn-primary">Add to Cart</button>
            </form>
        </div>
    </div>

    <!-- 🔥 Review Section Niche Aayega -->
     @php
    $avgRating = $product->reviews->avg('rating');
@endphp
    <hr class="my-4">

    <h4>Customer Reviews</h4>

@if($product->reviews->count())
    <div class="mb-3">
        <strong>
            {{ number_format($avgRating,1) }} / 5
        </strong>

        @for($i = 1; $i <= 5; $i++)
            @if($i <= round($avgRating))
                ⭐
            @else
                ☆
            @endif
        @endfor

        <span class="text-muted">
            ({{ $product->reviews->count() }} Reviews)
        </span>
    </div>
@endif

    @auth
    <form action="{{ route('products.review',$product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-2">
            <label>Rating</label>
            <select name="rating" class="form-control" required>
                <option value="">Select Rating</option>
                <option value="5">⭐⭐⭐⭐⭐</option>
                <option value="4">⭐⭐⭐⭐</option>
                <option value="3">⭐⭐⭐</option>
                <option value="2">⭐⭐</option>
                <option value="1">⭐</option>
            </select>
        </div>

        <div class="mb-2">
            <textarea name="review" class="form-control"
                      placeholder="Write your review..." required></textarea>
        </div>
        <div class="mb-2">
            <label>Upload Image (Optional)</label>
            <input type="file" name="image" class="form-control">
        </div>
        <button class="btn btn-dark btn-sm">Submit Review</button>
    </form>
    <hr>

@forelse($product->reviews as $review)
    <div class="card mb-3 p-3">
        <strong>{{ $review->user->name }}</strong>

        <div>
            @for($i = 1; $i <= 5; $i++)
                @if($i <= $review->rating)
                    ⭐
                @else
                    ☆
                @endif
            @endfor
        </div>

        <p class="mt-2">{{ $review->review }}</p>

        <small class="text-muted">
            {{ $review->created_at->format('d M Y') }}
        </small>
        @if($review->image)
    <div class="mt-2">
        <img src="{{ asset('uploads/reviews/'.$review->image) }}" 
             width="120" 
             style="border-radius:6px;">
    </div>
@endif
    </div>
@empty
    <p class="text-muted">No reviews yet. Be the first to review this product.</p>
@endforelse
    @else
        <p>Please <a href="{{ route('login') }}">login</a> to write a review.</p>
    @endauth

</div>
@endsection