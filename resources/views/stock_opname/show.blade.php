@extends('layouts.app')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

<style>
    body {
        font-family: 'Inter', sans-serif;
        background-color: #f9fafb;
    }

    .section-title {
        font-size: 22px;
        font-weight: 700;
        color: #111827;
    }

    .card-custom {
        background-color: #ffffff;
        border-radius: 16px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.03);
        overflow: hidden;
        margin-bottom: 2rem;
    }

    .card-header {
        background: #1f2937;
        color: #ffffff;
        padding: 16px 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-weight: 600;
        border-radius: 16px 16px 0 0;
    }

    .table th {
        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
        color: black;
        background-color: #e5e7eb;
    }

    .table td {
        font-size: 14px;
        color: #374151;
    }

    .table-striped tbody tr:nth-of-type(odd) {
        background-color: #f9fafb;
    }

    .form-control-sm {
        border-radius: 6px;
        font-size: 14px;
    }

    .btn-sm {
        border-radius: 6px;
        font-size: 13px;
        padding: 6px 12px;
    }

    .btn-primary {
        background-color: #4f46e5;
        border-color: #4f46e5;
        font-weight: 600;
    }

    .btn-primary:hover {
        background-color: #4338ca;
        border-color: #4338ca;
    }

    .btn-secondary {
        background-color: #6b7280;
        border-color: #6b7280;
        font-weight: 500;
    }

    .btn-secondary:hover {
        background-color: #4b5563;
        border-color: #4b5563;
    }

    .alert-success {
        background-color: #dcfce7;
        color: #166534;
        border-radius: 8px;
        padding: 12px 18px;
        font-size: 0.9rem;
    }

    .text-danger-bold {
        font-weight: 700;
        color: #dc2626;
    }

    .input-focus:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 0.2rem rgba(99, 102, 241, 0.25);
    }
</style>

<div class="container-fluid px-4">
    <div class="mt-4 mb-4">
        <h2 class="section-title">📄 Detail Batch: <strong class="text-warning">OP_{{ $batch_id }}</strong></h2>
    </div>

    @if(session('success'))
        <div class="alert alert-success shadow-sm">
            <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('stock-opname.update', $batch_id) }}">
        @csrf

        <div class="card-custom">
            <div class="card-header">
                <span>✏️ Edit Stock Opname</span>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-sm btn-primary">
                        💾 Simpan Perubahan
                    </button>
                    <a href="{{ url()->previous() }}" class="btn btn-sm btn-secondary">
                        🔙 Kembali
                    </a>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-striped table-bordered align-middle mb-0">
                    <thead>
                        <tr class="text-center">
                            <th>No</th>
                            <th>Nama Barang</th>
                            <th>Stock Sistem</th>
                            <th>Stock Fisik</th>
                            <th>Selisih</th>
                            <th>Keterangan</th>
                            <th>Petugas</th>
                            <th>Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($items as $item)
                        <tr class="text-center">
                            <td>{{ $loop->iteration }}</td>
                            <td class="text-start">{{ $item->item->name ?? '-' }}</td>
                            <td>{{ $item->stock_sistem }}</td>
                            <td style="width: 110px;">
                                <input type="number"
                                       name="items[{{ $item->id }}][stock_fisik]"
                                       value="{{ $item->stock_fisik }}"
                                       class="form-control form-control-sm text-end input-focus">
                            </td>
                            <td class="{{ ($item->stock_fisik - $item->stock_sistem) != 0 ? 'text-danger-bold' : '' }}">
                                {{ $item->stock_fisik - $item->stock_sistem }}
                            </td>
                            <td style="width: 200px;">
                                <input type="text"
                                       name="items[{{ $item->id }}][keterangan]"
                                       value="{{ $item->keterangan }}"
                                       class="form-control form-control-sm input-focus">
                            </td>
                            <td>{{ $item->user->name ?? '-' }}</td>
                            <td>{{ $item->created_at->setTimezone('Asia/Jakarta')->format('d M Y H:i') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </form>
</div>
@endsection
