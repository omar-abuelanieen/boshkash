<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>Login</title>

    <style>
        body {
            margin: 0;
            font-family: Arial;
            background: linear-gradient(135deg, #020617, #0f172a);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            color: white;
        }

        .card {
            background: #020617;
            padding: 40px;
            border-radius: 15px;
            width: 300px;
            box-shadow: 0 0 20px rgba(34,197,94,0.2);
            text-align: center;
        }

        .card h2 {
            color: #22c55e;
            margin-bottom: 20px;
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 8px;
            border: none;
            background: #0f172a;
            color: white;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #22c55e;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            margin-top: 10px;
        }

        a {
            color: #22c55e;
            text-decoration: none;
            display: block;
            margin-top: 15px;
        }
    </style>
</head>

<body>

<div class="card">
    <h2>⚽ Login</h2>

    <form method="POST" action="{{ route('login.submit') }}">
        @csrf

        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>

        <button type="submit">Login</button>
    </form>

    <a href="{{ route('register') }}">Create account</a>
</div>

</body>
</html>
