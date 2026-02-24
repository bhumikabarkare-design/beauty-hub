<!DOCTYPE html>
<html>
<head>
    <title>Admin Reset Password - BeautyHub</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #ffe6ec, #fff5f7);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .reset-card {
            width: 420px;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            background: white;
        }

        .reset-title {
            text-align: center;
            font-weight: 600;
            margin-bottom: 25px;
            color: #ff4d6d;
        }

        .form-control:focus {
            border-color: #ff4d6d;
            box-shadow: 0 0 0 0.2rem rgba(255,77,109,.25);
        }

        .btn-reset {
            background: #ff4d6d;
            border: none;
            width: 100%;
            padding: 10px;
            font-weight: 500;
        }

        .btn-reset:hover {
            background: #e63b5c;
        }
    </style>
</head>
<body>

<div class="reset-card">
<div class="brand-title text-center">
    <a class="navbar-brand d-flex align-items-center justify-content-center" href="{{ url('/') }}">
        <img src="{{ asset('build/assets/logo.png') }}" 
             class="rounded-circle me-2" 
             alt="Beauty Hub Logo" 
             height="60">
        Beauty-Hub
    </a>
</div>
    <h3 class="reset-title">Admin Reset Password</h3>

    <form method="post" action="{{ route('admin.reset_password_submit',$token) }}">
        @csrf

        <div class="mb-3">
            <label class="form-label">New Password</label>
            <input type="password" name="password" class="form-control" placeholder="Enter new password" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Confirm Password</label>
            <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm password" required>
        </div>

        <button type="submit" class="btn btn-reset">
            Reset Password
        </button>

    </form>

</div>

</body>
</html>
