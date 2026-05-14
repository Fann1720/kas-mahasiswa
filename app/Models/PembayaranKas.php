<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PembayaranKas extends Model
{
    use HasFactory;

    protected $table = 'pembayaran_kas';
    protected $fillable = [
        'mahasiswa_id', 'bulan', 'tahun', 'nominal', 
        'tanggal_bayar', 'status', 'dicatat_oleh', 'catatan'
    ];
    protected $casts = [
        'tanggal_bayar' => 'date',
        'nominal' => 'integer',
    ];
    const UPDATED_AT = null;

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class);
    }
}