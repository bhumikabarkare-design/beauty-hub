@extends('admin.layout')

@section('content')
<div class="container mt-4">

    <div class="card shadow border-0">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Edit Product</h4>
        </div>

        <div class="card-body">

            <form action="{{ route('admin.products.update', $product->id) }}" 
      method="POST" 
      enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="row">

                    <!-- Name -->
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Product Name</label>
                        <input type="text" name="name"
                               value="{{ $product->name }}"
                               class="form-control" required>
                    </div>

                    <!-- Price -->
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Price</label>
                        <input type="number" step="0.01" name="price"
                               value="{{ $product->price }}"
                               class="form-control" required>
                    </div>

                </div>

                <div class="row">

                    <!-- Brand -->
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Brand</label>
                        <select name="brand_id" class="form-select" required>
                            <option value="">Select Brand</option>
                            @foreach($brands as $brand)
                                <option value="{{ $brand->id }}" 
                                    {{ $product->brand_id == $brand->id ? 'selected' : '' }}>
                                    {{ $brand->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- SubCategory -->
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Sub Category</label>
                        <select name="subcategory_id" class="form-select" required>
                            <option value="">Select Sub Category</option>
                            @foreach($subcategories as $subcategory)
                                <option value="{{ $subcategory->id }}" 
                                    {{ $product->subcategory_id == $subcategory->id ? 'selected' : '' }}>
                                    {{ $subcategory->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>

                <div class="row">

                    <!-- Stock -->
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Stock</label>
                        <input type="number" name="stock"
                               value="{{ $product->stock }}"
                               class="form-control" required>
                    </div>

                    <!-- Status -->
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="1" {{ $product->status == 1 ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ $product->status == 0 ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                </div>

                <!-- Description -->
                <div class="mb-3">
                    <label class="fw-bold">Description</label>
                    <textarea name="description" rows="4" class="form-control">
                        {{ $product->description }}
                    </textarea>
                </div>

                <!-- Existing Images -->
<div class="mb-3">
    <label class="fw-bold">Existing Images</label>

    <div class="row">
        @foreach($product->images as $image)
            <div class="col-md-3 text-center mb-3">
                <img src="{{ asset('uploads/products/'.$image->image) }}"
                     class="img-thumbnail mb-2"
                     style="height:120px;">

                <div>
                    <input type="checkbox"
                           name="delete_images[]"
                           value="{{ $image->id }}">
                    Delete
                </div>
            </div>
        @endforeach
    </div>
</div>

<!-- Add New Images -->
<div class="mb-3">
    <label class="fw-bold">Add New Images</label>

    <div id="image-wrapper">
        <div class="input-group mb-2">
            <input type="file" name="images[]" class="form-control">
        </div>
    </div>

    <button type="button"
            class="btn btn-sm btn-outline-primary"
            onclick="addImageField()">
        + Add More Image
    </button>

    <small class="text-muted d-block mt-1">
        Maximum 3 images allowed.
    </small>
</div>


                <div class="text-end">
                    <button type="submit" class="btn btn-primary">Update Product</button>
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
