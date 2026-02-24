@extends('admin.layout')

@section('content')

<div class="d-flex justify-content-between mb-3">
    <h3>SubCategories</h3>
    <a href="{{ route('admin.subcategories.create') }}" class="btn btn-primary">Add SubCategory</a>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>#</th>
            <th>Category</th>
            <th>Name</th>
            <th width="180">Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($subcategories as $key => $sub)
        <tr>
            <td>{{ $subcategories->firstItem() + $key }}</td>
            <td>{{ $sub->category->name ?? '-' }}</td>
            <td>{{ $sub->name }}</td>
            <td>
                <a href="{{ route('admin.subcategories.edit',$sub->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <a href="{{ route('admin.subcategories.delete',$sub->id) }}" 
                   onclick="return confirm('Delete?')" 
                   class="btn btn-danger btn-sm">Delete</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
<div class="mt-3">
    {{ $subcategories->links('pagination::bootstrap-5') }}
</div>
@endsection
