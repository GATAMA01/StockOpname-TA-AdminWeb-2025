<?php

namespace App\Http\Controllers;

use App\Models\StockOpname;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class StockOpnameAdminController extends Controller
{
    /**
     * Menampilkan daftar stock opname, dikelompokkan berdasarkan batch_id.
     */
    public function index()
    {
        $stockOpnames = StockOpname::with('user')
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('batch_id');

        return view('stock_opname.index', compact('stockOpnames'));
    }

    /**
     * Menghapus semua data stock opname berdasarkan batch_id tertentu.
     */
    public function destroyBatch($batch_id)
    {
        StockOpname::where('batch_id', $batch_id)->delete();

        return redirect()->back()->with('success', "Batch $batch_id berhasil dihapus.");
    }

    /**
     * Tampilkan detail dari satu batch.
     */
    public function show($batch_id)
    {
        $items = StockOpname::with(['item', 'user'])
            ->where('batch_id', $batch_id)
            ->orderBy('created_at')
            ->get();

        return view('stock_opname.show', compact('items', 'batch_id'));
    }

    /**
     * Simpan perubahan stock_fisik dan keterangan untuk semua item dalam batch.
     */
    public function update(Request $request, $batch_id)
    {
        $data = $request->input('items');

        foreach ($data as $id => $values) {
            $item = StockOpname::find($id);
            if ($item) {
                $item->stock_fisik = $values['stock_fisik'];
                $item->keterangan = $values['keterangan'];
                $item->selisih = $values['stock_fisik'] - $item->stock_sistem;
                $item->save();
            }
        }

        return redirect()->route('admin.stock-opname.index')
            ->with('success', 'Batch berhasil diperbarui.');
    }

    /**
     * Export data stock opname menjadi PDF berdasarkan batch_id.
     */
    public function exportPDF($batch_id)
    {
        $opnames = StockOpname::where('batch_id', $batch_id)
            ->with('user')
            ->orderBy('created_at')
            ->get();

        if ($opnames->isEmpty()) {
            return redirect()->back()->with('error', 'Data stock opname tidak ditemukan untuk batch ini.');
        }

        $pdf = Pdf::loadView('pdf.stock-opname', [
            'opnames' => $opnames,
            'batchId' => $batch_id,
            
        ])->setPaper('a4', 'landscape');

        return $pdf->download("stock-opname-{$batch_id}.pdf");
    }

    /**
     * Menampilkan halaman export yang berisi daftar batch yang bisa didownload sebagai PDF.
     */
    public function exportPage()
    {
        $stockOpnames = StockOpname::with('user')
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('batch_id');

        return view('stock_opname.export', compact('stockOpnames'));
    }

    
}
