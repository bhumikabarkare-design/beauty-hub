@extends('admin.layout')

@section('content')

<h3>Edit SubCategory</h3>

<form action="{{ route('admin.subcategories.update',$subcategory->id) }}" method="POST">
@csrf

<div class="mb-3">
    <label>Select Category</label>
    <select name="category_id" class="form-control">
        @foreach($categories as $category)
        <option value="{{ $category->id }}"
            {{ $subcategory->category_id == $category->id ? 'selected' : '' }}>
            {{ $category->name }}
        </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label>SubCategory Name</label>
    <input type="text" name="name" 
           value="{{ $subcategory->name }}" 
           class="form-control">
</div>

<button class="btn btn-primary">Update</button>

</form>

@endsection
