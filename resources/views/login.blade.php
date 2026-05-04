<!DOCTYPE html>
<html>
<head>
    <title>Login - DS SUSPENSION</title>
</head>
<body style="font-family: Arial; padding: 50px; background-color: #f4f4f9;">
    <div style="max-width: 400px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0px 0px 10px rgba(0,0,0,0.1);">
        <h2 style="text-align: center; color: #333;">Login DS SUSPENSION</h2>
        
        @if(session('error'))
            <p style="color: red; text-align: center;">{{ session('error') }}</p>
        @endif
        @if(session('success'))
            <p style="color: green; text-align: center;">{{ session('success') }}</p>
        @endif

        <form action="{{ route('login.action') }}" method="POST">
            @csrf
            <label>Username:</label><br>
            <input type="text" name="username" required style="width: 100%; padding: 8px; margin: 8px 0;"><br>
            
            <label>Kata Sandi:</label><br>
            <input type="password" name="password" required style="width: 100%; padding: 8px; margin: 8px 0;"><br>
            
            <button type="submit" style="width: 100%; padding: 10px; background: #5a6268; color: white; border: none; border-radius: 4px; cursor: pointer;">Masuk</button>
        </form>
        <p style="text-align: center; font-size: 14px;">Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a></p>
    </div>
</body>
</html>