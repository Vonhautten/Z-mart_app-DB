@extends('page.dashboard')

@section('title', 'Z-Mart')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="page-title mb-0">
            <i class="fas fa-boxes me-2"></i>Daftar Produk
        </h2>
        <button class="btn btn-primary btn-add" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="fas fa-plus me-2"></i>Tambah Produk
        </button>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4 shadow-sm">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row justify-content-center row-cols-1 row-cols-md-3 g-4">
        @forelse($produk as $item)
        <div class="col">
            <div class="card product-card h-100">
                <div class="product-image-container">
                    @if($item->image)
                        <img src="{{ asset('images/'.$item->image) }}" class="product-image" alt="{{ $item->name }}">
                    @else
                        <div class="no-image-placeholder">
                            <i class="fas fa-image"></i>
                            <span>Tidak Ada Gambar</span>
                        </div>
                    @endif
                </div>
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">{{ $item->name }}</h5>
                    <div class="product-meta mb-2">
                        <span class="badge bg-primary bg-opacity-10 text-primary">
                            <i class="fas fa-tag me-1"></i>{{ $item->category->name ?? 'Uncategorized' }}
                        </span>
                    </div>
                    <div class="product-price mb-2">
                        <strong>Rp {{ number_format($item->price, 0, ',', '.') }}</strong>
                    </div>
                    <div class="product-stock mb-2">
                        <span class="badge bg-{{ $item->stock > 0 ? 'success' : 'danger' }}-subtle text-{{ $item->stock > 0 ? 'success' : 'danger' }}">
                            <i class="fas fa-box-open me-1"></i>
                            {{ $item->stock > 0 ? 'Stok: '.$item->stock : 'Stok Habis' }}
                        </span>
                    </div>
                    @if($item->description)
                        <p class="card-text text-muted small flex-grow-1">{{ Str::limit($item->description, 100) }}</p>
                    @endif
                    <div class="mt-auto pt-2 d-flex justify-content-between">
                        <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $item->id_products }}">
                            <i class="fas fa-edit me-1"></i>Edit
                        </button>
                        <form method="POST" action="{{ route('produk.destroy', $item->id_products) }}">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus produk ini?')">
                                <i class="fas fa-trash-alt me-1"></i>Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        {{-- Modal Edit --}}
        <div class="modal fade" id="modalEdit{{ $item->id_products }}" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <form method="POST" action="{{ route('produk.update', $item->id_products) }}" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    <div class="modal-content">
                        <div class="modal-header bg-dark text-white">
                            <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Edit Produk</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                {{-- Kiri --}}
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Nama Produk</label>
                                        <input type="text" name="name" value="{{ $item->name }}" class="form-control" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Kategori</label>
                                        <select name="id_categories" class="form-select" required>
                                            <option value="">--Pilih Kategori--</option>
                                            @foreach($kategori as $kat)
                                            <option value="{{ $kat->id_categories }}" {{ $kat->id_categories == $item->id_categories ? 'selected' : '' }}>
                                                {{ $kat->name }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Harga</label>
                                        <input type="number" name="price" value="{{ $item->price }}" class="form-control" required>
                                    </div>
                                </div>
                                {{-- Kanan --}}
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Stok</label>
                                        <input type="number" name="stock" value="{{ $item->stock }}" class="form-control" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Deskripsi</label>
                                        <textarea name="description" class="form-control" rows="3">{{ $item->description }}</textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Gambar Produk</label>
                                        <input type="file" name="image" class="form-control">
                                        @if($item->image)
                                        <small class="text-muted">Kosongkan jika tidak ingin mengubah gambar</small>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-primary" type="submit"><i class="fas fa-save me-1"></i> Simpan</button>
                            <button class="btn btn-secondary" data-bs-dismiss="modal"><i class="fas fa-times me-1"></i> Batal</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        @empty
        <div class="col">
            <div class="alert alert-info text-center shadow-sm">Belum ada produk.</div>
        </div>
        @endforelse
    </div>
</div>

{{-- Modal Tambah --}}
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form method="POST" action="{{ route('produk.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title"><i class="fas fa-plus-circle me-2"></i>Tambah Produk</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        {{-- Kiri --}}
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Nama Produk</label>
                                <input type="text" name="name" class="form-control" placeholder="Nama Produk" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Kategori</label>
                                <select name="id_categories" class="form-select" required>
                                    <option value="">--Pilih Kategori--</option>
                                    @foreach($kategori as $kat)
                                    <option value="{{ $kat->id_categories }}">{{ $kat->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Harga</label>
                                <input type="number" name="price" class="form-control" placeholder="Harga" required>
                            </div>
                        </div>
                        {{-- Kanan --}}
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Stok</label>
                                <input type="number" name="stock" class="form-control" placeholder="Stok" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Deskripsi</label>
                                <textarea name="description" class="form-control" rows="3" placeholder="Deskripsi Produk"></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Gambar Produk</label>
                                <input type="file" name="image" class="form-control">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-primary" type="submit"><i class="fas fa-save me-1"></i> Simpan</button>
                    <button class="btn btn-secondary" data-bs-dismiss="modal"><i class="fas fa-times me-1"></i> Batal</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- STYLE --}}
<style>
.page-title {
    color: #2c3e50;
    padding-bottom: 10px;
    position: relative;
    font-weight: bold;
    letter-spacing: 1px;
}
.page-title:after {
    content: '';
    position: absolute;
    left: 0;
    bottom: 0;
    width: 60px;
    height: 3px;
    background-color: #ffc107;
    border-radius: 2px;
}

.btn-add {
    background: linear-gradient(90deg, #0d6efd 60%, #00c6ff 100%);
    color: #fff;
    padding: 10px 22px;
    font-weight: 500;
    border: none;
    border-radius: 8px;
    transition: all 0.3s;
    box-shadow: 0 2px 8px rgba(13, 110, 253, 0.08);
}
.btn-add:hover {
    background: linear-gradient(90deg, #0b5ed7 60%, #0099cc 100%);
    transform: translateY(-2px) scale(1.04);
    box-shadow: 0 6px 16px rgba(13, 110, 253, 0.18);
}

.product-card {
    border-radius: 16px;
    overflow: hidden;
    border: none;
    background: #fff;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.07);
    transition: all 0.3s cubic-bezier(.25,.8,.25,1);
    position: relative;
}
.product-card:hover {
    transform: translateY(-8px) scale(1.03);
    box-shadow: 0 16px 32px rgba(0, 0, 0, 0.12);
    border: 1.5px solid #0d6efd22;
}

.product-image-container {
    aspect-ratio: 4 / 3;
    background: linear-gradient(135deg, #f8fafc 60%, #e3f2fd 100%);
    display: flex;
    justify-content: center;
    align-items: center;
    overflow: hidden;
    border-bottom: 1px solid #f1f1f1;
}

.product-image {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
    transition: transform 0.2s;
}
.product-image:hover {
    transform: scale(1.08);
}
.no-image-placeholder {
    text-align: center;
    font-size: 0.95rem;
    color: #adb5bd;
}
.no-image-placeholder i {
    font-size: 2.5rem;
    margin-bottom: 8px;
}
.card-title {
    font-weight: bold;
    font-size: 1.15rem;
    color: #22223b;
}
.product-meta .badge {
    font-size: 0.95em;
    background: #e3f2fd;
    border-radius: 6px;
}
.product-price strong {
    color: #2c3e50;
    font-size: 1.08rem;
}
.product-stock .badge {
    font-size: 0.95em;
    border-radius: 6px;
    padding: 5px 10px;
}
.alert {
    border-left: 4px solid #198754;
    background: #e9fbe7;
    color: #198754;
    font-weight: 500;
}
</style>

<script>
document.addEventListener("DOMContentLoaded", function () {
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