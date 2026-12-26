<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
    <title>@yield('title', 'Game Store')</title>
</head>

<body>
    <nav class="navbar navbar-expand navbar-dark bg-primary mb-4">

        <div class="container">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a @class(['nav-link', 'active' => request()->routeIs('home')]) href="{{ route('home') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a @class(['nav-link', 'active' => request()->routeIs('about')]) href="{{ route('about') }}">About</a>
                </li>
                <li class="nav-item">
                    <a @class(['nav-link', 'active' => request()->routeIs('contact')])
                        href="{{ route('contact') }}">Contact</a>
                </li>
                <li class="nav-item">
                    <a @class(['nav-link', 'active' => request()->routeIs('games.*')])
                        href="{{ route('games.index') }}">Games</a>
                </li>
                <li class="nav-item">
                    <a @class(['nav-link', 'active' => request()->routeIs('offers')])
                        href="{{ route('offers') }}">Offers</a>
                </li>
                <li class="nav-item">
                    <a @class(['nav-link', 'active' => request()->routeIs('admin.*')])
                        href="{{ route('admin.dashboard') }}">Admin</a>
                </li>


            </ul>
        </div>
    </nav>

    <main class="container">
        @yield('content')
    </main>
    <footer class="text-center text-muted py-4 mt-5 border-top">
        © {{ date('Y') }} Game Store — All Rights Reserved
    </footer>
</body>

</html>