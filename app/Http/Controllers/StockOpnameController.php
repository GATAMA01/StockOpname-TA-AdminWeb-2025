<?php

namespace App\Http\Controllers;

use App\Models\StockOpname;
use Illuminate\Http\Request;
use App\Models\Item;

class StockOpnameController extends Controller
{
    public function index()
    {
        $stockOpnames = StockOpname::with(['user', 'item'])->get()->groupBy('batch_id');
        return view('stock_opname.index', compact('stockOpnames'));
    }

    // FINALIZE MENGGUNAKAN RELASI (Jika relasi item ada dan benar)
    public function finalize($batch_id)
    {
        $items = StockOpname::with('item')->where('batch_id', $batch_id)->get();

        foreach ($items as $item) {
            if ($item->item) {
                // Update stok_sistem dari hasil stock_fisik
                $item->item->stock_sistem = $item->stock_fisik;
                $item->item->save();
            }

            // Tandai status stock opname sebagai finalized
            $item->status = 'finalized';
            $item->save();
        }

        return redirect()->back()->with('success', 'Stock berhasil di-update untuk batch ' . $batch_id);
    }

    // FINALIZE TANPA RELASI (fallback jika relasi gagal)
    public function finalizeBatch($batchId)
    {
        $opnameItems = StockOpname::where('batch_id', $batchId)->get();

        foreach ($opnameItems as $item) {
            // Update berdasarkan nama (dan kategori jika perlu)
            Item::where('name', $item->name)
                ->update([
                    'stock_sistem' => $item->stock_fisik
                ]);

            // Tandai stock opname ini sudah difinalisasi
            $item->status = 'finalized';
            $item->save();
        }

        return redirect()->back()->with('success', 'Stok berhasil disesuaikan dari hasil stock opname.');
    }
}
