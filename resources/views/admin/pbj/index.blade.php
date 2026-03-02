@extends('layouts.admin')

@section('title', 'DIPA dan PBJ')
@section('page-title', 'DIPA dan PBJ')

@section('content')
<div class="container-fluid">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Daftar DIPA dan PBJ</h5>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahPbjModal">
                    <i class="fas fa-plus me-2"></i>Tambah DIPA
                </button>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>NAMA</th>
                            <th>NIP</th>
                            <th>NOMOR DIPA</th>
                            <th>TANGGAL DIPA</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pbjs as $index => $pbj)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $pbj->name }}</td>
                                <td>{{ $pbj->nip }}</td>
                                <td>{{ $pbj->nomor_dipa ?? '-' }}</td>
                                <td>
                                    @if($pbj->tanggal_dipa)
                                        {{ \Carbon\Carbon::parse($pbj->tanggal_dipa)->format('d/m/Y') }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <button type="button" class="btn btn-info" data-bs-toggle="modal" 
                                                data-bs-target="#editPbjModal{{ $pbj->id }}">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button type="button" class="btn btn-danger" 
                                                onclick="confirmDelete({{ $pbj->id }})">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                    
                                    <!-- Modal Edit -->
                                    <div class="modal fade" id="editPbjModal{{ $pbj->id }}" tabindex="-1">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <form action="{{ route('admin.pbj.update', $pbj->id) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Edit PBJ</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="row">
                                                            <div class="col-md-6 mb-3">
                                                                <label>Nama <span class="text-danger">*</span></label>
                                                                <input type="text" name="name" class="form-control" 
                                                                       value="{{ $pbj->name }}" required>
                                                            </div>
                                                            <div class="col-md-6 mb-3">
                                                                <label>NIP <span class="text-danger">*</span></label>
                                                                <input type="text" name="nip" class="form-control" 
                                                                       value="{{ $pbj->nip }}" required>
                                                            </div>
                                                            <div class="col-md-6 mb-3">
                                                                <label>Nomor DIPA</label>
                                                                <input type="text" name="nomor_dipa" class="form-control" 
                                                                       value="{{ $pbj->nomor_dipa }}">
                                                            </div>
                                                            <div class="col-md-6 mb-3">
                                                                <label>Tanggal DIPA</label>
                                                                <input type="date" name="tanggal_dipa" class="form-control" 
                                                                       value="{{ $pbj->tanggal_dipa ? $pbj->tanggal_dipa->format('Y-m-d') : '' }}">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-primary">Simpan</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">Tidak ada data rekanan</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="tambahPbjModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('admin.pbj.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Rekanan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Nama <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>NIP <span class="text-danger">*</span></label>
                            <input type="text" name="nip" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Nomor DIPA</label>
                            <input type="text" name="nomor_dipa" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Tanggal DIPA</label>
                            <input type="date" name="tanggal_dipa" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Hapus -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus PBJ ini?</p>
                <p class="text-danger mb-0"><small>Data yang sudah dihapus tidak dapat dikembalikan.</small></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form id="deleteForm" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function confirmDelete(id) {
        var form = document.getElementById('deleteForm');
        form.action = '/admin/pbj/' + id;
        var deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        deleteModal.show();
    }
</script>
@endpush