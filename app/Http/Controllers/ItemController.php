<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Unit;
use App\Models\Category;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ItemsImport;

class ItemController extends Controller
{
    public function showImportForm()
    {
        return view('items.import');
    }

    public function import(Request $request)
    {
        $validated = Validator::make($request->all(), [
            'file' => 'required|mimes:xlsx,xls',
        ])->validate();

        Excel::import(new ItemsImport, $request->file('file'));

        return redirect()->route('items.index')->with('success', 'Data berhasil diimpor!');
    }

    public function index()
    {
        $items = Item::with(['unit', 'category', 'location'])->get();
        return view('items.index', compact('items'));
    }

    public function create()
    {
        $units = Unit::all();
        $categories = Category::all();
        $locations = Location::all();

        return view('items.create', compact('units', 'categories', 'locations'));
    }

    public function store(Request $request)
    {
        $validated = Validator::make($request->all(), [
            'name'         => 'required|string',
            'unit_id'      => 'required|exists:units,id',
            'category_id'  => 'nullable|exists:categories,id',
            'location_id'  => 'nullable|exists:locations,id',
            'stock_sistem' => 'required|integer',
        ])->validate();

        Item::create($validated);

        return redirect()->route('items.index')->with('success', 'Barang berhasil ditambahkan.');
    }

    public function edit(Item $item)
    {
        $units = Unit::all();
        $categories = Category::all();
        $locations = Location::all();

        return view('items.edit', compact('item', 'units', 'categories', 'locations'));
    }

    public function update(Request $request, Item $item)
    {
        $validated = Validator::make($request->all(), [
            'name'         => 'required|string',
            'unit_id'      => 'required|exists:units,id',
            'category_id'  => 'nullable|exists:categories,id',
            'location_id'  => 'nullable|exists:locations,id',
            'stock_sistem' => 'required|integer',
        ])->validate();

        $item->update($validated);

        return redirect()->route('items.index')->with('success', 'Barang berhasil diperbarui.');
    }

    public function destroy(Item $item)
    {
        $item->delete();
        return redirect()->route('items.index')->with('success', 'Barang berhasil dihapus.');
    }
}
