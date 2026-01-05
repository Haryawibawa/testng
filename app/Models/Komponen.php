<?php

namespace App\Models;
use Illuminate\Auth\Authenticatable as AuthenticableTrait;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Komponen extends Model
{
    use HasFactory, HasUuids, AuthenticableTrait;
    protected $table = 'komponen_penilaian';
    protected $fillable = [
        'komponen',
    ];
    protected $primaryKey = 'id_komponen';
    public $timestamps = true;
}
