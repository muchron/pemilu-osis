<nav class="navbar navbar-expand-lg fixed-top bg-body-tertiary navbar-dark bg-dark" data-bs-theme="dark">
    <div class="container">
        <a class="navbar-brand" href="/">{{ config('app.name') }}</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                @auth('admin')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('siswa*') ? 'active' : '' }}" href="{{ route('siswa.index') }}">Siswa</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('kandidat*') ? 'active' : '' }}" href="{{ route('kandidat.index') }}">Kandidat</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('pemilihan*') ? 'active' : '' }}" href="{{ route('pemilihan.index') }}">Pemilihan</a>
                    </li>
                @endauth

                @auth('siswa')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('pemilihan*') ? 'active' : '' }}" href="{{ route('pemilihan.index') }}">Pemilihan</a>
                    </li>
                @endauth
            </ul>
            @if (Auth::guard('admin')->check() || Auth::guard('siswa')->check())
                <form class="d-flex" method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-outline-success" type="submit"><i class="bi bi-box-arrow-left"></i>
                        @auth('admin')
                            {{ Auth::guard('admin')->user()->username }}
                        @endauth
                        @auth('siswa')
                            {{ Auth::guard('siswa')->user()->nama }}
                        @endauth
                    </button>

                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline-success"><i class="bi bi-box-arrow-in-right"></i> Login</a>
            @endif
        </div>
    </div>
</nav>
