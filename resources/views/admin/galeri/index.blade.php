
@extends('admin.layout')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="h3 mb-1 text-gray-800">Kelola Galeri</h3>
        <p class="text-muted small mb-0">
            Kelola foto dan dokumentasi Qonita Food Store.
        </p>
    </div>

    <a href="{{ route('admin.galeri.create') }}"
       class="btn text-white"
       style="background-color: #800000; border-color: #800000;">
        <i class="bi bi-plus-circle me-1"></i> Tambah Galeri
    </a>
</div>

<div class="page-content">

    {{-- Pencarian --}}
    <div class="card shadow-sm mb-4 border-0">
        <div class="card-body">
            <form action="{{ route('admin.galeri.index') }}" method="GET">
                <div class="row g-2">
                    <div class="col-md-10">
                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Cari judul atau kategori galeri..."
                               value="{{ $search ?? '' }}">
                    </div>

                    <div class="col-md-2 d-grid">
                        <button type="submit"
                                class="btn text-white"
                                style="background-color: #800000;">
                            <i class="bi bi-search me-1"></i> Cari
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Daftar Galeri --}}
    <div class="card shadow mb-4 border-0">

        <div class="card-header py-3 bg-white">
            <h4 class="m-0 font-weight-bold" style="color: #800000;">
                Daftar Galeri
            </h4>
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle text-center">

                    <thead>
                        <tr class="align-middle">
                            <th width="60">No.</th>
                            <th width="130">Foto</th>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Urutan</th>
                            <th>Status</th>
                            <th width="120">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($galeris as $index => $galeri)

                            <tr>
                                <td>
                                    {{ $galeris->firstItem() + $index }}
                                </td>

                                <td>
                                    <img
                                        src="{{ \Illuminate\Support\Str::startsWith($galeri->foto, 'uploads/') ? asset($galeri->foto) : asset('storage/' . $galeri->foto) }}"
                                        alt="{{ $galeri->judul }}"
                                        width="85"
                                        height="65"
                                        class="rounded shadow-sm"
                                        style="object-fit: cover;"
                                        onerror="this.onerror=null; this.src='{{ asset('template_admin/assets/images/avatar.png') }}';"
                                    >
                                </td>

                                <td class="text-start">
                                    <div class="fw-bold">
                                        {{ $galeri->judul }}
                                    </div>

                                    <small class="text-muted">
                                        {{ \Illuminate\Support\Str::limit($galeri->deskripsi, 50) }}
                                    </small>
                                </td>

                                <td>
                                    {{ $galeri->kategori ?? '-' }}
                                </td>

                                <td>
                                    {{ $galeri->urutan }}
                                </td>

                                <td>
                                    @if($galeri->status)
                                        <span class="badge bg-success">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="badge bg-danger">
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <div class="d-flex justify-content-center align-items-center gap-2">

                                        {{-- Edit --}}
                                        <a href="{{ route('admin.galeri.edit', $galeri->id_galeri) }}"
                                           class="btn btn-sm btn-warning text-white"
                                           title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        {{-- Hapus --}}
                                        <form action="{{ route('admin.galeri.destroy', $galeri->id_galeri) }}"
                                              method="POST"
                                              class="form-hapus-galeri">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-danger"
                                                    title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>

                                        </form>

                                    </div>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center py-5">

                                    <i class="bi bi-images text-muted"
                                       style="font-size: 45px;"></i>

                                    <p class="text-muted mt-2 mb-0">
                                        Belum ada foto galeri.
                                    </p>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="mt-3">
                {{ $galeris->links() }}
            </div>

        </div>
    </div>

</div>

{{-- SweetAlert --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // Notifikasi berhasil
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: @json(session('success')),
            confirmButtonColor: '#800000',
            confirmButtonText: 'OK'
        });
    @endif

    // Notifikasi gagal
    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: @json(session('error')),
            confirmButtonColor: '#800000',
            confirmButtonText: 'OK'
        });
    @endif

    // Konfirmasi hapus galeri
    document.querySelectorAll('.form-hapus-galeri').forEach(form => {

        form.addEventListener('submit', function (e) {
            e.preventDefault();

            Swal.fire({
                title: 'Yakin ingin menghapus galeri?',
                text: 'Foto dan data galeri ini akan dihapus secara permanen.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#800000',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {

                if (result.isConfirmed) {
                    form.submit();
                }

            });

        });

    });

});
</script>

@endsection
