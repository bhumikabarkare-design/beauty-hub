<!DOCTYPE html>
<html>
<head>
    <title>Admin Login | Beauty Hub</title>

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

        .login-card{
            background:#fff;
            padding:40px;
            border-radius:15px;
            box-shadow:0 10px 25px rgba(0,0,0,0.15);
            width:100%;
            max-width:450px;
        }

        .brand-title{
            font-weight:bold;
            font-size:28px;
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
        .forget-link{
            color:#e83e8c;
            font-weight:500;
            text-decoration:none;
        }

        .forget-link:hover{
            color:#d63384;
            text-decoration:underline;
        }

    </style>
</head>
<body>

<div class="login-card">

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

    <form method="post" action="{{ route('admin.login_submit') }}">
        @csrf

        <div class="mb-3">
            <label>Email Address</label>
            <input type="email" name="email" class="form-control" placeholder="Enter email">
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" placeholder="Enter password">
        </div>

        <div class="d-grid">
            <button type="submit" class="btn btn-beauty">
                Login
            </button>
        </div>
        <div class="text-center">
        <a href="{{ route('admin.forgetpassword') }}" style="color:#e83e8c; text-decoration:none; font-weight:500;">Forgot Password?</a>
        </div>
    </form>

</div>

</body>
</html>
