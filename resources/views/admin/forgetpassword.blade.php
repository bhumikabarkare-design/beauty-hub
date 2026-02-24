<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password | Beauty Hub</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background: linear-gradient(135deg,#ff9a9e,#fad0c4);
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            font-family: 'Segoe UI', sans-serif;
        }

        .card-box{
            background:#fff;
            padding:40px;
            border-radius:15px;
            box-shadow:0 10px 25px rgba(0,0,0,0.15);
            width:100%;
            max-width:450px;
        }

        .brand-title{
            font-weight:bold;
            font-size:26px;
            color:#e83e8c;
            text-align:center;
            margin-bottom:25px;
        }

        .btn-beauty{
            background:#e83e8c;
            color:white;
            border:none;
        }

        .btn-beauty:hover{
            background:#d63384;
        }

        .form-control:focus{
            border-color:#e83e8c;
            box-shadow:0 0 5px rgba(232,62,140,.4);
        }

        .back-link{
            text-decoration:none;
            color:#e83e8c;
            font-weight:500;
        }

        .back-link:hover{
            text-decoration:underline;
        }
    </style>
</head>
<body>

<div class="card-box">

    <div class="brand-title text-center">
    <a class="navbar-brand d-flex align-items-center justify-content-center" href="{{ url('/') }}">
        <img src="{{ asset('build/assets/logo.png') }}" 
             class="rounded-circle me-2" 
             alt="Beauty Hub Logo" 
             height="60">
        Beauty-Hub
    </a>
</div>

    {{-- Error Messages --}}
    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    @if(Session::has('error'))
        <div class="alert alert-danger">
            {{ Session::get('error') }}
        </div>
    @endif

    @if(Session::has('success'))
        <div class="alert alert-success">
            {{ Session::get('success') }}
        </div>
    @endif

    <form method="post" action="{{ route('admin.forget_password_submit') }}">
        @csrf

        <div class="mb-3">
            <label>Enter Your Registered Email</label>
            <input type="email" name="email" class="form-control" placeholder="Enter email">
        </div>

        <div class="d-grid mb-3">
            <button type="submit" class="btn btn-beauty">
                Send Reset Code
            </button>
        </div>
    </form>

    <div class="text-center">
        <a href="{{ route('admin.login') }}" class="back-link">
            ← Back to Login
        </a>
    </div>

</div>

</body>
</html>
