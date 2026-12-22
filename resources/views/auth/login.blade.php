<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | 3D Cafe</title>
    <style>
        * { box-sizing: border-box; }
        * { border-radius: 0 !important; font-family: "Times New Roman", Times, serif !important; }

        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 20px;
            background: #F5F4EF;
            color: #1D1D1B;
        }

        .login-card {
            width: 100%;
            max-width: 380px;
            padding: 24px;
            background: #FFFFFF;
            border: 1px solid #CBD5E1;
        }

        h1 { margin: 0 0 4px; font-size: 26px; }
        .subtitle { margin: 0 0 20px; color: #475569; }

        label {
            display: block;
            margin: 14px 0 5px;
            font-weight: 700;
        }

        input {
            width: 100%;
            min-height: 40px;
            padding: 8px 10px;
            border: 1px solid #94A3B8;
            background: #FFFFFF;
            font-size: 15px;
        }

        input:focus {
            outline: 3px solid #F4C542;
            outline-offset: 1px;
        }

        button {
            width: 100%;
            min-height: 38px;
            margin-top: 18px;
            padding: 8px 14px;
            border: 1px solid #1D1D1B;
            background: #F4C542;
            color: #1D1D1B;
            font-size: 14px;
            cursor: pointer;
        }

        button:hover,
        button:focus-visible {
            background: #1D1D1B;
            color: #FFFFFF;
        }

        .error {
            margin-top: 6px;
            color: #A21D1D;
            font-size: 13px;
        }

        .notice {
            padding: 9px 10px;
            border: 1px solid #A21D1D;
            background: #FFFFFF;
            color: #A21D1D;
            font-size: 14px;
        }

        @media (max-width: 420px) {
            body { align-items: start; padding-top: 48px; }
            .login-card { padding: 20px 16px; }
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
