@extends('admin.layout')

@section('content')

<div class="d-flex justify-content-between mb-3">
    <h3>Brands</h3>
    <a href="{{ route('admin.brands.create') }}" class="btn btn-primary">Add Brand</a>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>#</th>
            <th>Image</th>
            <th>Name</th>
            <th width="180">Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($brands as $key => $brand)
        <tr>
            <td>{{ $key+1 }}</td>
            <td>
                @if($brand->image)
                <img src="{{ asset('uploads/brands/'.$brand->image) }}" width="60">
                @endif
            </td>
            <td>{{ $brand->name }}</td>
            <td>
                <a href="{{ route('admin.brands.edit',$brand->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <a href="{{ route('admin.brands.delete',$brand->id) }}" 
                   onclick="return confirm('Delete?')" 
                   class="btn btn-danger btn-sm">Delete</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
