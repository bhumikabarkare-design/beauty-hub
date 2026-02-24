@extends('admin.layout')

@section('content')

<h3>Add Category</h3>

<form action="{{ route('admin.categories.store') }}" 
      method="POST" 
      enctype="multipart/form-data">

    @csrf

    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Image</label>
        <input type="file" name="image" class="form-control">
    </div>

    


    <button class="btn btn-primary">Add Category</button>
</form>

@endsection
