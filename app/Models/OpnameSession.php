<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OpnameSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'keterangan',
    ];

    public function stockOpnames()
    {
        return $this->hasMany(StockOpname::class, 'opname_session_id');
    }
}
