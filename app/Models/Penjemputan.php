<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjemputan extends Model
{
    protected $table = 'penjemputan';

    protected $fillable = [
         'user_id',
         'alamat',
         'tanggal',
        'jenis_sampah',
       'perkiraan_berat',
         'latitude',
         'longitude',
         'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}