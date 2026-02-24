@extends('layouts.app')

@section('title', 'Beauty Hub - Home')

@section('content')

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <h1 class="display-4 fw-bold">Discover Your Beauty</h1>
        <p class="lead">Shop the latest Makeup, Skincare & Haircare Products</p>
        <a href="#" class="btn btn-light btn-lg mt-3">Shop Now</a>
    </div>
</section>

<!-- Featured Products -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center mb-4">Featured Products</h2>
        <div class="row g-4">

            <!-- Product Card -->
            <div class="col-md-3">
                <div class="card product-card shadow-sm h-100">
                    <img src="https://images.unsplash.com/photo-1586495777744-4413f21062fa" class="card-img-top">
                    <div class="card-body text-center">
                        <h6>Lipstick</h6>
                        <p class="price">₹499</p>
                        <button class="btn btn-outline-danger btn-sm">Add to Cart</button>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card product-card shadow-sm h-100">
                    <img src="https://images.unsplash.com/photo-1596755094514-f87e34085b2c" class="card-img-top">
                    <div class="card-body text-center">
                        <h6>Face Serum</h6>
                        <p class="price">₹899</p>
                        <button class="btn btn-outline-danger btn-sm">Add to Cart</button>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card product-card shadow-sm h-100">
                    <img src="https://images.unsplash.com/photo-1616394584738-fc6e612e71b9" class="card-img-top">
                    <div class="card-body text-center">
                        <h6>Shampoo</h6>
                        <p class="price">₹599</p>
                        <button class="btn btn-outline-danger btn-sm">Add to Cart</button>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card product-card shadow-sm h-100">
                    <img src="https://images.unsplash.com/photo-1600185365926-3a2ce3cdb9eb" class="card-img-top">
                    <div class="card-body text-center">
                        <h6>Compact Powder</h6>
                        <p class="price">₹399</p>
                        <button class="btn btn-outline-danger btn-sm">Add to Cart</button>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection

<!-- Footer -->
<footer class="footer text-center">
    <p>© {{ date('Y') }} Beauty Hub. All rights reserved.</p>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
