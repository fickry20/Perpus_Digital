@extends('layouts.app')

@section('title', 'Konfirmasi Peminjaman')
@section('page-title', 'Konfirmasi Peminjaman Buku')

@section('page-actions')
<a href="{{ route('books.index') }}" class="btn btn-outline-secondary">
    <i class="fas fa-arrow-left me-1"></i> Batal
</a>
@endsection

@section('content')

<div class="row">
    <div class="col-md-6 mx-auto">
        <div class="card">
            <div class="card-header bg-white py-3">
                <h5 class="card-title mb-0 font-weight-bold text-dark">Formulir Peminjaman</h5>
            </div>
            <div class="card-body">
                <div class="alert alert-light border mb-4">
                    <h6 class="fw-bold mb-1">{{ $book->title }}</h6>
                    <p class="mb-0 text-muted small">Penulis: {{ $book->author }} | ISBN: {{ $book->isbn }}</p>
                </div>

                <form action="{{ route('borrowings.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="book_id" value="{{ $book->id }}">

                    <div class="mb-3">
                        <label class="form-label font-weight-semibold">Tanggal Peminjaman</label>
                        <input type="text" class="form-control" value="{{ date('d M Y') }}" disabled>
                    </div>

                    <div class="mb-3">
                        <label class="form-label font-weight-semibold">Peminjam</label>
                        <input type="text" class="form-control" value="{{ Auth::user()->name }} ({{ Auth::user()->email }})" disabled>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('books.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-check me-1"></i> Konfirmasi Pinjam
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection