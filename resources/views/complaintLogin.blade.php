<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>
    @if(session('error'))
        <p style="color: red;">{{ session('error') }}</p>
    @endif

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <form method="POST" action="{{ route('login.submit') }}">
        @csrf
        <div>
            <label>Email</label><br>
            <input type="email" name="email" value="{{ old('email') }}" required>
            @error('email') <div style="color: red;">{{ $message }}</div> @enderror
        </div>
        <br>
        <div>
            <label>Password</label><br>
            <input type="password" name="password" required>
            @error('password') <div style="color: red;">{{ $message }}</div> @enderror
        </div>
        <br>
        <button type="submit">Login</button>
    </form>
</body>
</html>
