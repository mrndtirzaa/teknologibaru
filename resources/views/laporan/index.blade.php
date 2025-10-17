<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(180deg, #4fc3f7, #81d4fa);
            padding: 40px;
            color: #01579b;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 15px;
            max-width: 1000px;
            margin: auto;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            margin-bottom: 25px;
            font-weight: 600;
            color: #0277bd;
        }
        form {
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            justify-content: center;
        }
        select, input, button {
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #81d4fa;
            font-size: 14px;
        }
        button {
            background-color: #00acc1;
            color: white;
            border: none;
            cursor: pointer;
            transition: 0.2s;
        }
        button:hover {
            background-color: #00838f;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            font-size: 14px;
        }
        th, td {
            padding: 10px;
            border: 1px solid #b3e5fc;
            text-align: center;
        }
        th {
            background-color: #0288d1;
            color: white;
        }
        a, form button {
            text-decoration: none;
            color: white;
        }
        .edit-btn {
            background: #29b6f6;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 13px;
        }
        .delete-btn {
            background: #ef5350;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 13px;
        }
        .no-data {
            text-align: center;
            color: #0288d1;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Laporan Keuangan</h2>

        {{-- 🔍 Form Filter --}}
        <form method="GET" action="{{ route('laporan.index') }}">
            <select name="jenis">
                <option value="semua" {{ request('jenis') == 'semua' ? 'selected' : '' }}>Semua</option>
                <option value="pemasukan" {{ request('jenis') == 'pemasukan' ? 'selected' : '' }}>Pemasukan</option>
                <option value="pengeluaran" {{ request('jenis') == 'pengeluaran' ? 'selected' : '' }}>Pengeluaran</option>
            </select>
            <input type="date" name="tanggal_dari" value="{{ request('tanggal_dari') }}">
            <input type="date" name="tanggal_sampai" value="{{ request('tanggal_sampai') }}">
            <button type="submit">Filter</button>
        </form>

        {{-- 📋 Tabel Transaksi --}}
        <table>
            <tr>
                <th>Tanggal</th>
                <th>Jenis</th>
                <th>Kategori</th>
                <th>Jumlah</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
            @forelse($transaksis as $t)
            <tr>
                <td>{{ $t->tanggal }}</td>
                <td>{{ ucfirst($t->jenis) }}</td>
                <td>{{ $t->kategori }}</td>
                <td>Rp {{ number_format($t->jumlah, 0, ',', '.') }}</td>
                <td>{{ $t->keterangan }}</td>
                <td>
                    {{-- 🟦 Tombol Edit (gunakan id_transaksi biar tidak error) --}}
                    <a href="{{ route('laporan.edit', ['id_transaksi' => $t->id_transaksi]) }}" class="edit-btn">Edit</a>

                    {{-- 🟥 Tombol Hapus --}}
                    <form action="{{ route('laporan.destroy', ['id_transaksi' => $t->id_transaksi]) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="delete-btn" onclick="return confirm('Yakin ingin menghapus transaksi ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="no-data">Tidak ada transaksi ditemukan.</td>
            </tr>
            @endforelse
        </table>
    </div>
</body>
</html>
