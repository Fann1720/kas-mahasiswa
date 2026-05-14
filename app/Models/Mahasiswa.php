<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Kelas;

class Mahasiswa extends Model
{
    use HasFactory;

    protected $table = 'mahasiswa';
    protected $fillable = ['nim', 'nama', 'semester', 'kelas_id', 'no_hp', 'aktif'];
    protected $casts = ['aktif' => 'boolean'];
    const UPDATED_AT = null;

    public function pembayaranKas()
    {
        return $this->hasMany(PembayaranKas::class);
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }
}