<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index()
{
    $items = Item::with(['unit', 'category', 'location'])->get()->map(function ($item) {
        return [
            'id' => $item->id,
            'nama' => $item->name, 
            'stokSistem' => $item->stock_sistem,
            'satuan' => $item->unit->name ?? '-',
            'kategori' => $item->category->name ?? '-',
            'lokasi' => $item->location->name ?? '-',
        ];
    });

    return response()->json([
        'status' => 'success',
        'data' => $items
    ]);
}


}
