@extends('admin.layout')

@section('content')

<div class="card">
    <div class="card-header">
        <h4>Add Brand</h4>
    </div>

    <div class="card-body">

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.brands.store') }}" 
              method="POST" 
              enctype="multipart/form-data">

            @csrf

            <div class="mb-3">
                <label class="form-label">Brand Name</label>
                <input type="text" 
                       name="name" 
                       class="form-control" 
                       value="{{ old('name') }}" 
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Brand Image</label>
                <input type="file" 
                       name="image" 
                       class="form-control">
            </div>

            <button type="submit" class="btn btn-success">
                Save Brand
            </button>

            <a href="{{ route('admin.brands') }}" class="btn btn-secondary">
                Back
            </a>

        </form>

    </div>
</div>

@endsection
