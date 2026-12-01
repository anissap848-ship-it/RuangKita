<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'waktu_mulai' => 'datetime',
        'waktu_selesai' => 'datetime',
        'total_harga' => 'decimal:2',
        'denda' => 'decimal:2',
    ];

    public function ruang()
    {
        return $this->belongsTo(Ruang::class);
    }
}
