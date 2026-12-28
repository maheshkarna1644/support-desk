<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header>
        <a class="brand" href="{{ url('/') }}">{{ config('app.name') }}</a>
        @auth
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <span>{{ auth()->user()->name }}</span>
                <button class="link">Log out</button>
            </form>
        @endauth
    </header>
    <main>
        @if (session('message'))
            <p class="message" role="status">{{ session('message') }}</p>
        @endif
        @yield('content')
    </main>
</body>
</html>
