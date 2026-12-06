@extends ('admin.layout')

@section('content')


@extends('admin.layout')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Tambah Galeri</h4>
            <p class="text-muted mb-0">Tambahkan foto dokumentasi Qonita Food Store.</p>
        </div>

        <a href="{{ route('admin.galeri.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('admin.galeri.store') }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf

                <div class="row">
                    <div class="col-md-8">

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Judul Galeri <span class="text-danger">*</span></label>
                            <input type="text"
                                   name="judul"
                                   class="form-control @error('judul') is-invalid @enderror"
                                   value="{{ old('judul') }}"
                                   placeholder="Contoh: Proses Produksi Dimsum"
                                   required>
                            @error('judul')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Kategori</label>
                            <select name="kategori" class="form-select @error('kategori') is-invalid @enderror">
                                <option value="">Pilih kategori</option>
                                @foreach(['Produksi', 'Produk', 'Kegiatan', 'Kolaborasi', 'Testimoni', 'Lainnya'] as $kategori)
                                    <option value="{{ $kategori }}" {{ old('kategori') == $kategori ? 'selected' : '' }}>
                                        {{ $kategori }}
                                    </option>
                                @endforeach
                            </select>
                            @error('kategori')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Deskripsi</label>
                            <textarea name="deskripsi"
                                      class="form-control @error('deskripsi') is-invalid @enderror"
                                      rows="4"
                                      placeholder="Tuliskan deskripsi foto...">{{ old('deskripsi') }}</textarea>
                            @error('deskripsi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Foto <span class="text-danger">*</span></label>
                            <input type="file"
                                   name="foto"
                                   id="foto"
                                   class="form-control @error('foto') is-invalid @enderror"
                                   accept="image/jpeg,image/png,image/webp"
                                   required>
                            <small class="text-muted">Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</small>
                            @error('foto')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Urutan Tampilan</label>
                            <input type="number"
                                   name="urutan"
                                   class="form-control"
                                   min="0"
                                   value="{{ old('urutan', 0) }}">
                            <small class="text-muted">Angka lebih kecil akan ditampilkan lebih awal.</small>
                        </div>

                        <div class="form-check form-switch mb-4">
                            <input class="form-check-input"
                                   type="checkbox"
                                   name="status"
                                   value="1"
                                   id="status"
                                   checked>
                            <label class="form-check-label" for="status">
                                Aktifkan galeri
                            </label>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-1"></i> Simpan Galeri
                            </button>

                            <a href="{{ route('admin.galeri.index') }}" class="btn btn-light">
                                Batal
                            </a>
                        </div>

                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Preview Foto</label>
                        <div class="border rounded p-2 text-center">
                            <img id="preview-foto"
                                 src=""
                                 alt="Preview Foto"
                                 style="width: 100%; height: 220px; object-fit: contain; display: none;">

                            <div id="placeholder-foto" class="text-muted py-5">
                                <i class="bi bi-image fs-1 d-block mb-2"></i>
                                Foto belum dipilih
                            </div>
                        </div>
                    </div>

                </div>
            </form>

        </div>
    </div>

</div>
@endsection

@section('scripts')
<script>
document.getElementById('foto').addEventListener('change', function (event) {
    const file = event.target.files[0];
    const preview = document.getElementById('preview-foto');
    const placeholder = document.getElementById('placeholder-foto');

    if (file) {
        preview.src = URL.createObjectURL(file);
        preview.style.display = 'block';
        placeholder.style.display = 'none';
    } else {
        preview.src = '';
        preview.style.display = 'none';
        placeholder.style.display = 'block';
    }
});
</script>
@endsection


@endsection