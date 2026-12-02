<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tasks for Today</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 800px; margin: 2rem auto; padding: 0 1rem; color: #333; }
        nav { display: flex; gap: 1.5rem; padding-bottom: 1rem; border-bottom: 2px solid #eee; margin-bottom: 2rem; }
        nav a { text-decoration: none; color: #2563eb; font-weight: 600; }
        nav a:hover { text-decoration: underline; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th, td { text-align: left; padding: 0.75rem; border-bottom: 1px solid #ddd; }
        th { background-color: #f8fafc; }
        .badge { padding: 0.25rem 0.6rem; border-radius: 999px; font-size: 0.85rem; font-weight: 600; }
        .pending { background: #fef3c7; color: #92400e; }
        .completed { background: #d1fae5; color: #065f46; }
        .card { border: 1px solid #e2e8f0; border-radius: 8px; padding: 1.5rem; background: #f8fafc; }
    </style>
</head>
<body>
<nav style="display: flex; justify-content: space-between; align-items: center;">
    <div>
        <a href="{{ route('welcome') }}">Welcome (Today)</a>
        <a href="{{ route('tasks') }}">All Tasks</a>
        <a href="{{ route('profile') }}">Profile</a>
        <a href="{{ route('about') }}">About</a>
    </div>

    <div>
        @auth
            <span style="margin-right: 12px; color: #6b7280; font-size: 14px;">{{ Auth::user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                @csrf
                <button type="submit" style="background: none; border: none; color: #dc2626; cursor: pointer; font-size: 14px; font-weight: 500;">Log Out</button>
            </form>
        @else
            <a href="{{ route('login') }}" style="margin-right: 12px;">Log In</a>
            <a href="{{ route('register') }}">Register</a>
        @endauth
    </div>
</nav>
    <main>
        @if (session('success'))
    <div style="background-color: #dcfce7; color: #166534; padding: 10px 14px; border-radius: 6px; margin-bottom: 16px; font-size: 14px;">
        {{ session('success') }}
    </div>
@endif
        @yield('content')
    </main>
</body>
</html>