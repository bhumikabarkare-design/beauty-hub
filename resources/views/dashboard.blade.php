@extends('layouts.app')

@section('content')
<div class="container mt-5">

    <div class="card shadow p-4 mb-4 text-center">
        <h3 class="text-danger">💖 Beauty Hub Dashboard</h3>
        <h5 class="mt-2">Welcome, {{ Auth::user()->name }}!</h5>
        <p class="text-muted">Ready to explore your beauty journey? 💄✨</p>
    </div>

    <div class="row">

        <div class="col-md-3 mb-4">
            <div class="card text-center p-3 shadow-sm">
                <h5>Profile</h5>
                <p class="text-muted">Update your personal info.</p>
                <a href="{{ route('profile.edit') }}" class="btn btn-danger">
                    Go to Profile
                </a>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card text-center p-3 shadow-sm">
                <h5>Orders</h5>
                <p class="text-muted">View your order history.</p>
                <a href="{{ route('orders.my') }}" class="btn btn-danger">
                    View Orders
                </a>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card text-center p-3 shadow-sm">
                <h5>Settings</h5>
                <p class="text-muted">Manage preferences.</p>
                <a href="#" class="btn btn-danger">
                    Coming Soon
                </a>
            </div>
        </div>

        <!-- ✅ Logout Card -->
        <div class="col-md-3 mb-4">
            <div class="card text-center p-3 shadow-sm">
                <h5>Logout</h5>
                <p class="text-muted">Securely sign out.</p>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-dark">
                        Logout
                    </button>
                </form>

            </div>
        </div>

    </div>

</div>
@endsection