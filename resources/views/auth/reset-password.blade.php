<!DOCTYPE html>
<html>
<head>
    <title>Reset Password | Beauty Hub</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background: linear-gradient(135deg,#ffc1cc,#ffe4ec);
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
            box-shadow:0 10px 25px rgba(232,62,140,0.2);
            width:100%;
            max-width:450px;
        }

        .brand-title{
            font-weight:bold;
            font-size:26px;
            color:#e83e8c;
            text-align:center;
            margin-bottom:10px;
        }

        .brand-sub{
            text-align:center;
            font-size:14px;
            color:#888;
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

        .link-beauty{
            color:#e83e8c;
            font-weight:500;
            text-decoration:none;
        }

        .link-beauty:hover{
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

    <div class="brand-sub">
        Reset your password ✨
    </div>

    {{-- Session Status --}}
    @if(Session::has('status'))
        <div class="alert alert-success text-center">
            {{ Session::get('status') }}
        </div>
    @endif

    {{-- Error Messages --}}
    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Address -->
        <div class="mb-3">
            <label>Email Address</label>
            <input type="email" name="email" class="form-control" 
                   value="{{ old('email', $request->email) }}" required autofocus>
        </div>

        <!-- Password -->
        <div class="mb-3">
            <label>New Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <!-- Confirm Password -->
        <div class="mb-3">
            <label>Confirm Password</label>
            <input type="password" name="password_confirmation" class="form-control" required>
        </div>

        <div class="d-grid">
            <button type="submit" class="btn btn-beauty">
                Reset Password
            </button>
        </div>

        <div class="text-center mt-3">
            <a href="{{ route('login') }}" class="link-beauty">Back to Login</a>
        </div>

    </form>

</div>

</body>
</html>
