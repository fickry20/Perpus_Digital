@extends('layouts.app')

@section('title', 'Manajemen Peminjaman')
@section('page-title', 'Daftar Transaksi Peminjaman')

@section('content')

<div class="card">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0 font-weight-bold">
            <i class="fas fa-exchange-alt me-2 text-primary"></i> Data Transaksi
        </h5>
        
        <form action="{{ route('borrowings.index') }}" method="GET" class="d-flex gap-2">
            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">-- Semua Status --</option>
                <option value="borrowed" {{ request('status') == 'borrowed' ? 'selected' : '' }}>Dipinjam</option>
                <option value="returned" {{ request('status') == 'returned' ? 'selected' : '' }}>Dikembalikan</option>
            </select>
        </form>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>ID Transaksi</th>
                        <th>Anggota</th>
                        <th>Buku</th>
                        <th>Tgl. Pinjam</th>
                        <th>Tgl. Kembali</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($borrowings as $borrowing)
                    <tr>
                        <td><span class="badge bg-light text-dark border">#TR-{{ $borrowing->borrowing_id }}</span></td>
                        <td class="fw-semibold">{{ $borrowing->user->name ?? '-' }}</td>
                        <td>{{ $borrowing->book->title ?? '-' }}</td>
                        <td>{{ $borrowing->borrow_date->format('d M Y') }}</td>
                        <td>
                            @if($borrowing->return_date)
                            {{ $borrowing->return_date->format('d M Y') }}
                            @else
                            <span class="text-muted small">Belum kembali</span>
                            @endif
                        </td>
                        <td>
                            @if($borrowing->status == 'borrowed')
                            <span class="badge bg-warning text-dark">Dipinjam</span>
                            @else
                            <span class="badge bg-success">Dikembalikan</span>
                            @endif
                        </td>
                        <td class="text-end">
                            @if($borrowing->status == 'borrowed' && auth()->user()->role == 'admin')
                            <form action="{{ route('borrowings.return', $borrowing->borrowing_id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Proses pengembalian buku ini?')">
                                    <i class="fas fa-check me-1"></i> Kembalikan
                                </button>
                            </form>
                            @else
                            <span class="text-muted small">-</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">Belum ada data transaksi.</td>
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