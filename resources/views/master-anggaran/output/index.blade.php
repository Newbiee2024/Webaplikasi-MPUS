@extends('layouts.admin')

@section('title', 'Master Output')
@section('page-title', 'Master Anggaran - Output')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Data Output</h5>
                <a href="{{ route('admin.master-anggaran.output.create') }}" class="btn btn-light">
                    <i class="fas fa-plus me-2"></i>Tambah Output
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
                            {{-- HAPUS BARIS INI: <th>KEGIATAN</th> --}}
                            <th>KODE OUTPUT</th>
                            <th>URAIAN OUTPUT</th>
                            <th width="150">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($outputs as $index => $output)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            {{-- HAPUS BLOK INI:
                            <td>
                                @if($output->kegiatan)
                                    {{ $output->kegiatan->kode_kegiatan }} - {{ $output->kegiatan->uraian_kegiatan }}
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            --}}
                            <td>{{ $output->kode_output }}</td>
                            <td>{{ $output->uraian_output }}</td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('admin.master-anggaran.output.edit', $output->id) }}" 
                                       class="btn btn-primary">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.master-anggaran.output.destroy', $output->id) }}" 
                                          method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" 
                                                onclick="return confirm('Hapus output ini?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            {{-- UBAH colspan dari 5 menjadi 4 --}}
                            <td colspan="4" class="text-center text-muted">Tidak ada data output</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection