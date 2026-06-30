<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Karyawan extends Model
{
    protected $table = 'karyawan';
    protected $primaryKey = 'id_karyawan';
    public $timestamps = false;
    protected $fillable = ['nama', 'jabatan', 'no_hp'];

    protected function casts(): array
    {
        return ['created_at' => 'datetime'];
    }

    public function pengumpulanSampah(): HasMany
    {
        return $this->hasMany(PengumpulanSampah::class, 'id_karyawan', 'id_karyawan');
    }
}
