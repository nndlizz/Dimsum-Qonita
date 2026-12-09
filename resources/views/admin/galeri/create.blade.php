
@extends('admin.layout')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="h3 mb-1 text-gray-800">Tambah Galeri</h3>
        <p class="text-muted small mb-0">
            Tambahkan foto dokumentasi Qonita Food Store.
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
                Form Tambah Galeri
            </h4>
        </div>

        <div class="card-body p-4">

            <form action="{{ route('admin.galeri.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="row">

                    {{-- Form Informasi --}}
                    <div class="col-md-8">

                        {{-- Judul --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Judul Galeri <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   name="judul"
                                   class="form-control @error('judul') is-invalid @enderror"
                                   value="{{ old('judul') }}"
                                   placeholder="Contoh: Proses Produksi Dimsum"
                                   required>

                            @error('judul')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- Kategori --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Kategori
                            </label>

                            <select name="kategori"
                                    class="form-select @error('kategori') is-invalid @enderror">

                                <option value="">Pilih kategori</option>

                                @foreach(['Produksi', 'Produk', 'Kegiatan', 'Kolaborasi', 'Testimoni', 'Lainnya'] as $kategori)
                                    <option value="{{ $kategori }}"
                                        {{ old('kategori') == $kategori ? 'selected' : '' }}>
                                        {{ $kategori }}
                                    </option>
                                @endforeach

                            </select>

                            @error('kategori')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- Deskripsi --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Deskripsi
                            </label>

                            <textarea name="deskripsi"
                                      class="form-control @error('deskripsi') is-invalid @enderror"
                                      rows="4"
                                      placeholder="Tuliskan deskripsi foto...">{{ old('deskripsi') }}</textarea>

                            @error('deskripsi')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- Foto --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Foto <span class="text-danger">*</span>
                            </label>

                            <input type="file"
                                   name="foto"
                                   id="foto"
                                   class="form-control @error('foto') is-invalid @enderror"
                                   accept="image/jpeg,image/png,image/webp"
                                   required>

                            <small class="text-muted">
                                Format JPG, JPEG, PNG, atau WEBP.
                                Maksimal 2 MB.
                            </small>

                            @error('foto')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- Urutan --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Urutan Tampilan
                            </label>

                            <input type="number"
                                   name="urutan"
                                   class="form-control @error('urutan') is-invalid @enderror"
                                   min="0"
                                   value="{{ old('urutan', 0) }}">

                            <small class="text-muted">
                                Angka lebih kecil akan ditampilkan lebih awal.
                            </small>

                            @error('urutan')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- Status --}}
                        <div class="mb-4">

                            <input type="hidden" name="status" value="0">

                            <div class="form-check form-switch">
                                <input class="form-check-input"
                                       type="checkbox"
                                       name="status"
                                       value="1"
                                       id="status"
                                       {{ old('status', '1') == '1' ? 'checked' : '' }}>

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
                                Simpan Galeri
                            </button>

                            <a href="{{ route('admin.galeri.index') }}"
                               class="btn btn-light border">
                                Batal
                            </a>

                        </div>

                    </div>

                    {{-- Preview Foto --}}
                    <div class="col-md-4">

                        <label class="form-label fw-semibold">
                            Preview Foto
                        </label>

                        <div class="card border shadow-sm">

                            <div class="card-body text-center">

                                <img id="preview-foto"
                                     src=""
                                     alt="Preview Foto"
                                     class="img-fluid rounded"
                                     style="width: 100%; height: 230px; object-fit: contain; display: none;">

                                <div id="placeholder-foto"
                                     class="text-muted py-5">

                                    <i class="bi bi-image"
                                       style="font-size: 45px;"></i>

                                    <p class="mb-0 mt-2">
                                        Foto belum dipilih
                                    </p>

                                </div>

                                <div id="nama-foto"
                                     class="small text-muted mt-3"
                                     style="display: none; word-break: break-word;">
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </form>

        </div>
    </div>

</div>

{{-- Preview Foto --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const inputFoto = document.getElementById('foto');
    const preview = document.getElementById('preview-foto');
    const placeholder = document.getElementById('placeholder-foto');
    const namaFoto = document.getElementById('nama-foto');

    let previewUrl = null;

    inputFoto.addEventListener('change', function (event) {

        const file = event.target.files[0];

        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
            previewUrl = null;
        }

        if (file) {

            if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
                alert('Format foto harus JPG, JPEG, PNG, atau WEBP!');
                inputFoto.value = '';
                preview.style.display = 'none';
                placeholder.style.display = 'block';
                namaFoto.style.display = 'none';
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran foto maksimal 2 MB!');
                inputFoto.value = '';
                preview.style.display = 'none';
                placeholder.style.display = 'block';
                namaFoto.style.display = 'none';
                return;
            }

            previewUrl = URL.createObjectURL(file);

            preview.src = previewUrl;
            preview.style.display = 'block';

            placeholder.style.display = 'none';

            namaFoto.textContent = file.name;
            namaFoto.style.display = 'block';

        } else {

            preview.src = '';
            preview.style.display = 'none';

            placeholder.style.display = 'block';
            namaFoto.style.display = 'none';

        }

    });

});
</script>

@endsection
