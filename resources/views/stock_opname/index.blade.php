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
        color: black
        background-color: #333333ff;
    }

    .table td {
        font-size: 14px;
        color: #374151;
    }

    .table-striped tbody tr:nth-of-type(odd) {
        background-color: #f9fafb;
    }

    .btn-sm {
        border-radius: 6px;
        font-size: 13px;
        padding: 6px 10px;
    }

    .btn-outline-success {
        color: #16a34a;
        border-color: #16a34a;
    }

    .btn-outline-success:hover {
        background-color: #16a34a;
        color: #fff;
    }

    .badge-finalized {
        background-color: #dcfce7;
        color: #15803d;
        padding: 6px 12px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.75rem;
    }

    .alert {
        border: none;
        border-radius: 8px;
        padding: 12px 18px;
        font-size: 0.9rem;
    }

    .alert-success {
        background-color: #dcfce7;
        color: #166534;
    }

    .alert-info {
        background-color: #e0f2fe;
        color: #0369a1;
    }
</style>

<div class="container-fluid px-4">
    <div class="mt-4 mb-4">
        <h2 class="section-title">📦 Hasil Stock Opname</h2>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success shadow-sm">
            <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
        </div>
    @endif

    @if($stockOpnames->count() === 0)
        <div class="alert alert-info">Belum ada data stock opname.</div>
    @endif

    {{-- Loop Batch --}}
    @foreach($stockOpnames as $batchId => $items)
        @if($items && $items->count() && !empty($batchId))
            @php
                $status = $items->first()->status ?? 'draft';
                $isFinalized = $status === 'finalized';
            @endphp

            <div class="card-custom">
                <div class="card-header">
                    <div>🗂️ Batch: <span class="text-warning fw-bold">OP_{{ $batchId }}</span></div>
                    <div class="d-flex gap-2">
                        <a href="{{ url('/stock-opname/batch/' . $batchId) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-eye"></i> Lihat
                        </a>

                        @if(!$isFinalized)
                            <form method="POST" action="{{ route('stock-opname.finalize', ['batchId' => $batchId]) }}" onsubmit="return confirm('Update stock untuk batch ini?')">
                                @csrf
                                <button class="btn btn-sm btn-outline-success">
                                    <i class="bi bi-arrow-clockwise"></i> Update
                                </button>
                            </form>
                        @else
                            <span class="badge-finalized"><i class="bi bi-check-circle me-1"></i> Sudah di-update</span>
                        @endif

                        <form method="POST" action="{{ route('stock-opname.delete-batch', ['batchId' => $batchId]) }}" id="delete-batch-{{ $batchId }}">
                            @csrf
                            @method('DELETE')
                            <button type="button" onclick="confirmDeleteBatch({{ $batchId }})" class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-trash-fill"></i> Hapus
                            </button>
                        </form>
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
                                <th>Satuan</th>
                                <th>Kategori</th>
                                <th>Lokasi</th>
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
                                    <td>{{ $item->stock_fisik }}</td>
                                    <td>{{ $item->selisih }}</td>
                                    <td>{{ $item->unit }}</td>
                                    <td>{{ $item->kategori }}</td>
                                    <td>{{ $item->lokasi }}</td>
                                    <td>{{ $item->keterangan ?? '-' }}</td>
                                    <td>{{ optional($item->user)->name ?? '-' }}</td>
                                    <td>{{ $item->created_at->setTimezone('Asia/Jakarta')->format('d M Y H:i') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    @endforeach
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmDeleteBatch(batchId) {
        Swal.fire({
            title: 'Yakin ingin menghapus batch ini?',
            text: "Data tidak bisa dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e11d48',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-batch-' + batchId).submit();
            }
        });
    }
</script>
@endpush
