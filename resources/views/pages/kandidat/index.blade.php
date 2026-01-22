@extends('app')

@section('content')
    <div class="d-flex flex-row-reverse">
        <a href="{{ route('kandidat.create') }}" class="btn btn-primary"><i class="bi bi-plus"></i> Tambah Kandidat</a>
    </div>
    <div class="row gy-2 mt-2">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>{{ session('success') }}</strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @foreach ($kandidat as $item => $value)
            <div class="col-4">
                <div class="card">
                    <img src="{{ asset('storage/' . $value->foto) }}" class="card-img-top" alt="..." style="max-height: 250px;object-fit:cover;object-position:center">
                    <div class="card-body">
                        <h5 class="card-title">{{ $value->nama }}</h5>
                        {{-- <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p> --}}
                        <div class="d-flex gap-2 justify-around">
                            <a href="{{ route('kandidat.edit', $value->id_kandidat) }}" class="btn btn-warning"><i class="bi bi-pencil"></i> Ubah</a>
                            <form action="{{ route('kandidat.destroy', $value->id_kandidat) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger" onclick="return confirm('Yakin hapus data calon kandidat ?')"><i class="bi bi-trash"></i> Hapus</button>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
