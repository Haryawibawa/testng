<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str; // ✅ tambahkan

class Presensi extends Model
{
    use HasFactory, HasUlids;

    protected $table = 'presensi';
    protected $primaryKey = 'id_presensi';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_presensi',
        'nim',
        'tgl',
        'jammasuk',
        'jamkeluar',
        'jamkerja',
        'status',
    ];

    // ✅ Tambahkan ini
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) Str::ulid();
            }
        });
    }

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'nim', 'nim');
    }

 public function tugas()
{
    return $this->belongsToMany(
        Tugas::class,
        'presensi_tugas',
        'presensi_id',
        'tugas_id'
    )
    ->withPivot(['catatan']) // hanya catatan
    ->withTimestamps();
}



}
