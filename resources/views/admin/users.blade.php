@extends('admin.layout')

@section('content')

<h3>User Management</h3>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<form method="GET" class="mb-3">
    <input type="text" name="search" placeholder="Search user..."
           class="form-control w-25 d-inline">
    <button class="btn btn-primary btn-sm">Search</button>
</form>

<table class="table table-bordered">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Role</th>
        <th>Status</th>
        <th>Action</th>
    </tr>

    @foreach($users as $user)
    <tr>
        <td>{{ $user->id }}</td>
        <td>{{ $user->name }}</td>
        <td>{{ $user->email }}</td>
        <td>{{ ucfirst($user->role) }}</td>
        <td>
            <span class="badge bg-{{ $user->status == 1 ? 'success' : 'danger' }}">
                {{ $user->status == 1 ? 'Active' : 'Blocked' }}
            </span>
        </td>
        <td>
            <a href="{{ route('admin.users.block',$user->id) }}"
               class="btn btn-warning btn-sm">
               {{ $user->status == 1 ? 'Block' : 'Unblock' }}
            </a>

            <a href="{{ route('admin.users.orders',$user->id) }}"
               class="btn btn-info btn-sm">
               Orders
            </a>

            <a href="{{ route('admin.users.delete',$user->id) }}"
               onclick="return confirm('Delete user?')"
               class="btn btn-danger btn-sm">
               Delete
            </a>
        </td>
    </tr>
    @endforeach
</table>

{{ $users->links() }}

@endsection
