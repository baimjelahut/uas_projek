<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Pengaduan</title>

    {{-- Google Font --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            min-height: 100vh;
            margin: 0;
            background: linear-gradient(135deg, #0f172a, #020617);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .card {
            background: #ffffff;
            width: 100%;
            max-width: 480px;
            padding: 32px;
            border-radius: 20px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.15);
        }

        .card h2 {
            margin-bottom: 24px;
            font-size: 24px;
            font-weight: 700;
            text-align: center;
            color: #0f172a;
        }

        .form-group {
            margin-bottom: 16px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 6px;
            color: #334155;
        }

        input, textarea {
            width: 100%;
            padding: 12px 14px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        input:focus, textarea:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37,99,235,0.15);
        }

        textarea {
            resize: none;
            min-height: 120px;
        }

        button {
            width: 100%;
            margin-top: 10px;
            padding: 14px;
            border-radius: 14px;
            border: none;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            color: white;
            background: linear-gradient(135deg, #2563eb, #38bdf8);
            transition: all 0.3s ease;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(37,99,235,0.35);
        }

        .footer-text {
            margin-top: 20px;
            text-align: center;
            font-size: 13px;
            color: #64748b;
        }
    </style>
</head>
<body>

<div class="card">
    <h2>Edit Pengaduan</h2>

    {{-- GANTI store ➜ update --}}
    <form action="{{ route('complaints.update', $complaint->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Nama</label>
            <input
                type="text"
                name="nama"
                value="{{ old('nama', $complaint->nama) }}"
                required
            >
        </div>

        <div class="form-group">
            <label>Judul Pengaduan</label>
            <input
                type="text"
                name="judul"
                value="{{ old('judul', $complaint->judul) }}"
                required
            >
        </div>

        <div class="form-group">
            <label>Isi Pengaduan</label>
            <textarea name="isi_pengaduan" required>{{ old('isi_pengaduan', $complaint->isi_pengaduan) }}</textarea>
        </div>

        <button type="submit">Simpan Perubahan</button>
    </form>

    <div class="footer-text">
        © {{ date('Y') }} Sistem Pengaduan Masyarakat
    </div>
</div>

</body>
</html>
