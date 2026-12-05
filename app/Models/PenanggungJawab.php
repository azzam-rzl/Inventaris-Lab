<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PenanggungJawab extends Model
{
    protected $table = 'penanggung_jawab';

    protected $fillable = ['nama', 'kontak'];

    public function ruangan(): HasMany
    {
        return $this->hasMany(Ruangan::class);
    }
}
