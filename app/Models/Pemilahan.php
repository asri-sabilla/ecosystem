<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pemilahan extends Model
{
    protected $table = 'pemilahan';
    protected $primaryKey = 'id_pemilahan';
    public $timestamps = false;
    protected $fillable = ['id_pengumpulan', 'jenis_sampah', 'berat'];

    protected function casts(): array
    {
        return ['berat' => 'decimal:2'];
    }

    public function pengumpulan(): BelongsTo
    {
        return $this->belongsTo(PengumpulanSampah::class, 'id_pengumpulan', 'id_pengumpulan');
    }
}
