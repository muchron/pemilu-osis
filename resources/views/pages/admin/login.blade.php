@extends('app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">Login Admin</div>

                    <div class="card-body">
                        @error('login_error')
                            <div class="alert alert-danger">
                                {{ $message }}
                            </div>
                        @enderror
                        <form method="POST" action="{{ route('login.auth.admin') }}">
                            @csrf

                            <div class="mb-3">
                                <label for="username" class="form-label">Username</label>
                                <input type="hidden" id="role" name="role" value="admin" required>
                                <input type="text" class="form-control" id="username" name="username" required>
                                @error('username')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                                @error('password')
                                    <small class="text-danger text-sm">{{ $message }}</small>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-primary">
                                Login
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
