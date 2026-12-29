<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>VapeX Admin Login</title>@vite(['resources/css/app.css','resources/js/app.js'])</head>
<body>
<main class="admin-login">
    <form method="POST" action="{{ route('admin.login.submit') }}" class="admin-login-card">
        @csrf
        <p class="eyebrow">VapeX / Administration</p>
        <h1>Sign in</h1>
        @if($errors->any())<div class="notice">{{ $errors->first() }}</div>@endif
        <label>Email<input type="email" name="email" value="{{ old('email') }}" required autofocus></label>
        <label>Password<input type="password" name="password" required></label>
        <label class="check"><input type="checkbox" name="remember" value="1"> Remember this device</label>
        <button class="button button-primary" type="submit">Sign in</button>
    </form>
</main>
</body></html>
