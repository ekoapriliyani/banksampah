<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Transaksi;
use App\Models\User;

class Nasabah extends Model
{
    use HasFactory;

    protected $table = 'nasabah';

    protected $fillable = [
        'user_id',
        'nama',
        'alamat',
        'no_hp',
    ];

    // 🔥 RELASI KE USER
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // 🔥 RELASI KE TRANSAKSI
    public function transaksi()
    {
        return $this->hasMany(Transaksi::class, 'user_id', 'user_id');
    }

    // 🔥 SALDO OTOMATIS
    public function getSaldoAttribute()
    {
        return $this->transaksi()
            ->where('status', 'approved')
            ->sum('total');
    }
}