@extends ('admin.layout')

@section('content')


@extends('admin.layout')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Edit Galeri</h4>
            <p class="text-muted mb-0">Perbarui informasi foto galeri Qonita Food Store.</p>
        </div>

        <a href="{{ route('admin.galeri.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('admin.galeri.update', $galeri->id_galeri) }}"
                  method="POST"
                  enctype="multipart/form-data">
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
                                      rows="4">{{ old('deskripsi', $galeri->deskripsi) }}</textarea>

                            @error('deskripsi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Ganti Foto --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Ganti Foto</label>

                            <input type="file"
                                   name="foto"
                                   id="foto"
                                   class="form-control @error('foto') is-invalid @enderror"
                                   accept="image/jpeg,image/png,image/webp">

                            <small class="text-muted">
                                Kosongkan jika tidak ingin mengganti foto. Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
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
                                   class="form-control"
                                   min="0"
                                   value="{{ old('urutan', $galeri->urutan) }}">
                        </div>

                        {{-- Status --}}
                        <div class="form-check form-switch mb-4">
                            <input class="form-check-input"
                                   type="checkbox"
                                   name="status"
                                   value="1"
                                   id="status"
                                   {{ old('status', $galeri->status) ? 'checked' : '' }}>

                            <label class="form-check-label" for="status">
                                Aktifkan galeri
                            </label>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-1"></i> Simpan Perubahan
                            </button>

                            <a href="{{ route('admin.galeri.index') }}" class="btn btn-light">
                                Batal
                            </a>
                        </div>

                    </div>

                    {{-- Preview --}}
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Preview Foto</label>

                        <div class="border rounded p-2 text-center">

                            <img id="preview-foto"
                                 src="{{ \Illuminate\Support\Str::startsWith($galeri->foto, 'uploads/') ? asset($galeri->foto) : asset('storage/' . $galeri->foto) }}"
                                 alt="{{ $galeri->judul }}"
                                 style="width: 100%; height: 220px; object-fit: contain;">

                            <small class="text-muted d-block mt-2">
                                Foto saat ini
                            </small>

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

    if (file) {
        preview.src = URL.createObjectURL(file);
    }
});
</script>
@endsection


@endsection