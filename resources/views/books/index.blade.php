@extends('layouts.app')

@section('title', 'Katalog Buku')
@section('page-title', 'Katalog Buku')

@section('page-actions')
@if(auth()->user()->role == 'admin')
<a href="{{ route('books.create') }}" class="btn btn-primary">
    <i class="fas fa-plus me-1"></i> Tambah Buku Baru
</a>
@endif
@endsection

@section('content')

{{-- Search & Filter Section --}}
<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('books.index') }}" method="GET" class="row g-3">
            <div class="col-md-7">
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Cari judul buku, penulis, atau ISBN..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3">
                <select name="category_id" class="form-select" onchange="this.form.submit()">
                    <option value="">-- Semua Kategori --</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Cari</button>
            </div>
        </form>
    </div>
</div>

{{-- Books Table / List --}}
<div class="card">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0 font-weight-bold">
            <i class="fas fa-list me-2 text-primary"></i> Daftar Koleksi Buku
        </h5>
        <span class="badge bg-light text-dark border">Total: {{ $books->total() }} Buku</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>Judul Buku</th>
                        <th>Penulis</th>
                        <th>Kategori</th>
                        <th>Stok Available</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($books as $key => $book)
                    <tr>
                        <td>{{ $books->firstItem() + $key }}</td>
                        <td>
                            <div class="fw-bold text-dark">{{ $book->title }}</div>
                            <small class="text-muted">ISBN: {{ $book->isbn }} | {{ $book->year_published }}</small>
                        </td>
                        <td>{{ $book->author }}</td>
                        <td>
                            <span class="badge bg-info text-dark">{{ $book->category->name ?? 'Umum' }}</span>
                        </td>
                        <td>
                            @if($book->quantity_available > 0)
                            <span class="badge bg-success">{{ $book->quantity_available }} Tersedia</span>
                            @else
                            <span class="badge bg-danger">Habis</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('books.show', $book->id) }}" class="btn btn-sm btn-outline-primary me-1" title="Detail">
                                <i class="fas fa-eye"></i> Detail
                            </a>

                            @if(auth()->user()->role == 'admin')
                            <a href="{{ route('books.edit', $book->id) }}" class="btn btn-sm btn-outline-warning me-1" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('books.destroy', $book->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                            @else
                                @if($book->quantity_available > 0)
                                <a href="{{ route('borrowings.create', $book->id) }}" class="btn btn-sm btn-success">
                                    <i class="fas fa-bookmark me-1"></i> Pinjam
                                </a>
                                @endif
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Buku tidak ditemukan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($books->hasPages())
    <div class="card-footer bg-white d-flex justify-content-center py-3">
        {{ $books->appends(request()->query())->links() }}
    </div>
    @endif
</div>

@endsection