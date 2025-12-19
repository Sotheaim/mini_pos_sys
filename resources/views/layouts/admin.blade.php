<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Mini POS Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background-color: #0d1b2a; color: #fff; }
        .navbar { background-color: #1b263b; }
        .navbar .nav-link { color: #fff !important; }
        .sidebar-card {
            background-color: #1b263b;
            border: 1px solid #415a77;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
        }
        .sidebar-card h3 { color: #e0e1dd; margin-bottom: 15px; }
        .sidebar-card a { color: #ffd166; font-weight: bold; text-decoration: none; }
        table { background-color: #1b263b; color: #fff; }
        table th, table td { border-color: #415a77; }
        .btn-primary { background-color: #3d5a80; border-color: #3d5a80; }
        .btn-danger { background-color: #d90429; border-color: #d90429; }
        .form-control, .form-select {
            background-color: #415a77; color: #fff; border: 1px solid #3d5a80;
        }
        .form-control::placeholder { color: #ccd6f6; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
        <a class="navbar-brand text-white" href="/">Mini POS</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="/admin">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="/branches">Branches</a></li>
                <li class="nav-item"><a class="nav-link" href="/users">Users</a></li>
                <li class="nav-item"><a class="nav-link" href="/categories">Categories</a></li>
                <li class="nav-item"><a class="nav-link" href="/products">Products</a></li>
                <li class="nav-item"><a class="nav-link" href="/sales">Sales</a></li>
                <li class="nav-item"><a class="nav-link" href="/sale-items">Sale Items</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-4">
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
