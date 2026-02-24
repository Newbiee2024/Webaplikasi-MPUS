@extends('layouts.admin')

@section('title', 'Master Akun')
@section('page-title', 'Master Anggaran - Akun')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Data Akun</h5>
                <a href="{{ route('admin.master-anggaran.akun.create') }}" class="btn btn-light">
                    <i class="fas fa-plus me-2"></i>Tambah Akun
                </a>
            </div>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th width="50">NO</th>
                            <th>KODE AKUN</th>
                            <th>URAIAN AKUN</th>
                            <th width="150">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($akuns as $index => $akun)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>{{ $akun->kode_akun }}</td>
                            <td>{{ $akun->uraian_akun }}</td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('admin.master-anggaran.akun.edit', $akun->id) }}" 
                                       class="btn btn-primary" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.master-anggaran.akun.destroy', $akun->id) }}" 
                                          method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" 
                                                onclick="return confirm('Apakah Anda yakin ingin menghapus akun ini?')"
                                                title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">
                                <em>Tidak ada data akun</em>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection