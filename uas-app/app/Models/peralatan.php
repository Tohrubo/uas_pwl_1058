<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class peralatan extends Model
{
    use HasFactory, Notifiable;

    protected $table = 'peralatans';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'kode_alat',
        'nama_alat',
        'kategori',
        'stok',
        'kondisi'
    ];

    // Relasi ke transaksi_peminjaman
    public function transaksi_peminjaman()
    {
        return $this->hasMany(transaksi_peminjaman::class, 'peralatan_id', 'id');
    }
}
