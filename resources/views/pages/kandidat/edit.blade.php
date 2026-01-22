@extends('app')

@section('content')
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Edit Data Kandidat</h5>
                        <a href="{{ route('kandidat.index') }}" class="btn btn-sm btn-light">Kembali</a>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('kandidat.update', $kandidat->id_kandidat) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('put')

                            <div class="row">
                                <div class="col-md-4 text-center mb-3">
                                    <label class="form-label d-block">Foto Saat Ini</label>
                                    @if ($kandidat->foto)
                                        <img src="{{ asset('storage/' . $kandidat->foto) }}" id="preview" class="img-thumbnail img-fluid" style="max-height: 200px;">
                                    @else
                                        <img src="{{ asset('img/default.png') }}" id="preview" class="img-thumbnail img-fluid" style="max-height: 200px;">
                                    @endif
                                    <small class="text-muted d-block mt-2">Preview Foto Baru</small>
                                </div>

                                <div class="col-md-8">
                                    <div class="mb-3">
                                        <label for="nama" class="form-label">Nama Kandidat</label>
                                        <input type="text" class="form-control @error('nama') is-invalid @enderror"
                                            id="nama" name="nama" value="{{ old('nama', $kandidat->nama) }}">
                                        @error('nama')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="foto" class="form-label">Ganti Foto (Kosongkan jika tidak diubah)</label>
                                        <input type="file" class="form-control @error('foto') is-invalid @enderror"
                                            id="foto_input" name="foto" accept="image/*" onchange="previewImage()">
                                        @error('foto')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <hr>
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-warning">
                                    <i class="bi bi-save"></i> Update Kandidat
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        // Fungsi untuk preview foto secara real-time saat pilih file
        function previewImage() {
            const image = document.querySelector('#foto_input');
            const imgPreview = document.querySelector('#preview');

            const oFReader = new FileReader();
            oFReader.readAsDataURL(image.files[0]);

            oFReader.onload = function(oFREvent) {
                imgPreview.src = oFREvent.target.result;
            }
        }
    </script>
@endpush
