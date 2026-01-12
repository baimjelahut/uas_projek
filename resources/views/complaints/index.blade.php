<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pengaduan</title>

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
            padding: 40px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: #ffffff;
            padding: 32px;
            border-radius: 20px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.15);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        .header h2 {
            font-size: 24px;
            font-weight: 700;
            color: #0f172a;
        }

        .btn-add {
            padding: 12px 18px;
            border-radius: 12px;
            background: linear-gradient(135deg, #2563eb, #38bdf8);
            color: white;
            font-weight: 600;
            text-decoration: none;
            transition: 0.3s;
        }

        .btn-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(37,99,235,0.35);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: #f1f5f9;
        }

        th, td {
            padding: 14px 16px;
            text-align: left;
            font-size: 14px;
        }

        th {
            font-weight: 600;
            color: #334155;
        }

        tbody tr {
            border-bottom: 1px solid #e2e8f0;
            transition: 0.2s;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        .badge {
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }

        .badge-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .badge-proses {
            background: #dbeafe;
            color: #1e40af;
        }

        .badge-selesai {
            background: #dcfce7;
            color: #166534;
        }

        .actions {
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 8px 14px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-edit {
            background: #e0f2fe;
            color: #075985;
        }

        .btn-edit:hover {
            background: #bae6fd;
        }

        .btn-delete {
            background: #fee2e2;
            color: #991b1b;
        }

        .btn-delete:hover {
            background: #fecaca;
        }

        .footer-text {
            margin-top: 24px;
            text-align: center;
            font-size: 13px;
            color: #64748b;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h2>Data Pengaduan Masyarakat</h2>
        <a href="{{ route('complaints.create') }}" class="btn-add">+ Tambah Pengaduan</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>Judul</th>
                <th>Status</th>
                <th width="160">Aksi</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($complaints as $c)
            <tr>
                <td>{{ $c->nama }}</td>
                <td>{{ $c->judul }}</td>
                <td>
                    @if ($c->status === 'pending')
                        <span class="badge badge-pending">Pending</span>
                    @elseif ($c->status === 'proses')
                        <span class="badge badge-proses">Diproses</span>
                    @else
                        <span class="badge badge-selesai">Selesai</span>
                    @endif
                </td>
                <td>
                    <div class="actions">
                        <a href="{{ route('complaints.edit', $c->id) }}" class="btn btn-edit">
                            Edit
                        </a>

                        <form action="{{ route('complaints.destroy', $c->id) }}" method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus pengaduan ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-delete">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4" style="text-align:center; padding: 24px;">
                    Data pengaduan belum tersedia
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>

    <div class="footer-text">
        © {{ date('Y') }} Sistem Pengaduan Masyarakat
    </div>
</div>

</body>
</html>
