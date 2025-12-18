@extends('page.dashboard')

@section('title', 'Z-Mart')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="page-title mb-0">
                <i class="fas fa-list-alt me-2"></i>Daftar Kategori
            </h2>
            
            <button class="btn btn-primary btn-add" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="fas fa-plus me-2"></i>Tambah Kategori
            </button>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th width="10%">No</th>
                        <th>Nama Kategori</th>
                        <th width="25%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->name }}</td>
                        <td>
                            <div class="d-flex gap-2">
                                <button class="btn btn-warning btn-action" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $item->id_categories }}">
                                    <i class="fas fa-edit me-1"></i> Edit
                                </button>

                                <form action="{{ route('kategori.destroy', $item->id_categories) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-action" onclick="return confirm('Yakin menghapus kategori ini?')">
                                        <i class="fas fa-trash-alt me-1"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>

                    <!-- Modal Edit -->
                    <div class="modal fade" id="modalEdit{{ $item->id_categories }}" tabindex="-1">
                        <div class="modal-dialog">
                            <form method="POST" action="{{ route('kategori.update', $item->id_categories) }}">
                                @csrf
                                @method('PUT')
                                <div class="modal-content">
                                    <div class="modal-header bg-dark text-white">
                                        <h5 class="modal-title">
                                            <i class="fas fa-edit me-2"></i>Edit Kategori
                                        </h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label">Nama Kategori</label>
                                            <input type="text" name="name" value="{{ $item->name }}" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button class="btn btn-primary" type="submit">
                                            <i class="fas fa-save me-1"></i> Simpan
                                        </button>
                                        <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">
                                            <i class="fas fa-times me-1"></i> Batal
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('kategori.store') }}">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-plus-circle me-2"></i>Tambah Kategori
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Kategori</label>
                        <input type="text" name="name" class="form-control" placeholder="Masukkan nama kategori" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-primary" type="submit">
                        <i class="fas fa-save me-1"></i> Simpan
                    </button>
                    <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i> Batal
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<style>
    .page-title {
        color: #2c3e50;
        position: relative;
        padding-bottom: 10px;
    }
    
    .page-title:after {
        content: '';
        position: absolute;
        left: 0;
        bottom: 0;
        width: 60px;
        height: 3px;
        background-color: #ffc107;
    }
    
    .btn-add {
        background-color: #0d6efd;
        border: none;
        padding: 10px 20px;
        font-weight: 500;
        transition: all 0.3s;
    }
    
    .btn-add:hover {
        background-color: #0b5ed7;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(13, 110, 253, 0.2);
    }
    
    .btn-action {
        padding: 8px 12px;
        font-size: 0.875rem;
        border-radius: 5px;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
    }
    
    .btn-action:hover {
        transform: translateY(-1px);
    }
    
    .table th {
        padding: 15px;
        font-weight: 600;
    }
    
    .table td {
        padding: 12px 15px;
    }
    
    .alert {
        border-left: 4px solid;
    }
</style>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Auto-dismiss alert
        const alertBox = document.querySelector(".alert");
        if (alertBox) {
            setTimeout(() => {
                alertBox.classList.add("fade");
                setTimeout(() => alertBox.remove(), 500);
            }, 3000);
        }
    });
</script>
@endsection