@extends('admin.layout')

@section('content')

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Product List</h3>

        <form method="GET" class="d-flex">
            <input type="text" name="search" value="{{ request('search') }}"
                   class="form-control me-2" placeholder="Search product...">
            <button class="btn btn-dark">Search</button>
        </form>

        <a href="{{ route('admin.products.create') }}"
           class="btn btn-primary">
            + Add Product
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">

            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Brand</th>
                        <th>Category</th>
                        <th>Sub Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th width="150">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $key => $product)
                    <tr>
                        <td>{{ $products->firstItem() + $key }}</td>

                        <td>
                            @if($product->images->first())
                                <img src="{{ asset('uploads/products/'.$product->images->first()->image) }}"
                                     width="50" height="50"
                                     style="object-fit:cover;border-radius:6px;">
                            @else
                                <span class="text-muted">No Image</span>
                            @endif
                        </td>

                        <td>{{ $product->name }}</td>
                        <td>{{ $product->brand->name ?? '-' }}</td>
                        <td>{{ $product->category->name ?? '-' }}</td>
                        <td>{{ $product->subcategory->name ?? '-' }}</td>
                        <td>₹{{ number_format($product->price,2) }}</td>

                        <td>
                            @if($product->stock > 0)
                                <span class="badge bg-success">{{ $product->stock }}</span>
                            @else
                                <span class="badge bg-danger">Out</span>
                            @endif
                        </td>

                        <!-- AJAX Status Toggle -->
                        <td>
                            <button class="btn btn-sm toggle-status
                                {{ $product->status ? 'btn-success' : 'btn-secondary' }}"
                                data-id="{{ $product->id }}">
                                {{ $product->status ? 'Active' : 'Inactive' }}
                            </button>
                        </td>

                        <td>
                            <a href="{{ route('admin.products.edit',$product->id) }}"
                               class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form action="{{ route('admin.products.destroy',$product->id) }}"
                                  method="POST"
                                  class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm"
                                        onclick="return confirm('Delete?')">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted">
                            No Products Found
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-3">
        {{ $products->links('pagination::bootstrap-5') }}
    </div>

</div>

<!-- AJAX Script -->
<script>
document.querySelectorAll('.toggle-status').forEach(button => {
    button.addEventListener('click', function () {
        let id = this.dataset.id;
        let btn = this;

        fetch(`/admin/products/status/${id}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.status == 1) {
                btn.classList.remove('btn-secondary');
                btn.classList.add('btn-success');
                btn.innerText = 'Active';
            } else {
                btn.classList.remove('btn-success');
                btn.classList.add('btn-secondary');
                btn.innerText = 'Inactive';
            }
        });
    });
});
</script>

@endsection
