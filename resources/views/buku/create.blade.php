@extends('layouts.app')

@section('content')
<div class="container py-4" style="max-width: 720px;">
    <div class="d-flex justify-content-between align-items-start mb-3">
        <div>
            <h4 class="fw-bold mb-0">Tambah Buku Baru</h4>
            <small class="text-muted">Isi formulir berikut untuk menambahkan buku ke sistem perpustakaan.</small>
        </div>
        <a href="{{ route('buku.index') }}" class="btn btn-outline-secondary btn-sm">&larr; Kembali</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('buku.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label for="judul" class="form-label fw-semibold">Judul Buku *</label>
                    <input type="text" id="judul" name="judul" value="{{ old('judul') }}"
                           class="form-control @error('judul') is-invalid @enderror"
                           placeholder="Contoh: Pemrograman Web dengan Laravel">
                    @error('judul') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="penulis" class="form-label fw-semibold">Penulis *</label>
                        <input type="text" id="penulis" name="penulis" value="{{ old('penulis') }}"
                               class="form-control @error('penulis') is-invalid @enderror"
                               placeholder="Contoh: John Doe">
                        @error('penulis') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="penerbit" class="form-label fw-semibold">Penerbit *</label>
                        <input type="text" id="penerbit" name="penerbit" value="{{ old('penerbit') }}"
                               class="form-control @error('penerbit') is-invalid @enderror"
                               placeholder="Contoh: Informatika Bandung">
                        @error('penerbit') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="tahun_terbit" class="form-label fw-semibold">Tahun Terbit *</label>
                        <input type="number" id="tahun_terbit" name="tahun_terbit" value="{{ old('tahun_terbit', date('Y')) }}"
                               class="form-control @error('tahun_terbit') is-invalid @enderror">
                        @error('tahun_terbit') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="stok" class="form-label fw-semibold">Jumlah Stok *</label>
                        <input type="number" id="stok" name="stok" min="0" value="{{ old('stok', 1) }}"
                               class="form-control @error('stok') is-invalid @enderror">
                        @error('stok') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="cover" class="form-label fw-semibold">Sampul Buku (Opsional)</label>
                    <input type="file" id="cover" name="cover" accept="image/*"
                           class="form-control @error('cover') is-invalid @enderror"
                           onchange="previewImage(event)">
                    @error('cover') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    <small class="text-muted">Format: JPG, JPEG, PNG. Ukuran maksimal: 2 MB.</small>

                    <div class="mt-2">
                        <img id="imagePreview" src="#" alt="Pratinjau Sampul"
                             class="img-thumbnail d-none" style="max-height: 160px;">
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('buku.index') }}" class="btn btn-light border">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Buku</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function previewImage(event) {
        var input = event.target;
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function (e) {
                var preview = document.getElementById('imagePreview');
                preview.src = e.target.result;
                preview.classList.remove('d-none');
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection 