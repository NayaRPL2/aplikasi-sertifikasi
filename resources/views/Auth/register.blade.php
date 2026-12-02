<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Peserta</title>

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
            padding: 25px;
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
            margin: 15px 0 7px;
        }

        input, select {
            width: 100%;
            padding: 10px;
            background: #18181b;
            color: white;
            border: 1px solid #52525b;
            border-radius: 5px;
        }

        input:focus, select:focus {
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
            margin-top: 22px;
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

            <h1>Register Peserta</h1>
            <p>Lengkapi data diri untuk mendaftar sertifikasi.</p>

            @if ($errors->any())
                @foreach ($errors->all() as $error)
                    <p class="error">{{ $error }}</p>
                @endforeach
            @endif

            <form method="POST"
                  action="{{ route('peserta.register.store') }}">
                @csrf

                <label for="nama">Nama Peserta</label>
                <input
                    type="text"
                    id="nama"
                    name="nama"
                    maxlength="100"
                    value="{{ old('nama') }}"
                    autocomplete="name"
                    required
                >

                <label for="nik">NIK</label>
                <input
                    type="text"
                    id="nik"
                    name="nik"
                    minlength="4"
                    maxlength="5"
                    pattern="[0-9]{4,5}"
                    inputmode="numeric"
                    title="NIK harus terdiri dari 4 sampai 5 angka."
                    value="{{ old('nik') }}"
                    oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 5)"
                    required
                >

                <label for="email">Email Peserta</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    maxlength="255"
                    value="{{ old('email') }}"
                    autocomplete="email"
                    required
                >

                <label for="no_hp">Nomor HP</label>
                <input
                    type="tel"
                    id="no_hp"
                    name="no_hp"
                    minlength="12"
                    maxlength="13"
                    pattern="[0-9]{12,13}"
                    inputmode="numeric"
                    title="Nomor HP harus terdiri dari 12 sampai 13 angka."
                    value="{{ old('no_hp') }}"
                    oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 13)"
                    required
                >

                <label for="skema_sertifikasi_id">
                    Skema Sertifikasi
                </label>

                <select
                    id="skema_sertifikasi_id"
                    name="skema_sertifikasi_id"
                    required
                >
                    <option value="">-- Pilih Skema Sertifikasi --</option>

                    @foreach ($skema as $item)
                        <option
                            value="{{ $item->id }}"
                            {{ old('skema_sertifikasi_id') == $item->id
                                ? 'selected' : '' }}
                        >
                            {{ $item->nama }}
                        </option>
                    @endforeach
                </select>

                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    minlength="8"
                    autocomplete="new-password"
                    required
                >

                <label for="password_confirmation">
                    Konfirmasi Password
                </label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    minlength="8"
                    autocomplete="new-password"
                    required
                >

                <button type="submit" class="button submit">
                    Register Peserta
                </button>
            </form>

            <p>
                Sudah punya akun?
                <a href="{{ route('peserta.login') }}" class="link">
                    Login di sini
                </a>
            </p>

        </div>
    </div>
</body>
</html>