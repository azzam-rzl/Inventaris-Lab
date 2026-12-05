<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ruangan extends Model
{
    protected $table = 'ruangan';

    protected $fillable = ['kode', 'nama', 'penanggung_jawab_id'];

    public function penanggungJawab(): BelongsTo
    {
        return $this->belongsTo(PenanggungJawab::class);
    }

    public function barang(): HasMany
    {
        return $this->hasMany(Barang::class);
    }
}
