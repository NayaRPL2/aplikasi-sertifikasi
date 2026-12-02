<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil Peserta</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #09090b;
            color: white;
        }

        header {
            background: #ec008c;
            color: white;
            padding: 18px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header strong {
            font-size: 20px;
        }

        main {
            max-width: 650px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .card {
            background: #18181b;
            padding: 25px;
            border-radius: 8px;
            border: 1px solid #3f3f46;
        }

        h2 {
            color: #f472b6;
            margin-top: 0;
        }

        p {
            color: #a1a1aa;
            line-height: 1.6;
        }

        label {
            display: block;
            margin: 16px 0 7px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 11px;
            background: #09090b;
            color: white;
            border: 1px solid #52525b;
            border-radius: 5px;
            font-size: 15px;
        }

        input:focus {
            outline: 1px solid #ec008c;
            border-color: #ec008c;
        }

        .error {
            color: #f472b6;
            margin-top: 5px;
            font-size: 13px;
        }

        .buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 22px;
        }

        .button {
            display: inline-block;
            padding: 11px 16px;
            border: 1px solid #ec008c;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
            font-family: Arial, sans-serif;
            text-align: center;
        }

        .save {
            background: #ec008c;
            color: white;
        }

        .save:hover {
            background: #c90078;
        }

        .back {
            background: transparent;
            color: white;
        }

        .back:hover {
            background: #27272a;
        }

        @media (max-width: 550px) {
            header {
                padding: 15px 20px;
            }

            main {
                margin-top: 25px;
            }

            .buttons .button {
                flex: 1;
            }
        }
    </style>
</head>

<body>

<header>
    <strong>Edit Profil Peserta</strong>
</header>

<main>
    <section class="card">
        <h2>Edit Data Saya</h2>
        <p>Periksa dan ubah data profil kamu di bawah ini.</p>

        <form action="{{ route('peserta.update') }}" method="POST">
            @csrf
            @method('PUT')

            <label for="nama">Nama Lengkap</label>
            <input
                type="text"
                id="nama"
                name="nama"
                maxlength="100"
                value="{{ old('nama', $peserta->nama) }}"
                required
            >
            @error('nama')
                <div class="error">{{ $message }}</div>
            @enderror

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
                oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 5)"
                value="{{ old('nik', $peserta->nik) }}"
                required
            >
            @error('nik')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="email">Email</label>
            <input
                type="email"
                id="email"
                name="email"
                maxlength="255"
                value="{{ old('email', $peserta->email) }}"
                required
            >
            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror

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
                oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 13)"
                value="{{ old('no_hp', $peserta->no_hp) }}"
                required
            >
            @error('no_hp')
                <div class="error">{{ $message }}</div>
            @enderror

            <div class="buttons">
                <button type="submit" class="button save">
                    Simpan Perubahan
                </button>

                <a href="{{ route('peserta.dashboard') }}"
                   class="button back">
                    Batal
                </a>
            </div>
        </form>
    </section>
</main>

</body>
</html>