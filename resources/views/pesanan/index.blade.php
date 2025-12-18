@php use Illuminate\Support\Str; @endphp

@extends('page.dashboard')

@section('title', 'Z-Mart')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="page-title mb-0">
            <i class="fas fa-shopping-cart me-2"></i>Manajemen Pesanan
        </h2>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th width="20%">Pelanggan</th>
                            <th width="15%">Total</th>
                            <th width="20%">Status</th>
                            <th width="15%">Tanggal</th>
                            <th width="20%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $o)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm me-3">
                                        <div class="avatar-title bg-light rounded-circle">
                                            <i class="fas fa-user text-dark"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <h6 class="mb-0">{{ $o->user->name ?? 'Guest' }}</h6>
                                        <small class="text-muted">{{ $o->user->email ?? '' }}</small>
                                    </div>
                                </div>
                            </td>
                            <td class="fw-bold text-primary">Rp {{ number_format($o->total_price, 0, ',', '.') }}</td>
                            <td>
                                <form method="POST" action="{{ route('pesanan.updateStatus', $o->id_orders) }}">
                                    @csrf @method('PUT')
                                    <select name="status" class="form-select status-select" onchange="this.form.submit()">
                                        @foreach(['menunggu pembayaran', 'diproses', 'dikirim', 'selesai', 'dibatalkan'] as $status)
                                            <option value="{{ $status }}" {{ $o->status == $status ? 'selected' : '' }} data-status="{{ $status }}">
                                                {{ ucfirst($status) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                            <td>
                                <div class="text-muted small">
                                    @if($o->created_at)
                                        <div>{{ $o->created_at->format('d M Y') }}</div>
                                        <div>{{ $o->created_at->format('H:i') }}</div>
                                    @else
                                        <div><em>Tanggal tidak tersedia</em></div>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#modalDetail{{ $o->id_orders }}">
                                        <i class="fas fa-eye me-1"></i> Detail
                                    </button>
                                    
                                    <form method="POST" action="{{ route('pesanan.destroy', $o->id_orders) }}">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-danger" onclick="return confirm('Hapus pesanan ini?')">
                                            <i class="fas fa-trash-alt me-1"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>   
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="d-flex justify-content-end mt-3">
                    {{ $orders->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Detail Modals -->
@foreach($orders as $o)
<div class="modal fade" id="modalDetail{{ $o->id_orders }}" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title">
                    <i class="fas fa-file-invoice me-2"></i>Detail Pesanan #{{ $o->id_orders }}
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6 class="fw-bold">Informasi Pelanggan</h6>
                        <p><i class="fas fa-user me-2"></i>{{ $o->user->name ?? 'Guest' }}</p>
                        <p><i class="fas fa-envelope me-2"></i>{{ $o->user->email ?? '-' }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="fw-bold">Pengiriman</h6>
                        <p><i class="fas fa-map-marker-alt me-2"></i>{{ $o->alamat_pengiriman }}</p>
                        <p>
                            <i class="fas fa-tag me-2"></i>
                            <span class="badge bg-{{ $o->status == 'selesai' ? 'success' : ($o->status == 'dibatalkan' ? 'danger' : 'warning') }}">
                                {{ ucfirst($o->status) }}
                            </span>
                        </p>
                    </div>
                </div>

                <h6 class="fw-bold mb-3">Daftar Produk</h6>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="bg-light">
                            <tr>
                                <th>Produk</th>
                                <th width="15%">Jumlah</th>
                                <th width="20%">Harga</th>
                                <th width="20%">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($o->items as $item)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if($item->product->image ?? false)
                                            <img src="{{ asset('images/'.$item->product->image) }}" width="40" height="40" class="rounded me-3">
                                        @endif
                                        <div>
                                            {{ $item->product->name ?? 'Produk dihapus' }}
                                            @if($item->product->description ?? false)
                                                <div class="text-muted small">{{ Str::limit($item->product->description, 50) }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $item->quantity }}</td>
                                <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="text-end">
                    <div class="h5 fw-bold">Total: Rp {{ number_format($o->total_price, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endforeach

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
    
    .status-select {
        padding: 0.25rem 1.75rem 0.25rem 0.75rem;
        font-size: 0.875rem;
        border-radius: 0.25rem;
        border: 1px solid #ced4da;
        transition: all 0.2s;
    }
    
    .status-select:focus {
        border-color: #86b7fe;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
    }
    
    .avatar-sm {
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .avatar-title {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .table th {
        padding: 12px 15px;
    }
    
    .table td {
        padding: 12px 15px;
        vertical-align: middle;
    }
    
    .badge.bg-warning {
        color: #000;
    }

        .status-select option[data-status="menunggu pembayaran"] {
        color: #6c757d;
    }
    
    .status-select option[data-status="diproses"] {
        color: #fd7e14;
    }
    
    .status-select option[data-status="dikirim"] {
        color: #0d6efd;
    }
    
    .status-select option[data-status="selesai"] {
        color: #198754;
    }
    
    .status-select option[data-status="dibatalkan"] {
        color: #dc3545;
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