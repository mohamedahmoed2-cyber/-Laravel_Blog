<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laravel Blog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('posts.index') }}">My Blog</a>
        <div>
            @auth
                <a href="{{ route('posts.create') }}" class="btn btn-sm btn-success">+ New Post</a>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button class="btn btn-sm btn-danger">Logout</button>
                </form>
            @else
                <a href="{{ route('login.show') }}" class="btn btn-sm btn-primary">Login</a>
                <a href="{{ route('register.show') }}" class="btn btn-sm btn-warning">Register</a>
            @endauth
        </div>
    </div>
</nav>

<div class="container">
    @yield('content')
</div>
</body>
</html>
