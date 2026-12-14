<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class transaksi_peminjaman extends Model
{
    use HasFactory, Notifiable;

    protected $table = 'transaksi_peminjaman';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'user_id',
        'peralatan_id',
        'jumlah',
        'tanggal_pinjam',
        'tanggal_kembali',
        'status'
    ];

    // Relasi ke users
    public function user()
    {
        return $this->belongsTo(User::class, 'id', 'user_id');
    }

    // Relasi ke peralatan
    public function peralatans()
    {
        return $this->belongsTo(peralatan::class, 'id', 'peralatan_id');
    }
}
