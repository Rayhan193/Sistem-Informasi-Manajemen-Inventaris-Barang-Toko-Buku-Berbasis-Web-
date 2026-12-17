<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Buku extends Model
{
    use HasFactory;

    protected $table = 'buku';

    protected $primaryKey = 'id_buku';

    protected $fillable = [
        'id_kategori',
        'isbn',
        'judul_buku',
        'pengarang',
        'penerbit',
        'tahun_terbit',
        'harga_beli',
        'harga_jual',
        'stok',
        'stok_minimum',
    ];

    protected $casts = [
        'tahun_terbit' => 'integer',
        'harga_beli' => 'decimal:2',
        'harga_jual' => 'decimal:2',
        'stok' => 'integer',
        'stok_minimum' => 'integer',
    ];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    public function transaksiMasuk(): HasMany
    {
        return $this->hasMany(TransaksiMasuk::class, 'id_buku', 'id_buku');
    }

    public function transaksiKeluar(): HasMany
    {
        return $this->hasMany(TransaksiKeluar::class, 'id_buku', 'id_buku');
    }

    public function scopeStokMenipis(Builder $query): Builder
    {
        return $query->whereColumn('stok', '<=', 'stok_minimum');
    }

    public function scopeCari(Builder $query, ?string $keyword): Builder
    {
        $keyword = trim((string) $keyword);
        if ($keyword === '') {
            return $query;
        }

        return $query->where(function (Builder $q) use ($keyword) {
            $q->where('isbn', 'like', "%{$keyword}%")
                ->orWhere('judul_buku', 'like', "%{$keyword}%")
                ->orWhere('pengarang', 'like', "%{$keyword}%")
                ->orWhere('penerbit', 'like', "%{$keyword}%")
                ->orWhereHas('kategori', function (Builder $kq) use ($keyword) {
                    $kq->where('nama_kategori', 'like', "%{$keyword}%")
                        ->orWhere('kode_rak', 'like', "%{$keyword}%");
                });
        });
    }

    /**
     * Evaluate minimum stock status: 'habis', 'menipis', or 'aman'.
     */
    public function cekStokMin(): string
    {
        if ($this->stok <= 0) {
            return 'habis';
        }

        if ($this->stok <= $this->stok_minimum) {
            return 'menipis';
        }

        return 'aman';
    }

    public function isStokMenipis(): bool
    {
        return $this->stok <= $this->stok_minimum;
    }
}
