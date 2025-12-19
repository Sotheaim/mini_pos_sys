<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Mini POS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">

        <!-- Brand -->
        <a class="navbar-brand" href="/">Mini POS</a>

        <!-- Right side -->
        <div class="d-flex align-items-center ms-auto gap-2">
            <span class="navbar-text text-white">
                Cashier: <strong>{{ session('pos_user') }}</strong>
            </span>

            <a href="/admin" class="btn btn-outline-light btn-sm">
                Admin
            </a>

            <a href="/logout" class="btn btn-outline-light btn-sm">
                Logout
            </a>
        </div>

    </div>
</nav>

<div class="container-fluid mt-3">
    @yield('content')
</div>

</body>
</html>
