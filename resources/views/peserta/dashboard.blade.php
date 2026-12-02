<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Peserta</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #09090b;
            color: #ffffff;
        }

        header {
            background: #18181b;
            color: white;
            padding: 18px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #ec008c;
        }

        header h2 {
            margin: 0;
            font-size: 20px;
        }

        .logout {
            background: #ec008c;
            color: white;
            border: 1px solid #ec008c;
            padding: 9px 16px;
            border-radius: 6px;
            cursor: pointer;
        }

        .logout:hover,
        .edit-button:hover {
            background: #c90078;
        }

        main {
            max-width: 850px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .welcome,
        .card {
            background: #18181b;
            color: white;
            padding: 22px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #3f3f46;
        }

        .welcome h1 {
            color: #f472b6;
            font-size: 24px;
        }

        .welcome p {
            color: #d4d4d8;
            line-height: 1.6;
        }

        .card h3 {
            color: #f472b6;
            margin-top: 0;
        }

        .edit-button {
            display: inline-block;
            background: #ec008c;
            color: white;
            padding: 10px 16px;
            border: 1px solid #ec008c;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
        }

        .data {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 22px 18px;
        }

        .label {
            color: #a1a1aa;
            font-size: 13px;
            margin-bottom: 6px;
        }

        .value {
            color: #ffffff;
            font-weight: bold;
            overflow-wrap: anywhere;
        }

        .success-message {
            background: #27202a;
            color: #f9a8d4;
            border: 1px solid #9d174d;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        @media (max-width: 550px) {
            .data {
                grid-template-columns: 1fr;
                gap: 18px;
            }

            header {
                padding: 15px;
            }

            main {
                margin: 20px auto;
                padding: 0 15px;
            }

            .welcome,
            .card {
                padding: 18px;
            }

            .welcome h1 {
                font-size: 21px;
            }
        }
    </style>
</head>

<body>

    <header>
        <h2>Dashboard Peserta</h2>

        <form action="{{ route('peserta.logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout">Logout</button>
        </form>
    </header>

    <main>

        @if (session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        <section class="welcome">
            <h1>Selamat Datang, {{ $peserta->nama }}!</h1>

            <p>
                Berikut adalah informasi data peserta dan skema
                sertifikasi yang terdaftar.
            </p>
        </section>

        <section class="card">

            <div style="margin-bottom: 20px;">
                <a href="{{ route('peserta.edit') }}" class="edit-button">
                    Edit Profil
                </a>
            </div>

            <h3>Data Peserta</h3>

            <div class="data">

                <div>
                    <div class="label">Nama Lengkap</div>
                    <div class="value">{{ $peserta->nama }}</div>
                </div>

                <div>
                    <div class="label">NIK</div>
                    <div class="value">{{ $peserta->nik }}</div>
                </div>

                <div>
                    <div class="label">Email</div>
                    <div class="value">{{ $peserta->email }}</div>
                </div>

                <div>
                    <div class="label">Nomor HP</div>
                    <div class="value">{{ $peserta->no_hp }}</div>
                </div>

                <div>
                    <div class="label">Skema Sertifikasi</div>
                    <div class="value">
                        {{ $peserta->skemaSertifikasi->nama ?? 'Belum ditentukan' }}
                    </div>
                </div>

            </div>
        </section>

    </main>

</body>
</html>