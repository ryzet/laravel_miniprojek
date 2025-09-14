<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Mini Project')</title>
</head>
<body>
    <header>
        <h1>Mini Project</h1>
        <nav><a href="/">Home</a></nav>
    </header>

    <div class="container">
        @yield('content')
    </div>

    <footer>
        &copy; 2025 Mini Project
    </footer>
</body>
</html>
