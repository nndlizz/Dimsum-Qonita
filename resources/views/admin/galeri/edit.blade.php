
@extends('admin.layout')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="h3 mb-1 text-gray-800">Ubah Galeri</h3>
        <p class="text-muted small mb-0">
            Perbarui informasi foto galeri Qonita Food Store.
        </p>
    </div>

    <a href="{{ route('admin.galeri.index') }}"
       class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="page-content">
    <div class="card shadow mb-4 border-0">
        <div class="card-header py-3 bg-white">
            <h4 class="m-0 font-weight-bold" style="color: #800000;">
                Ubah Galeri
            </h4>
        </div>

        <div class="card-body p-4">
            <form action="{{ route('admin.galeri.update', $galeri->id_galeri) }}"
                  method="POST"
                  enctype="multipart/form-data"
                  id="form-galeri">

                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-8">

                        {{-- Judul --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Judul Galeri <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   name="judul"
                                   class="form-control @error('judul') is-invalid @enderror"
                                   placeholder="Masukkan judul galeri"
                                   value="{{ old('judul', $galeri->judul) }}"
                                   required>

                            @error('judul')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Kategori --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Kategori</label>

                            <select name="kategori"
                                    class="form-select @error('kategori') is-invalid @enderror">
                                <option value="">Pilih kategori</option>

                                @foreach(['Produksi', 'Produk', 'Kegiatan', 'Kolaborasi', 'Testimoni', 'Lainnya'] as $kategori)
                                    <option value="{{ $kategori }}"
                                        {{ old('kategori', $galeri->kategori) == $kategori ? 'selected' : '' }}>
                                        {{ $kategori }}
                                    </option>
                                @endforeach
                            </select>

                            @error('kategori')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Deskripsi --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Deskripsi</label>

                            <textarea name="deskripsi"
                                      class="form-control @error('deskripsi') is-invalid @enderror"
                                      rows="4"
                                      placeholder="Masukkan deskripsi galeri">{{ old('deskripsi', $galeri->deskripsi) }}</textarea>

                            @error('deskripsi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Foto --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Ganti Foto</label>

                            <input type="file"
                                   name="foto"
                                   id="foto"
                                   class="form-control @error('foto') is-invalid @enderror"
                                   accept="image/jpeg,image/png,image/webp">

                            <small class="text-muted">
                                Kosongkan jika tidak ingin mengganti foto.
                                Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                            </small>

                            @error('foto')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Urutan --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Urutan Tampilan</label>

                            <input type="number"
                                   name="urutan"
                                   class="form-control @error('urutan') is-invalid @enderror"
                                   min="0"
                                   value="{{ old('urutan', $galeri->urutan) }}">

                            @error('urutan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Status --}}
                        <div class="mb-4">
                            <div class="form-check form-switch">
                                <input class="form-check-input"
                                       type="checkbox"
                                       name="status"
                                       value="1"
                                       id="status"
                                       {{ old('status', $galeri->status) ? 'checked' : '' }}>

                                <label class="form-check-label fw-semibold"
                                       for="status">
                                    Aktifkan galeri
                                </label>
                            </div>

                            <small class="text-muted">
                                Galeri aktif dapat ditampilkan pada halaman pelanggan.
                            </small>
                        </div>

                        {{-- Tombol --}}
                        <div class="d-flex gap-2">
                            <button type="submit"
                                    class="btn text-white"
                                    style="background-color: #800000; border-color: #800000;">
                                <i class="bi bi-save me-1"></i>
                                Simpan Perubahan
                            </button>

                            <a href="{{ route('admin.galeri.index') }}"
                               class="btn btn-light border">
                                Batal
                            </a>
                        </div>

                    </div>

                    {{-- Preview Foto --}}
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Foto Sebelumnya</label>

                        <div class="card border shadow-sm">
                            <div class="card-body text-center">

                                <img id="preview-foto"
                                     src="{{ \Illuminate\Support\Str::startsWith($galeri->foto, 'uploads/') ? asset($galeri->foto) : asset('storage/' . $galeri->foto) }}"
                                     alt="{{ $galeri->judul }}"
                                     class="img-fluid rounded"
                                     style="width: 100%; height: 230px; object-fit: contain;"
                                     onerror="this.onerror=null; this.src='{{ asset('template_admin/assets/images/avatar.png') }}';">

                                <div class="mt-3">
                                    <span class="text-muted small">
                                        Foto Saat Ini
                                    </span>

                                    <p class="fw-semibold mb-0">
                                        {{ $galeri->judul }}
                                    </p>
                                </div>

                                <hr>

                                <small class="text-muted">
                                    Foto akan berubah setelah kamu memilih
                                    gambar baru.
                                </small>

                            </div>
                        </div>
                    </div>

                </div>
            </form>
        </div>
    </div>
</div>

{{-- SweetAlert2 --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

{{-- Preview dan SweetAlert --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const inputFoto = document.getElementById('foto');
    const preview = document.getElementById('preview-foto');
    const form = document.getElementById('form-galeri');

    let previewUrl = null;

    // Preview dan validasi foto
    inputFoto.addEventListener('change', function (event) {

        const file = event.target.files[0];

        if (!file) {
            return;
        }

        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
            previewUrl = null;
        }

        if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {

            Swal.fire({
                icon: 'error',
                title: 'Format Tidak Sesuai!',
                text: 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
                confirmButtonColor: '#800000'
            });

            inputFoto.value = '';
            return;
        }

        if (file.size > 2 * 1024 * 1024) {

            Swal.fire({
                icon: 'warning',
                title: 'Ukuran Foto Terlalu Besar!',
                text: 'Ukuran foto maksimal 2 MB.',
                confirmButtonColor: '#800000'
            });

            inputFoto.value = '';
            return;
        }

        previewUrl = URL.createObjectURL(file);
        preview.src = previewUrl;
    });

    // Konfirmasi sebelum menyimpan perubahan
    form.addEventListener('submit', function (event) {

        if (!form.checkValidity()) {
            return;
        }

        event.preventDefault();

        Swal.fire({
            title: 'Simpan Perubahan?',
            text: 'Apakah kamu yakin ingin memperbarui data galeri ini?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#800000',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Simpan',
            cancelButtonText: 'Batal'
        }).then((result) => {

            if (result.isConfirmed) {
                form.submit();
            }

        });
    });

    // Notifikasi jika validasi Laravel gagal
    @if ($errors->any())
        Swal.fire({
            icon: 'error',
            title: 'Gagal Memperbarui!',
            text: 'Periksa kembali data yang kamu masukkan.',
            confirmButtonColor: '#800000'
        });
    @endif

});
</script>

@endsection
