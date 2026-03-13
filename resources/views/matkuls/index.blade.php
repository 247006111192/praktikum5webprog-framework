<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Matkul</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 24px;
            background: #f5f7fb;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
            background: #fff;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
        }
        h1 {
            margin-top: 0;
        }
        .alert {
            padding: 10px 12px;
            border-radius: 6px;
            margin-bottom: 14px;
            font-size: 14px;
        }
        .alert-success {
            background: #e8f8ee;
            color: #1f7a44;
        }
        .alert-error {
            background: #fdeaea;
            color: #a12626;
        }
        form {
            margin-bottom: 20px;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
        }
        .field {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        input {
            border: 1px solid #cfd6e4;
            border-radius: 6px;
            padding: 8px 10px;
            font-size: 14px;
        }
        .actions {
            margin-top: 12px;
            display: flex;
            gap: 8px;
        }
        button,
        .btn-link {
            border: none;
            border-radius: 6px;
            padding: 8px 12px;
            color: #fff;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
            display: inline-block;
        }
        .btn-primary {
            background: #2a66f0;
        }
        .btn-secondary {
            background: #64748b;
        }
        .btn-warning {
            background: #d97706;
        }
        .btn-danger {
            background: #dc2626;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }
        th,
        td {
            border-bottom: 1px solid #e7ebf3;
            padding: 10px;
            text-align: left;
            vertical-align: top;
        }
        .row-actions {
            display: flex;
            gap: 8px;
            align-items: center;
        }
        .inline-form {
            display: inline-flex;
            margin: 0;
        }
        .row-actions .btn-link,
        .row-actions button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 34px;
            padding: 0 12px;
        }
        @media (max-width: 768px) {
            .grid {
                grid-template-columns: 1fr;
            }
            .row-actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>CRUD Matkul</h1>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ $editMatkul ? route('matkuls.update', $editMatkul) : route('matkuls.store') }}">
            @csrf
            @if ($editMatkul)
                @method('PUT')
            @endif

            <div class="grid">
                <div class="field">
                    <label for="kode">Kode</label>
                    <input
                        type="text"
                        id="kode"
                        name="kode"
                        value="{{ old('kode', $editMatkul->kode ?? '') }}"
                        required
                    >
                </div>

                <div class="field">
                    <label for="nama">Nama</label>
                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        value="{{ old('nama', $editMatkul->nama ?? '') }}"
                        required
                    >
                </div>

                <div class="field">
                    <label for="jurusan">Jurusan</label>
                    <input
                        type="text"
                        id="jurusan"
                        name="jurusan"
                        value="{{ old('jurusan', $editMatkul->jurusan ?? '') }}"
                        required
                    >
                </div>
            </div>

            <div class="actions">
                <button type="submit" class="btn-primary">
                    {{ $editMatkul ? 'Update' : 'Simpan' }}
                </button>

                @if ($editMatkul)
                    <a href="{{ route('matkuls.index') }}" class="btn-link btn-secondary">Batal</a>
                @endif
            </div>
        </form>

        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama</th>
                    <th>Jurusan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($matkuls as $matkul)
                    <tr>
                        <td>{{ $matkul->kode }}</td>
                        <td>{{ $matkul->nama }}</td>
                        <td>{{ $matkul->jurusan }}</td>
                        <td>
                            <div class="row-actions">
                                <a href="{{ route('matkuls.index', ['edit' => $matkul->id]) }}" class="btn-link btn-warning">Edit</a>

                                <form action="{{ route('matkuls.destroy', $matkul) }}" method="POST" class="inline-form" onsubmit="return confirm('Yakin hapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">Belum ada data matkul.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>
