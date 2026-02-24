@extends('admin.layout')

@section('content')

<h3>Edit Category</h3>

<form action="{{ route('admin.categories.update',$category->id) }}" 
      method="POST" 
      enctype="multipart/form-data">

    @csrf

    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" 
               value="{{ $category->name }}" 
               class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Current Image</label><br>
        @if($category->image)
            <img src="{{ asset('uploads/categories/'.$category->image) }}" width="80">
        @endif
    </div>

    <div class="mb-3">
        <label>Change Image</label>
        <input type="file" name="image" class="form-control">
    </div>

    <button class="btn btn-success">Update Category</button>
</form>

@endsection
