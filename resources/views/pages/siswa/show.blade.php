@extends('app')

@section('content')
    <div class="mt-4">
        <div class="card w-50">
            <div class="card-header text-bg-info">
                Informasi Detail Siswa
            </div>
            <div class="card-body">
                <p class="card-text">Nama: {{ $siswa->nama }}</p>
                <p class="card-text">NISN: {{ $siswa->nisn }}</p>
                <p class="card-text">
                    @if ($siswa->pemilihan)
                        <span class="badge bg-success">Sudah</span>
                    @else
                        <span class="badge bg-danger">Belum</span>
                    @endif
                </p>
            </div>
            <div class="card-footer">
                <a href="{{ route('siswa.index') }}" class="btn btn-warning"><i class="bi bi-arrow-left"></i> Kembali</a>
            </div>
        </div>
    </div>
@endsection
