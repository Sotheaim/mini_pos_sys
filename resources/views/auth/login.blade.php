<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Mini POS Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #0d1b2a, #1b263b);
            height: 100vh;
        }
        .login-card {
            background: #1e293b;
            border-radius: 15px;
            color: #fff;
        }
        .login-card input {
            background: #0f172a;
            border: none;
            color: #fff;
        }
        .login-card input:focus {
            background: #0f172a;
            color: #fff;
            box-shadow: 0 0 0 0.2rem rgba(13,110,253,.25);
        }
        .btn-pos {
            background: #0d6efd;
            border: none;
        }
        .btn-pos:hover {
            background: #084298;
        }
    </style>
</head>
<body class="d-flex justify-content-center align-items-center">

<div class="card login-card shadow-lg p-4" style="width:360px;">
    <h3 class="text-center mb-3">Mini POS</h3>
    <p class="text-center text-secondary mb-4">Cashier Login</p>

    @if(session('error'))
        <div class="alert alert-danger text-center">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="/login">
        @csrf

        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" placeholder="Enter username" required>
        </div>

        <div class="mb-4">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Enter password" required>
        </div>

        <button class="btn btn-pos w-100 py-2">Login</button>
    </form>

    <div class="text-center mt-3 text-secondary" style="font-size:13px;">
        © Mini POS System
    </div>
</div>

</body>
</html>
