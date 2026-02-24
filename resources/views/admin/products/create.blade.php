@extends('admin.layout')

@section('content')

@if ($errors->any())
    <div style="color:red;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif



<div class="container mt-4">

    <div class="card shadow border-0">
        <div class="card-header bg-dark text-white">
            <h4 class="mb-0">Add New Product</h4>
        </div>

        <div class="card-body">

            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row">

                    <!-- Name -->
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Product Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    <!-- Price -->
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Price</label>
                        <input type="number" step="0.01" name="price" class="form-control" required>
                    </div>

                </div>

                <div class="row">

                    <!-- Stock -->
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Stock</label>
                        <input type="number" name="stock" class="form-control" value="0">
                    </div>

                    <!-- Status -->
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Status</label>
                        <select name="status" class="form-select">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>

                </div>

                <!-- Description -->
                <div class="mb-3">
                    <label class="fw-bold">Description</label>
                    <textarea name="description" rows="4" class="form-control"></textarea>
                </div>

                <!-- Brand / Subcategory -->
                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Brand</label>
                        <select name="brand_id" class="form-select" required>
                            @foreach($brands as $brand)
                                <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Subcategory</label>
                        <select name="subcategory_id" class="form-select" required>
                            @foreach($subcategories as $sub)
                                <option value="{{ $sub->id }}">{{ $sub->name }}</option>
                            @endforeach
                        </select>
                    </div>

                </div>

                <!-- Images -->
<div class="mb-3">
    <label class="fw-bold">Product Images</label>

    <div id="image-wrapper">
        <div class="input-group mb-2">
            <input type="file" name="images[]" class="form-control">
        </div>
    </div>

    <button type="button" class="btn btn-sm btn-outline-primary"
            onclick="addImageField()">
        + Add More Image
    </button>

    <small class="text-muted d-block mt-1">
        Maximum 3 images allowed.
    </small>
</div>


                <div class="text-end">
                    <button type="submit" class="btn btn-success">Save Product</button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
<script>
let imageCount = 1;
const maxImages = 3;

function addImageField() {

    if (imageCount >= maxImages) {
        alert("Maximum 3 images allowed");
        return;
    }

    let wrapper = document.getElementById('image-wrapper');

    let div = document.createElement('div');
    div.classList.add('input-group', 'mb-2');

    div.innerHTML = `
        <input type="file" name="images[]" class="form-control">
        <button type="button" class="btn btn-danger"
                onclick="removeImageField(this)">
            Remove
        </button>
    `;

    wrapper.appendChild(div);
    imageCount++;
}

function removeImageField(button) {
    button.parentElement.remove();
    imageCount--;
}
</script>
