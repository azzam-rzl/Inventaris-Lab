<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Barang extends Model
{
    public const KONDISI = [
        'baik' => 'Baik',
        'perlu_perbaikan' => 'Perlu perbaikan',
        'rusak' => 'Rusak',
    ];

    protected $table = 'barang';

    protected $fillable = ['kode', 'nama', 'kategori_id', 'ruangan_id', 'kondisi', 'catatan'];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class);
    }

    public function ruangan(): BelongsTo
    {
        return $this->belongsTo(Ruangan::class);
    }
}
