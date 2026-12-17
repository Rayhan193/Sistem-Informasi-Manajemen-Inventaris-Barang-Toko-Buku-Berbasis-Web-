<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransaksiKeluar extends Model
{
    use HasFactory;

    protected $table = 'transaksi_keluar';

    protected $primaryKey = 'id_keluar';

    protected $fillable = [
        'id_buku',
        'id_user',
        'no_referensi',
        'jenis_keluar',
        'jumlah_keluar',
        'tanggal_keluar',
        'keterangan',
    ];

    protected $casts = [
        'jumlah_keluar' => 'integer',
        'tanggal_keluar' => 'datetime',
    ];

    public function buku(): BelongsTo
    {
        return $this->belongsTo(Buku::class, 'id_buku', 'id_buku');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}
