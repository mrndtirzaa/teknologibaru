@extends('layouts.app')

@section('content')
<div class="container">
    <div style="display: flex; justify-content: flex-end; margin-bottom: 15px;">
    <a href="{{ route('laporan.index') }}" 
       style="
           background-color: #00acc1; 
           color: white; 
           padding: 10px 18px; 
           border-radius: 10px; 
           text-decoration: none; 
           font-weight: 500;
           transition: 0.3s;
           box-shadow: 0 4px 10px rgba(0,0,0,0.1);
       "
       onmouseover="this.style.backgroundColor='#00838f'" 
       onmouseout="this.style.backgroundColor='#00acc1'">
        📊 Laporan Keuangan
    </a>
</div>

    <h2>Dashboard</h2>
    <div>
        <strong>Saldo saat ini: Rp {{ number_format($saldo ?? 0, 2) }}</strong>
    </div>

    <h4>Transaksi Terbaru</h4>
    <ul>
        @forelse($transaksis as $transaksi)
            <li>{{ $transaksi->tanggal }} - {{ $transaksi->jenis }} - {{ $transaksi->kategori }} : Rp {{ number_format($transaksi->jumlah, 2) }}</li>
        @empty
            <li>Tidak ada transaksi.</li>
        @endforelse
    </ul>

    <a href="{{ route('transaksi.create') }}" class="btn btn-success mt-3">Tambah Transaksi</a>
</div>
@endsection
