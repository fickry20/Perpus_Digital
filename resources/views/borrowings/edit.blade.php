@extends('layouts.app')

@section('title', 'Edit Transaksi Peminjaman')
@section('page-title', 'Edit Transaksi Peminjaman')

@section('page-actions')
<a href="{{ route('borrowings.index') }}" class="btn btn-outline-secondary">
    <i class="fas fa-arrow-left me-1"></i> Kembali
</a>
@endsection

@section('content')

<div class="row">
    <div class="col-md-6 mx-auto">
        <div class="card">
            <div class="card-header bg-white py-3">
                <h5 class="card-title mb-0 font-weight-bold">Formulir Edit Peminjaman</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('borrowings.update', $borrowing->borrowing_id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label font-weight-semibold">Judul Buku</label>
                        <input type="text" class="form-control" value="{{ $borrowing->book->title ?? '-' }}" disabled>
                    </div>

                    <div class="mb-3">
                        <label class="form-label font-weight-semibold">Nama Peminjam</label>
                        <input type="text" class="form-control" value="{{ $borrowing->user->name ?? '-' }}" disabled>
                    </div>

                    <div class="mb-3">
                        <label class="form-label font-weight-semibold">Tenggat Waktu Pengembalian <span class="text-danger">*</span></label>
                        <input type="date" name="due_date" class="form-control @error('due_date') is-invalid @enderror" value="{{ old('due_date', $borrowing->due_date ? $borrowing->due_date->format('Y-m-d') : '') }}" required>
                        @error('due_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('borrowings.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
