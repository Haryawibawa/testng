<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tugas extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul',
        'deskripsi',
        'mahasiswa',
        'deadline',
        'status',
    ];

    public function presensi()
    {
        return $this->belongsToMany(Presensi::class, 'presensi_tugas')
            ->withPivot(['catatan'])
            ->withTimestamps();
    }

    // Tidak perlu relasi mahasiswa
}
