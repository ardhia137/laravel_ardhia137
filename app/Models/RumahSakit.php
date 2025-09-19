<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RumahSakit extends Model
{
    protected $fillable = [
        'nama_rumah_sakit',
        'alamat',
        'email',
        'telepon'
    ];

    public function pasiens(): HasMany
    {
        return $this->hasMany(Pasien::class);
    }
}
