<!DOCTYPE html>
<html>
<head>
    <title>Register - DS SUSPENSION</title>
</head>
<body style="font-family: Arial; padding: 50px; background-color: #f4f4f9;">
    <div style="max-width: 400px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0px 0px 10px rgba(0,0,0,0.1);">
        <h2 style="text-align: center; color: #333;">Registrasi Akun</h2>
        
        <form action="{{ route('register.action') }}" method="POST">
            @csrf
            <label>Nama Lengkap:</label><br>
            <input type="text" name="name" required style="width: 100%; padding: 8px; margin: 8px 0;"><br>

            <label>Username:</label><br>
            <input type="text" name="username" required style="width: 100%; padding: 8px; margin: 8px 0;"><br>
            
            <label>Kata Sandi:</label><br>
            <input type="password" name="password" required style="width: 100%; padding: 8px; margin: 8px 0;"><br>
            
            <button type="submit" style="width: 100%; padding: 10px; background: #5a6268; color: white; border: none; border-radius: 4px; cursor: pointer;">Daftar</button>

            <!-- ... sisa kode HTML ... -->