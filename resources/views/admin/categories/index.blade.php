@extends('admin.layout')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Categories</h3>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
        Add Category
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="card">
    <div class="card-body">
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Parent</th>

                </tr>
            </thead>
            <tbody>
                @foreach($categories as $key => $category)
                <tr>
                    <td>{{ $key+1 }}</td>

                    <td>
                        @if($category->image)
                        <img src="{{ asset('uploads/categories/'.$category->image) }}" width="60">
                        @endif
                    </td>

                    <td>{{ $category->name }}</td>

                    <td>
                        <a href="{{ route('admin.categories.edit',$category->id) }}" 
                           class="btn btn-warning btn-sm">
                           Edit
                        </a>

                        <a href="{{ route('admin.categories.delete',$category->id) }}" 
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Are you sure?')">
                           Delete
                        </a>
                    </td>
                    

                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection
