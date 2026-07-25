@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard Perpustakaan')

@section('content')

@if(auth()->user()->role == 'admin')
{{-- ADMIN DASHBOARD --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card bg-primary text-white h-100 border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-white-50 font-weight-bold text-uppercase" style="font-size: 0.8rem;">Total Koleksi Buku</span>
                    <i class="fas fa-book fa-2x opacity-50"></i>
                </div>
                <h2 class="display-6 font-weight-bold mb-0">{{ \App\Models\Book::count() }}</h2>
            </div>
            <div class="card-footer bg-transparent border-0 pt-0">
                <a href="{{ route('books.index') }}" class="text-white text-decoration-none small">
                    Lihat Semua Buku <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card bg-success text-white h-100 border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-white-50 font-weight-bold text-uppercase" style="font-size: 0.8rem;">Total Anggota</span>
                    <i class="fas fa-users fa-2x opacity-50"></i>
                </div>
                <h2 class="display-6 font-weight-bold mb-0">{{ \App\Models\User::where('role', 'member')->count() }}</h2>
            </div>
            <div class="card-footer bg-transparent border-0 pt-0">
                <a href="{{ route('members.index') }}" class="text-white text-decoration-none small">
                    Lihat Data Anggota <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card bg-warning text-dark h-100 border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-dark-50 font-weight-bold text-uppercase" style="font-size: 0.8rem;">Peminjaman Aktif</span>
                    <i class="fas fa-exchange-alt fa-2x opacity-50"></i>
                </div>
                <h2 class="display-6 font-weight-bold mb-0">{{ \App\Models\Borrowing::where('status', 'borrowed')->count() }}</h2>
            </div>
            <div class="card-footer bg-transparent border-0 pt-0">
                <a href="{{ route('borrowings.index') }}" class="text-dark text-decoration-none small font-weight-semibold">
                    Kelola Transaksi <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>
</div>

{{-- Recent Transactions Table --}}
<div class="card mb-4">
    <div class="card-header bg-white py-3">
        <h5 class="card-title mb-0 font-weight-bold text-dark">
            <i class="fas fa-history me-2 text-primary"></i> Transaksi Peminjaman Terbaru
        </h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Anggota</th>
                        <th>Buku</th>
                        <th>Tgl. Pinjam</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse(\App\Models\Borrowing::with(['member', 'book'])->latest('borrowing_id')->take(5)->get() as $borrowing)
                    <tr>
                        <td><span class="badge bg-light text-dark border">#{{ $borrowing->borrowing_id }}</span></td>
                        <td class="fw-semibold">{{ $borrowing->member->name ?? '-' }}</td>
                        <td>{{ $borrowing->book->title ?? '-' }}</td>
                        <td>{{ $borrowing->borrow_date->format('d M Y') }}</td>
                        <td>
                            @if($borrowing->status == 'borrowed')
                            <span class="badge bg-warning text-dark">Dipinjam</span>
                            @else
                            <span class="badge bg-success">Dikembalikan</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('borrowings.index') }}" class="btn btn-sm btn-outline-primary">Detail</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Belum ada transaksi peminjaman.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@else
{{-- MEMBER DASHBOARD --}}
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card bg-primary text-white border-0 shadow-sm">
            <div class="card-body py-4">
                <h4 class="fw-bold mb-2">Selamat Datang, {{ Auth::user()->name }}! 👋</h4>
                <p class="mb-0 text-white-50">Jelajahi ribuan koleksi buku digital dan kelola riwayat peminjaman Anda dengan mudah.</p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-muted text-uppercase mb-1" style="font-size: 0.8rem;">Buku Sedang Dipinjam</h6>
                    <h2 class="display-6 font-weight-bold text-dark mb-0">
                        {{ \App\Models\Borrowing::where('member_id', Auth::id())->where('status', 'borrowed')->count() }}
                    </h2>
                </div>
                <a href="{{ route('borrowings.history') }}" class="btn btn-outline-primary">
                    Lihat Riwayat <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>
</div>

{{-- Book Catalog Quick Grid --}}
<div class="card">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0 font-weight-bold">
            <i class="fas fa-book me-2 text-primary"></i> Rekomendasi Buku Baru
        </h5>
        <a href="{{ route('books.index') }}" class="btn btn-sm btn-primary">Lihat Semua Katalog</a>
    </div>
    <div class="card-body">
        <div class="row g-3">
            @foreach(\App\Models\Book::latest()->take(4)->get() as $book)
            <div class="col-md-3">
                <div class="card h-100 border text-center p-3">
                    <div class="mb-3">
                        <i class="fas fa-book-journal-whills fa-3x text-primary"></i>
                    </div>
                    <h6 class="fw-bold text-dark text-truncate mb-1" title="{{ $book->title }}">{{ $book->title }}</h6>
                    <p class="text-muted small mb-2">{{ $book->author }}</p>
                    <a href="{{ route('books.show', $book->id) }}" class="btn btn-sm btn-outline-primary w-100 mt-auto">Detail Buku</a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endif

@endsection