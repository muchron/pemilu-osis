@extends('app')

@section('content')
    <div class="container-fluid content">
        <div class="row w-100 align-items-center gy-2">
            <div class="col-md-7 w-50">
                <div class="d-flex gap-4 align-items-start">
                    <img src="{{ asset('storage/Logo-Komisi-Pemilihan-Osis.png') }}" width="300" alt="OSIS">
                    <div class="mt-5">
                        <h5 class="fw-bold">Cara Memilih :</h5>
                        <p class="mb-0 text-dark">
                            Masukkan NISN dan Password yang sudah ditentukan oleh KPO untuk
                            melakukan pemilihan Ketua OSIS, pilih Calon Ketua OSIS
                            dengan menekan tombol <b>PILIH</b>.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-5 p-3">
                <div class="login-card">
                    <h5 class="text-center text-warning fw-bold">E-PILKETOS</h5>
                    <p class="text-center mb-3">
                        Pemilihan Ketua OSIS<br>
                        SMK Islam Bojong
                    </p>

                    @error('login_error')
                        <div class="alert alert-danger">
                            {{ $message }}
                        </div>
                    @enderror
                    <form method="POST" action="{{ route('login.auth') }}">
                        @csrf
                        <div class="mb-3">
                            <label>NISN</label>
                            <input type="text" class="form-control" placeholder="NISN" name="nisn">
                            @error('nisn')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password" class="form-control" placeholder="Password" name="password">
                            @error('password')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            Login
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
@endsection
