<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Transaksi</title>
    <style>
        body {
            background: linear-gradient(180deg, #4fc3f7, #81d4fa);
            font-family: 'Poppins', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            width: 400px;
        }
        input, select, textarea, button {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #81d4fa;
            border-radius: 8px;
            font-size: 14px;
        }
        button {
            background-color: #00acc1;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background-color: #00838f;
        }
    </style>
</head>
<body>
    <div class="card">
        <h3>Edit Transaksi</h3>
        <form method="POST" action="{{ route('laporan.update', $transaksi->id) }}">
            @csrf
            <label>Jenis</label>
            <select name="jenis" required>
                <option value="pemasukan" {{ $transaksi->jenis == 'pemasukan' ? 'selected' : '' }}>Pemasukan</option>
                <option value="pengeluaran" {{ $transaksi->jenis == 'pengeluaran' ? 'selected' : '' }}>Pengeluaran</option>
            </select>

            <label>Kategori</label>
            <input type="text" name="kategori" value="{{ $transaksi->kategori }}" required>

            <label>Jumlah</label>
            <input type="number" name="jumlah" value="{{ $transaksi->jumlah }}" required>

            <label>Tanggal</label>
            <input type="date" name="tanggal" value="{{ $transaksi->tanggal }}" required>

            <label>Keterangan</label>
            <textarea name="keterangan">{{ $transaksi->keterangan }}</textarea>

            <button type="submit">Simpan Perubahan</button>
        </form>
    </div>
</body>
</html>
