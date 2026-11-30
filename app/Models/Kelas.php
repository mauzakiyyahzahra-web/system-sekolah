<?php

namespace App\Models;

use Database\Factories\KelasFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Kelas extends Model
{
    /** @use HasFactory<KelasFactory> */
    use HasFactory;

    protected $table = 'kelas';

    protected $fillable = [
        'tingkat',
        'rombel',
        'ruang',
        'jumlah_siswa',
        'wali_kelas_id',
        'kehadiran_bulanan',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_siswa' => 'integer',
            'kehadiran_bulanan' => 'integer',
        ];
    }

    public function waliKelas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'wali_kelas_id');
    }
}
