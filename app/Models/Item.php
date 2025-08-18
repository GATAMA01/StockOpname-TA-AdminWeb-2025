<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model; // ← Tambahkan ini!
use App\Models\Unit;
use App\Models\Category;
use App\Models\Location;

class Item extends Model
{
    protected $fillable = [
        'name',
        'stock_sistem',
        'unit_id',
        'category_id',
        'location_id',
    ];

    public function stockOpnames()
    {
        return $this->hasMany(StockOpname::class);
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }
}
