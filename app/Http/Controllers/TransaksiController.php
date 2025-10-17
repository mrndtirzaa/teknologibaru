<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use Illuminate\Support\Facades\Auth;

class TransaksiController extends Controller
{
    // Dashboard - saldo dan transaksi terbaru
    public function dashboard()
    {
        $userId = Auth::id();

        $saldo = Transaksi::where('user_id', $userId)
            ->selectRaw("SUM(CASE WHEN jenis='pemasukan' THEN jumlah ELSE -jumlah END) as total")
            ->value('total') ?? 0;

        $transaksis = Transaksi::where('user_id', $userId)
            ->orderByDesc('tanggal')
            ->take(5)
            ->get();

        return view('transaksi.dashboard', compact('saldo', 'transaksis'));
    }

    // Form tambah transaksi
    public function create()
    {
        return view('transaksi.create');
    }

    // Simpan transaksi baru
    public function store(Request $request)
    {
        $request->validate([
            'jenis' => 'required|in:pemasukan,pengeluaran',
            'kategori' => 'required|string|max:255',
            'jumlah' => 'required|numeric|min:0',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string|max:255',
        ]);

        Transaksi::create([
            'user_id' => Auth::id(),
            'jenis' => $request->jenis,
            'kategori' => $request->kategori,
            'jumlah' => $request->jumlah,
            'tanggal' => $request->tanggal,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('dashboard')->with('success', 'Transaksi berhasil disimpan!');
    }
}
