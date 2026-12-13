@props(['title'])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} · {{ config('university.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="shell">
    <aside class="sidebar">
        <div class="brand"><span class="logo">U</span> {{ config('university.name') }}</div>
        <nav>
            <a href="{{ route('dashboard') }}" @class(['active' => request()->routeIs('dashboard')])>Dashboard</a>
            @foreach (['students', 'teachers', 'courses', 'departments'] as $item)
                <a href="{{ route($item.'.index') }}" @class(['active' => request()->routeIs($item.'.*')])>{{ ucfirst($item) }}</a>
            @endforeach
        </nav>
        <form method="POST" action="{{ route('logout') }}" class="account">
            @csrf
            <div><strong>{{ auth()->user()->name }}</strong><small>{{ ucfirst(auth()->user()->role) }}</small></div>
            <button class="btn ghost small">Log out</button>
        </form>
    </aside>

    <main>
        <header class="page-head">
            <h1>{{ $title }}</h1>
            {{ $actions ?? '' }}
        </header>

        @if (session('success'))
            <div class="alert success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert error">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        {{ $slot }}
    </main>
</div>
</body>
</html>
