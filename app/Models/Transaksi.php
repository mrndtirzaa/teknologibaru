<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'transaksis';

    // Primary key bukan "id", tapi "id_transaksi"
    protected $primaryKey = 'id_transaksi';

    // Primary key bertipe integer dan auto-increment
    public $incrementing = true;
    protected $keyType = 'int';

    // Kolom yang boleh diisi massal (fillable)
    protected $fillable = [
        'user_id',
        'jenis',
        'kategori',
        'jumlah',
        'tanggal',
        'keterangan'
    ];

    // Kalau tabel kamu tidak memiliki kolom created_at dan updated_at,
    // aktifkan baris di bawah ini:
    // public $timestamps = false;
}
