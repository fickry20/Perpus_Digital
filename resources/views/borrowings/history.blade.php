@extends('layouts.app')

@section('title', 'Riwayat Peminjaman Saya')
@section('page-title', 'Riwayat Peminjaman Saya')

@section('content')

<div class="card">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0 font-weight-bold">
            <i class="fas fa-history me-2 text-primary"></i> Daftar Riwayat Buku Dipinjam
        </h5>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>ID Transaksi</th>
                        <th>Judul Buku</th>
                        <th>Tgl. Pinjam</th>
                        <th>Tgl. Kembali</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($borrowings as $borrowing)
                    <tr>
                        <td><span class="badge bg-light text-dark border">#TR-{{ $borrowing->borrowing_id }}</span></td>
                        <td class="fw-semibold">{{ $borrowing->book->title ?? '-' }}</td>
                        <td>{{ $borrowing->borrow_date->format('d M Y') }}</td>
                        <td>
                            @if($borrowing->return_date)
                            {{ $borrowing->return_date->format('d M Y') }}
                            @else
                            <span class="text-muted small">Belum dikembalikan</span>
                            @endif
                        </td>
                        <td>
                            @if($borrowing->status == 'borrowed')
                            <span class="badge bg-warning text-dark">Dipinjam</span>
                            @else
                            <span class="badge bg-success">Dikembalikan</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">Anda belum memiliki riwayat peminjaman.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($borrowings->hasPages())
    <div class="card-footer bg-white d-flex justify-content-center py-3">
        {{ $borrowings->appends(request()->query())->links() }}
    </div>
    @endif
</div>

@endsection