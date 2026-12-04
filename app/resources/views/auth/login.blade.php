<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Brix POS</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: system-ui, -apple-system, sans-serif;
            background: #0f172a;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-box {
            background: #1e293b;
            border: 1px solid #334155;
            border-radius: 12px;
            padding: 40px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 20px 60px rgba(0,0,0,.5);
        }
        .logo {
            text-align: center;
            margin-bottom: 32px;
        }
        .logo h1 {
            color: #38bdf8;
            font-size: 24px;
            font-weight: 700;
            letter-spacing: -0.5px;
        }
        .logo p {
            color: #64748b;
            font-size: 13px;
            margin-top: 4px;
        }
        label {
            display: block;
            color: #94a3b8;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 6px;
        }
        input[type="text"],
        input[type="password"] {
            width: 100%;
            background: #0f172a;
            border: 1px solid #334155;
            border-radius: 8px;
            color: #f1f5f9;
            font-size: 15px;
            padding: 10px 14px;
            transition: border-color .2s;
            outline: none;
        }
        input:focus { border-color: #38bdf8; }
        .field { margin-bottom: 18px; }
        .error {
            background: #450a0a;
            border: 1px solid #7f1d1d;
            border-radius: 8px;
            color: #fca5a5;
            font-size: 13px;
            padding: 10px 14px;
            margin-bottom: 18px;
        }
        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 24px;
            color: #64748b;
            font-size: 13px;
            cursor: pointer;
        }
        button[type="submit"] {
            width: 100%;
            background: #0284c7;
            border: none;
            border-radius: 8px;
            color: #fff;
            cursor: pointer;
            font-size: 15px;
            font-weight: 600;
            padding: 12px;
            transition: background .2s;
        }
        button[type="submit"]:hover { background: #0369a1; }
    </style>
</head>
<body>
    <div class="login-box">
        <div class="logo">
            <h1>Brix POS</h1>
            <p>Brix Computer Trading</p>
        </div>

        @if ($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="field">
                <label for="username">Username</label>
                <input
                    type="text"
                    id="username"
                    name="username"
                    value="{{ old('username') }}"
                    autocomplete="username"
                    autofocus
                    required
                >
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    autocomplete="current-password"
                    required
                >
            </div>

            <label class="remember">
                <input type="checkbox" name="remember" value="1">
                Keep me signed in
            </label>

            <button type="submit">Sign In</button>
        </form>
    </div>
</body>
</html>
