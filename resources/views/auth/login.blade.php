<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign in · {{ config('university.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="login">
    <form method="POST" action="{{ route('login') }}" class="card login-card">
        @csrf
        <span class="logo">U</span>
        <h1>{{ config('university.name') }}</h1>
        <p class="muted">University Management System</p>

        @error('email')
            <div class="alert error">{{ $message }}</div>
        @enderror

        <x-field name="email" label="Email" type="email" />
        <x-field name="password" label="Password" type="password" />
        <label class="check"><input type="checkbox" name="remember" value="1"> Remember me</label>
        <button class="btn">Sign in</button>
    </form>
</body>
</html>
