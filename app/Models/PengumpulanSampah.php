<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PengumpulanSampah extends Model
{
    protected $table = 'pengumpulan_sampah';
    protected $primaryKey = 'id_pengumpulan';
    public $timestamps = false;
    protected $fillable = ['id_karyawan', 'tanggal', 'sumber', 'berat', 'status'];

    protected function casts(): array
    {
        return ['tanggal' => 'date', 'berat' => 'decimal:2'];
    }

    public function karyawan(): BelongsTo
    {
        return $this->belongsTo(Karyawan::class, 'id_karyawan', 'id_karyawan');
    }

    public function pemilahan(): HasMany
    {
        return $this->hasMany(Pemilahan::class, 'id_pengumpulan', 'id_pengumpulan');
    }
}
