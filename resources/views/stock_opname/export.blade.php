@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-dark">
            <i class="bi bi-box-arrow-down"></i> Export Data Stock Opname
        </h2>
    </div>

    @if ($stockOpnames->isEmpty())
        <div class="alert alert-warning text-center py-4 rounded shadow-sm">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            Tidak ada data stock opname yang tersedia.
        </div>
    @else
        <div class="table-responsive shadow-sm rounded">
            <table class="table table-light table-hover table-bordered align-middle mb-0">
                <thead class="table-dark text-center">
                    <tr>
                        <th style="width: 20%">Batch ID</th>
                        <th style="width: 20%">Jumlah Item</th>
                        <th style="width: 40%">Dibuat Oleh</th>
                        <th style="width: 20%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($stockOpnames as $batchId => $items)
                        @if ($batchId)
                            <tr>
                                <td class="text-center text-uppercase">OP_{{ $batchId }}</td>
                                <td class="text-center">{{ $items->count() }}</td>
                                <td>{{ $items->first()->user->name ?? '-' }}</td>
                                <td class="text-center">
                                    <a href="{{ route('stock-opname.export', ['batchId' => $batchId]) }}"
                                       class="btn btn-outline-danger btn-sm px-3 shadow-sm"
                                       target="_blank">
                                        <i class="bi bi-file-earmark-pdf me-1"></i> PDF
                                    </a>
                                </td>
                            </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
