@extends('page.dashboard')

@section('content')
<div class="container">
    <h2 class="my-4">Daftar Permintaan Top Up</h2>

    {{-- Tempat untuk menampilkan alert --}}
    <div id="alert-area"></div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>User</th>
                    <th>Jumlah</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($topups as $topup)
                    <tr id="topup-row-{{ $topup->id }}">
                        <td>{{ $topup->user->name ?? 'Tidak diketahui' }}</td>
                        <td>Rp {{ number_format($topup->amount, 0, ',', '.') }}</td>
                        <td id="status-{{ $topup->id }}">
                            <span class="badge 
                                @if($topup->status == 'approved') bg-success
                                @elseif($topup->status == 'rejected') bg-danger
                                @else bg-warning
                                @endif">
                                {{ ucfirst($topup->status) }}
                            </span>
                        </td>
                        <td>
                            {{ $topup->created_at ? $topup->created_at->format('d-m-Y H:i') : '-' }}
                        </td>
                        <td>
                            @if($topup->status === 'pending')
                                <button class="btn btn-success btn-sm" onclick="handleTopup({{ $topup->id }}, 'approve')">Setujui</button>
                                <button class="btn btn-warning btn-sm" onclick="handleTopup({{ $topup->id }}, 'reject')">Tolak</button>
                            @else
                                <em>Tidak ada aksi</em>
                            @endif
                            <button class="btn btn-danger btn-sm" onclick="handleTopupDelete({{ $topup->id }})">Hapus</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">Belum ada permintaan top up.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>


{{-- SweetAlert2 --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // Fungsi approve / reject
    async function handleTopup(id, action) {
        const confirmResult = await Swal.fire({
            title: 'Konfirmasi',
            text: `Apakah Anda yakin ingin ${action === 'approve' ? 'menyetujui' : 'menolak'} top up ini?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya',
            cancelButtonText: 'Batal'
        });

        if (confirmResult.isConfirmed) {
            try {
                const response = await fetch(`/topup/${action}/${id}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                });

                const result = await response.json();

                if (response.ok) {
                    Swal.fire({
                        title: 'Berhasil!',
                        text: result.message,
                        icon: 'success',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire('Gagal', result.message || 'Terjadi kesalahan saat memproses top up.', 'error');
                }

            } catch (error) {
                console.error("Server Error:", error);
                Swal.fire('Error', 'Terjadi kesalahan pada server.', 'error');
            }
        }
    }

    // Fungsi hapus
    async function handleTopupDelete(id) {
        const confirmResult = await Swal.fire({
            title: 'Hapus Data?',
            text: 'Data top up akan dihapus secara permanen.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        });

        if (confirmResult.isConfirmed) {
            try {
                const response = await fetch(`/topup/delete/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                });

                const result = await response.json();

                if (response.ok) {
                    Swal.fire({
                        title: 'Dihapus!',
                        text: result.message,
                        icon: 'success',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire('Gagal', result.message || 'Tidak bisa menghapus data.', 'error');
                }

            } catch (error) {
                console.error("Server Error:", error);
                Swal.fire('Error', 'Terjadi kesalahan pada server.', 'error');
            }
        }
    }
</script>
@endsection
