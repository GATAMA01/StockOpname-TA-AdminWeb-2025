<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\User;
use App\Models\OpnameSession;
use App\Models\StockOpname;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBarang = Item::count();
        $totalUser = User::count();
        $totalOpname = OpnameSession::distinct('session_code')->count();

        // ✅ Gunakan batch_id untuk total batch
        $totalBatch = StockOpname::distinct('batch_id')->count('batch_id');

        // ✅ Grafik jumlah opname per bulan
        $opnameChart = DB::table('stock_opnames')
            ->selectRaw("strftime('%Y-%m', created_at) as bulan, COUNT(*) as jumlah")
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        // ✅ Grafik jumlah batch unik per bulan
        $batchChart = DB::table('stock_opnames')
            ->selectRaw("strftime('%Y-%m', created_at) as bulan, COUNT(DISTINCT batch_id) as jumlah")
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        // ✅ Gabungkan semua bulan dari kedua chart
        $allMonths = $opnameChart->pluck('bulan')
            ->merge($batchChart->pluck('bulan'))
            ->unique()
            ->sort();

        // ✅ Buat label dalam format "Aug 2025"
        $labels = $allMonths->map(fn($bulan) => date("M Y", strtotime($bulan . '-01')));

        // ✅ Siapkan data opname
        $opnameMap = $opnameChart->pluck('jumlah', 'bulan');
        $data = $allMonths->map(fn($bulan) => $opnameMap->get($bulan, 0));

        // ✅ Siapkan data batch
        $batchMap = $batchChart->pluck('jumlah', 'bulan');
        $batchData = $allMonths->map(fn($bulan) => $batchMap->get($bulan, 0));

        // ✅ Grafik kategori barang (perbaikan dengan join ke tabel categories)
        $kategoriChart = DB::table('items')
            ->join('categories', 'items.category_id', '=', 'categories.id')
            ->select('categories.name as kategori', DB::raw('count(*) as jumlah'))
            ->groupBy('categories.name')
            ->orderBy('categories.name')
            ->get();

        $kategoriLabels = $kategoriChart->pluck('kategori');
        $kategoriData = $kategoriChart->pluck('jumlah');

        return view('dashboard', compact(
            'totalBarang',
            'totalUser',
            'totalOpname',
            'totalBatch',
            'labels',
            'data',        // Jumlah opname
            'batchData',   // Jumlah batch
            'kategoriLabels',
            'kategoriData'
        ));
    }
}
