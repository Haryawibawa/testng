<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nilai extends Model
{
    use HasFactory;
    protected $table = 'nilai_mahasiswa';
    protected $fillable = [
        'nilai',
        'nim',
        'id_komponen',
        'id_spv',
    ];
    protected $keyType = 'string';
    protected $primaryKey = 'id';
    public $timestamps = true;

    public function nim()
    {
        return $this->belongsTo(Mahasiswa::class, 'nim', 'nim'); 
    }

    public function komponen()
    {
        return $this->belongsTo(Komponen::class, 'id_komponen'); 
    }


}


