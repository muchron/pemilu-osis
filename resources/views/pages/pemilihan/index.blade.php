@extends('app')

@section('content')

    <div class="row gy-2 mt-2">
        @if ($pemilihan)
            <div class="container">
                <div class="alert alert-info" role="alert">
                    Anda sudah melakukan pemilihan.
                </div>
            </div>
        @else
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
                            <div class="d-flex gap-2 justify-center">

                                <form action="{{ route('pemilihan.store') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="id_kandidat" value="{{ $value->id_kandidat }}">
                                    <input type="hidden" name="nisn" value="{{ Auth::guard('siswa')->user()->nisn }}">

                                    <button class="btn btn-success" type="submit" onclick="return confirm('Yakin pilih kandidat ?')"><i class="bi bi-check-circle"></i> Pilih</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        @endif

    </div>
@endsection
