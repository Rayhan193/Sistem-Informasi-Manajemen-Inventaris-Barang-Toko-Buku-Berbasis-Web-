<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransaksiMasuk extends Model
{
    use HasFactory;

    protected $table = 'transaksi_masuk';

    protected $primaryKey = 'id_masuk';

    protected $fillable = [
        'id_buku',
        'id_user',
        'no_faktur',
        'nama_supplier',
        'jumlah_masuk',
        'tanggal_masuk',
        'keterangan',
    ];

    protected $casts = [
        'jumlah_masuk' => 'integer',
        'tanggal_masuk' => 'datetime',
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
