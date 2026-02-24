@extends('admin.layout')

@section('content')

<h3>Add SubCategory</h3>

<form action="{{ route('admin.subcategories.store') }}" method="POST">
@csrf

<div class="mb-3">
    <label>Select Category</label>
    <select name="category_id" class="form-control" required>
        <option value="">Select Category</option>
        @foreach($categories as $category)
        <option value="{{ $category->id }}">
            {{ $category->name }}
        </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label>SubCategory Name</label>
    <input type="text" name="name" class="form-control" required>
</div>

<button class="btn btn-success">Save</button>

</form>

@endsection
