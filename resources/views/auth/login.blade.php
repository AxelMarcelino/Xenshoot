<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        :root{
            --bg: #0b1220;
            --panel: #0f172a;
            --panel-2: #111c33;
            --text: #e5e7eb;
            --muted: #a7b0c0;
            --border: rgba(148, 163, 184, .2);
            --accent: #facc15;
            --primary: #3b82f6;
            --primary-hover: #2563eb;
            --danger: #fca5a5;
        }

        * { box-sizing: border-box; }
        body {
            font-family: Arial, sans-serif;
            background: radial-gradient(1200px 700px at 30% 10%, #122040 0%, var(--bg) 55%);
            margin: 0;
            color: var(--text);
        }
        .container { min-height: 100vh; display: grid; place-items: center; padding: 16px; }
        .card {
            width: 100%;
            max-width: 420px;
            background: linear-gradient(180deg, rgba(17, 28, 51, .92) 0%, rgba(15, 23, 42, .92) 100%);
            border-radius: 14px;
            padding: 24px;
            box-shadow: 0 10px 30px rgba(0,0,0,.35);
            border: 1px solid var(--border);
        }
        h1 { margin-top: 0; margin-bottom: 4px; font-size: 24px; text-align: center; }
        .brand { color: var(--muted); margin: 0 0 16px; font-size: 14px; text-align: center; }
        .brand .accent { color: var(--accent); font-weight: 700; }
        label { display: block; margin-top: 14px; font-weight: 600; font-size: 14px; color: #dbe3f0; }
        input[type="email"], input[type="password"] {
            width: 100%;
            margin-top: 6px;
            padding: 10px 12px;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: rgba(255, 255, 255, .04);
            color: var(--text);
        }
        input[type="email"]::placeholder, input[type="password"]::placeholder { color: #94a3b8; }
        input[type="email"]:focus, input[type="password"]:focus {
            outline: none;
            border-color: rgba(96, 165, 250, .65);
            box-shadow: 0 0 0 3px rgba(96, 165, 250, .2);
        }
        .remember { margin-top: 14px; display: flex; gap: 8px; align-items: center; font-size: 14px; color: var(--muted); }
        .error {
            margin-top: 12px;
            color: var(--danger);
            font-size: 14px;
            background: rgba(239, 68, 68, .12);
            border: 1px solid rgba(239, 68, 68, .28);
            border-radius: 8px;
            padding: 10px 12px;
        }
        button {
            margin-top: 18px;
            width: 100%;
            border: 0;
            border-radius: 8px;
            padding: 11px;
            background: var(--primary);
            color: #fff;
            cursor: pointer;
            font-weight: 600;
        }
        button:hover { background: var(--primary-hover); }
    </style>
</head>
<body>
<div class="container">
    <form class="card" method="POST" action="{{ route('login.attempt') }}">
        @csrf
        <h1>Login</h1>
        <p class="brand"><span class="accent">Xen</span>shoot</p>

        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="contoh@email.com" required>

        <label for="password">Password</label>
        <input id="password" name="password" type="password" placeholder="Masukkan password" required>

        <label class="remember">
            <input type="checkbox" name="remember" value="1">
            Ingat saya
        </label>

        @error('email')
            <div class="error">{{ $message }}</div>
        @enderror

        <button type="submit">Masuk</button>
    </form>
</div>
</body>
</html>
