<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Peserta</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #09090b;
            color: white;
            margin: 0;
        }

        .container {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .form-box {
            width: 100%;
            max-width: 400px;
        }

        h1 {
            font-size: 30px;
            margin-bottom: 12px;
        }

        p {
            color: #a1a1aa;
            line-height: 1.6;
        }

        label {
            display: block;
            margin: 16px 0 8px;
        }

        input {
            width: 100%;
            padding: 10px;
            background: #18181b;
            color: white;
            border: 1px solid #52525b;
            border-radius: 5px;
        }

        input:focus {
            outline: 1px solid #ec008c;
            border-color: #ec008c;
        }

        .button {
            display: inline-block;
            padding: 10px 18px;
            background: #ec008c;
            color: white;
            border: 1px solid #ec008c;
            border-radius: 6px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .button:hover {
            background: #c90078;
        }

        .back {
            background: transparent;
            margin-bottom: 15px;
        }

        .submit {
            width: 100%;
            margin-top: 20px;
        }

        .link {
            color: #f472b6;
            text-decoration: none;
        }

        .link:hover {
            text-decoration: underline;
        }

        .error {
            color: #f472b6;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="form-box">

            <a href="{{ url('/') }}" class="button back">
                &larr; Kembali ke Beranda
            </a>

            <h1>Login Peserta</h1>
            <p>Masuk ke akun untuk melihat informasi sertifikasi.</p>

            @if ($errors->any())
                @foreach ($errors->all() as $error)
                    <p class="error">{{ $error }}</p>
                @endforeach
            @endif

            <form method="POST"
                  action="{{ route('peserta.login.authenticate') }}">
                @csrf

                <label for="email">Email Peserta</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    autocomplete="email"
                    required
                >

                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    autocomplete="current-password"
                    required
                >

                <button type="submit" class="button submit">
                    Login Peserta
                </button>
            </form>

            <p>
                Belum punya akun?
                <a href="{{ route('peserta.register') }}" class="link">
                    Register di sini
                </a>
            </p>

        </div>
    </div>
</body>
</html>