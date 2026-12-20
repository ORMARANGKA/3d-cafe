<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | 3D Cafe</title>
    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 24px;
            font-family: Arial, sans-serif;
            background: #f5f1eb;
            color: #30251f;
        }

        .login-card {
            width: 100%;
            max-width: 400px;
            padding: 32px;
            background: #fff;
            border: 1px solid #e8dfd5;
            border-radius: 12px;
        }

        h1 { margin: 0 0 8px; font-size: 25px; }
        .subtitle { margin: 0 0 28px; color: #756b63; }

        label {
            display: block;
            margin: 18px 0 8px;
            font-weight: 600;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #d8cec3;
            border-radius: 7px;
            font-size: 15px;
        }

        button {
            width: 100%;
            margin-top: 24px;
            padding: 13px;
            border: 0;
            border-radius: 7px;
            background: #493326;
            color: white;
            font-size: 15px;
            cursor: pointer;
        }

        .error {
            margin-top: 8px;
            color: #b42318;
            font-size: 13px;
        }

        .notice {
            padding: 12px;
            border-radius: 7px;
            background: #fff1f0;
            color: #b42318;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <main class="login-card">
        <h1>3D Cafe</h1>
        <p class="subtitle">Admin Dashboard</p>

        @if ($errors->any())
            <div class="notice">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.store') }}">
            @csrf

            <label for="email">Email</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                autocomplete="username"
                required
                autofocus
            >

            <label for="password">Password</label>
            <input
                id="password"
                type="password"
                name="password"
                autocomplete="current-password"
                required
            >

            <button type="submit">Masuk</button>
        </form>
    </main>
</body>
</html>
