<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Sertifikasi</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, sans-serif;
            background: #09090b;
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 20px;
        }

        .container {
            max-width: 750px;
        }

        h1 {
            font-size: 32px;
            margin-bottom: 20px;
        }

        p {
            color: #a1a1aa;
            line-height: 1.7;
            margin-bottom: 30px;
        }

        .button {
            display: inline-block;
            padding: 12px 25px;
            background: #ec008c;
            color: white;
            border: 1px solid #ec008c;
            border-radius: 6px;
            text-decoration: none;
            font-size: 15px;
        }

        .button:hover {
            background: #c90078;
        }

        .top-button {
            position: absolute;
            top: 25px;
            right: 30px;
        }

        @media (max-width: 600px) {
            .top-button {
                top: 15px;
                right: 15px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Selamat Datang di Aplikasi Sertifikasi</h1>

        <p>
            Sistem informasi untuk mengelola data peserta
            dan skema sertifikasi kompetensi.
        </p>

        <a href="{{ url('/admin/login') }}" class="button top-button">
            Login/Register
        </a>
    </div>
</body>

</html>
