<?php

namespace App\Imports;

use App\Models\Item;
use App\Models\Unit;
use App\Models\Category;
use App\Models\Location;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ItemsImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
{
    // Jika name kosong, skip baris ini
    if (empty($row['name'])) {
        return null;
    }

    $unit = Unit::where('name', $row['unit'])->first();
    $category = Category::where('name', $row['kategori'])->first();
    $location = Location::where('name', $row['lokasi'])->first();

    return new Item([
        'name'          => $row['name'],
        'unit_id'       => $unit?->id,
        'stock_sistem'  => $row['stock_sistem'] ?? 0,
        'category_id'   => $category?->id,
        'location_id'   => $location?->id,
    ]);
}

}
