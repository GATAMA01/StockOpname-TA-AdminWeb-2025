<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockOpname extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'user_id',
        'stock_fisik',
        'stock_sistem',
        'selisih',
        'unit',
        'kategori',
        'lokasi',
        'keterangan',
        'batch_id', // Tambahkan kolom batch_id
    ];

    //Tambah relasi 'item'
    public function item()
    {
        return $this->belongsTo(Item::class, 'name', 'name');
    }
    
    // Relasi ke user (petugas)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Jika masih pakai sesi, relasi ke OpnameSession
    public function session()
    {
        return $this->belongsTo(OpnameSession::class, 'opname_session_id');
    }
}
