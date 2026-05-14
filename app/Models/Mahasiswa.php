<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory;

    protected $table = 'mahasiswa';
    protected $fillable = ['nim', 'nama', 'semester', 'no_hp', 'aktif'];
    protected $casts = ['aktif' => 'boolean'];
    const UPDATED_AT = null;

    public function pembayaranKas()
    {
        return $this->hasMany(PembayaranKas::class);
    }
}