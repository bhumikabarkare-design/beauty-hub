<!DOCTYPE html>
<html>
<head>
    <title>Email Verification | Beauty Hub</title>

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

        .card-container{
            background:#fff;
            padding:40px;
            border-radius:15px;
            box-shadow:0 10px 25px rgba(232,62,140,0.2);
            width:100%;
            max-width:500px;
            text-align:center;
        }

        .brand-title{
            font-weight:bold;
            font-size:26px;
            color:#e83e8c;
            margin-bottom:10px;
        }

        .brand-sub{
            font-size:14px;
            color:#555;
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

        .link-beauty{
            color:#e83e8c;
            font-weight:500;
            text-decoration:none;
        }

        .link-beauty:hover{
            color:#d63384;
            text-decoration:underline;
        }

        .status-text{
            font-size:14px;
            margin-bottom:15px;
            color:#28a745;
        }

    </style>
</head>
<body>

<div class="card-container">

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
        Verify your email address ✨
    </div>

    <div class="mb-4 text-muted">
        Thanks for signing up! Before getting started, please verify your email by clicking the link we just emailed you. <br>
        Didn't receive the email? No worries, you can resend it below.
    </div>

    {{-- Verification Status --}}
    @if (session('status') == 'verification-link-sent')
        <div class="status-text">
            A new verification link has been sent to your email address.
        </div>
    @endif

    <div class="d-flex flex-column gap-2">

        <!-- Resend Verification Email -->
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn btn-beauty w-100">
                Resend Verification Email
            </button>
        </form>

        <!-- Logout -->
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-pink w-100" style="border-color:#e83e8c; color:#e83e8c;">
                Log Out
            </button>
        </form>

    </div>

    <div class="mt-3 text-center">
        <a href="{{ route('login') }}" class="link-beauty">Back to Login</a>
    </div>

</div>

</body>
</html>
