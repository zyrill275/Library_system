<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name'))</title>
    <link rel="stylesheet" href="{{ asset('css/pico.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pro.css') }}?v=6">
    <script>
        try { document.documentElement.dataset.theme = localStorage.getItem('look') || 'light'; } catch (e) {}
    </script>
</head>

<body class="{{ auth()->check() ? '' : 'guest' }}">
    <div class="top">
        <nav class="container">
            <ul>
                <li><strong>📚 {{ config('app.name') }}</strong></li>
            </ul>
            <ul>
                <li><button type="button" id="theme" aria-label="Toggle night mode">🌓</button></li>
                @auth
                    <li><a href="{{ route('dashboard') }}" @if (request()->routeIs('dashboard')) aria-current="page" @endif><x-icon name="home" />Dashboard</a></li>
                    <li><a href="{{ route('books.index') }}" @if (request()->routeIs('books.index', 'books.show', 'books.edit')) aria-current="page" @endif><x-icon name="books" />Books</a></li>
                    <li><a class="nav-history" href="{{ route('loans.index') }}" @if (request()->routeIs('loans.*')) aria-current="page" @endif><x-icon name="clock" />Borrowing history</a></li>
                    <li><a href="{{ route('books.create') }}" @if (request()->routeIs('books.create')) aria-current="page" @endif><x-icon name="plus" />Add book</a></li>
                    <li>{{ auth()->user()->name }}</li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit">Sign out</button>
                        </form>
                    </li>
                @else
                    <li><a href="{{ route('login') }}">Sign in</a></li>
                    <li><a href="{{ route('register') }}">Register</a></li>
                @endauth
            </ul>
        </nav>
    </div>
    <main class="container">
        @if (session('success'))
            <article role="alert" class="alert-success">{{ session('success') }}</article>
        @endif
        @yield('content')
    </main>
    <footer>{{ config('app.name') }}, {{ date('Y') }}</footer>
    <script>
        document.getElementById('theme').onclick = () => {
            const root = document.documentElement;
            root.dataset.theme = root.dataset.theme === 'dark' ? 'light' : 'dark';
            try { localStorage.setItem('look', root.dataset.theme); } catch (e) {}
        };
        // count the dashboard numbers up from zero
        if (!matchMedia('(prefers-reduced-motion: reduce)').matches) {
            document.querySelectorAll('.stats b').forEach(el => {
                const end = Number(el.textContent), start = performance.now();
                const step = now => {
                    const t = Math.max(0, Math.min((now - start) / 900, 1));
                    el.textContent = Math.round(end * t);
                    if (t < 1) requestAnimationFrame(step);
                };
                requestAnimationFrame(step);
            });
        }
    </script>
</body>

</html>
