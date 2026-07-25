@extends('layouts.app')

@section('title', 'Data Anggota')
@section('page-title', 'Daftar Anggota Perpustakaan')

@section('content')

<div class="card">
    <div class="card-header bg-white py-3">
        <h5 class="card-title mb-0 font-weight-bold">
            <i class="fas fa-users me-2 text-primary"></i> Data Anggota Terdaftar
        </h5>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>Nama Anggota</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Tgl. Bergabung</th>
                        <th>Buku Dipinjam</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($members as $key => $member)
                    <tr>
                        <td>{{ $members->firstItem() + $key }}</td>
                        <td class="fw-bold text-dark">{{ $member->name }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $member->username ?? '-' }}</span></td>
                        <td>{{ $member->email }}</td>
                        <td>
                            <span class="badge bg-secondary text-capitalize">{{ $member->role }}</span>
                        </td>
                        <td>{{ $member->created_at ? $member->created_at->format('d M Y') : '-' }}</td>
                        <td>
                            <span class="badge bg-info text-dark">
                                {{ \App\Models\Borrowing::where('member_id', $member->id)->where('status', 'borrowed')->count() }} Aktif
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">Belum ada data anggota.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($members->hasPages())
    <div class="card-footer bg-white d-flex justify-content-center py-3">
        {{ $members->appends(request()->query())->links() }}
    </div>
    @endif
</div>

@endsection
