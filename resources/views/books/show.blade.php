@extends('layouts.app')

@section('title', 'Detail Buku - ' . $book->title)
@section('page-title', 'Detail Buku')

@section('page-actions')
<a href="{{ route('books.index') }}" class="btn btn-outline-secondary">
    <i class="fas fa-arrow-left me-1"></i> Kembali ke Katalog
</a>
@endsection

@section('content')

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header bg-white py-3">
                <h5 class="card-title mb-0 font-weight-bold">
                    <i class="fas fa-book-open me-2 text-primary"></i> Informasi Buku
                </h5>
            </div>
            <div class="card-body">
                <h3 class="fw-bold text-dark mb-3">{{ $book->title }}</h3>
                
                <table class="table table-bordered mb-4">
                    <tr>
                        <th style="width: 30%;" class="bg-light">Penulis</th>
                        <td>{{ $book->author }}</td>
                    </tr>
                    <tr>
                        <th class="bg-light">Kategori</th>
                        <td><span class="badge bg-info text-dark">{{ $book->category->name ?? 'Umum' }}</span></td>
                    </tr>
                    <tr>
                        <th class="bg-light">Tahun Terbit</th>
                        <td>{{ $book->year_published }}</td>
                    </tr>
                    <tr>
                        <th class="bg-light">ISBN</th>
                        <td>{{ $book->isbn }}</td>
                    </tr>
                    <tr>
                        <th class="bg-light">Stok Tersedia</th>
                        <td>
                            @if($book->quantity_available > 0)
                            <span class="badge bg-success">{{ $book->quantity_available }} Unit</span>
                            @else
                            <span class="badge bg-danger">Stok Habis</span>
                            @endif
                        </td>
                    </tr>
                </table>

                <div class="d-flex gap-2">
                    @if(auth()->user()->role == 'admin')
                    <a href="{{ route('books.edit', $book->id) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-1"></i> Edit Buku
                    </a>
                    <form action="{{ route('books.destroy', $book->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin menghapus buku ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash me-1"></i> Hapus
                        </button>
                    </form>
                    @else
                        @if($book->quantity_available > 0)
                        <a href="{{ route('borrowings.create', $book->id) }}" class="btn btn-success">
                            <i class="fas fa-bookmark me-1"></i> Pinjam Buku Ini
                        </a>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@endsection