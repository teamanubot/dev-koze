<!-- navigation -->
<header class="navigation bg-tertiary">
    <nav class="navbar navbar-expand-xl navbar-light text-center py-3">
        <div class="container">
            <a class="navbar-brand" href="/">
                Koze Kost Management
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
                aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"> <span
                    class="navbar-toggler-icon"></span>
            </button>
            @if (Auth::guard('akun')->check())
                <li class="nav-item d-flex align-items-center nav-akun ms-lg-3">
                    <span class="text-white me-2 small">Halo, {{ Auth::guard('akun')->user()->name }}&nbsp; </span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                    </form>
                </li>
            @elseif (Auth::guard('pemilik')->check())
                <li class="nav-item d-flex align-items-center nav-akun ms-lg-3">
                    <span class="me-2 small">
                        <span class="halo-text">Halo, {{ Auth::guard('akun')->user()->name }}</span>&nbsp;
                    </span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                    </form>
                </li>
            @else
                <li class="nav-item nav-akun ms-lg-2">
                    <a class="btn btn-outline-light btn-sm me-2" href="{{ route('akun.login') }}">Login Akun</a>|&nbsp;
                    <a class="btn btn-outline-light btn-sm me-2" href="{{ route('akun.register') }}">Daftar Akun</a>
                </li>
            @endif
        </div>
        </div>
    </nav>
</header>
