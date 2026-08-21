<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — E-Catalog JGC</title>
    <link rel="shortcut icon" href="{{ asset('fav.ico') }}" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Nunito', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f7f8fa;
        }
        .login-container {
            display: flex;
            width: 100%;
            max-width: 900px;
            min-height: 500px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,0.1);
        }
        .login-left {
            flex: 1;
            background: #3a7d44;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px;
            color: #fff;
        }
        .login-left img {
            width: 140px;
            margin-bottom: 24px;
        }
        .login-left h2 {
            font-weight: 700;
            font-size: 22px;
            text-align: center;
        }
        .login-left p {
            opacity: 0.8;
            font-size: 14px;
            text-align: center;
            margin-top: 8px;
        }
        .login-right {
            flex: 1;
            background: #fff;
            padding: 50px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .login-right h1 {
            font-size: 28px;
            font-weight: 800;
            color: #1a1a1a;
            margin-bottom: 8px;
        }
        .login-right .subtitle {
            color: #888;
            font-size: 14px;
            margin-bottom: 32px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #555;
            margin-bottom: 6px;
        }
        .form-group input {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #e0e0e0;
            border-radius: 10px;
            font-size: 14px;
            transition: border-color 0.2s;
            outline: none;
        }
        .form-group input:focus {
            border-color: #3a7d44;
            box-shadow: 0 0 0 3px rgba(58,125,68,0.1);
        }
        .btn-login {
            width: 100%;
            padding: 14px;
            background: #3a7d44;
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.2s;
            margin-top: 8px;
        }
        .btn-login:hover {
            background: #2e6b38;
        }
        .error-msg {
            background: #fdecea;
            color: #c62828;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 16px;
        }
        .success-msg {
            background: #eaf5ec;
            color: #2e7d32;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 16px;
        }
        @media (max-width: 768px) {
            .login-container { flex-direction: column; margin: 16px; }
            .login-left { padding: 30px 20px; }
            .login-right { padding: 30px 24px; }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-left">
            <img src="{{ asset('images/puts.png') }}" alt="Logo JGC">
            <h2>E-Catalog CMS</h2>
            <p>Jakarta Garden City</p>
        </div>
        <div class="login-right">
            <h1>Login</h1>
            <p class="subtitle">Masuk ke akun CMS Anda.</p>

            @if(session('error'))
                <div class="error-msg">{{ session('error') }}</div>
            @endif
            @if(session('success'))
                <div class="success-msg">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="error-msg">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login-action') }}">
                @csrf
                <div class="form-group">
                    <label>Email</label>
                    <input type="text" name="email" placeholder="Masukkan email" value="{{ old('email') }}" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Masukkan password" required>
                </div>
                <button type="submit" class="btn-login">Masuk</button>
            </form>
        </div>
    </div>
</body>
</html>
