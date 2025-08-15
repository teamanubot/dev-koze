<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top" id="mainNav">
    <div class="container">
        <a class="navbar-brand" href="{{ route('unit.show', $unit->id) }}">Koze Kost Management</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsiveDetail"
            aria-controls="navbarResponsiveDetail" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarResponsiveDetail">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="/">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/unit">Platform</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#list-kamar">List Kamar</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('unit.my') }}">Unit Saya</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#contact">Kontak</a>
                </li>

                @if (Auth::guard('akun')->check())
                    <li class="nav-item d-flex align-items-center nav-akun ms-lg-3">
                        <span class="me-2 small">
                            <span class="halo-text">Halo, {{ Auth::guard('akun')->user()->name }}</span>&nbsp;
                        </span>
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
                        </span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                        </form>
                    </li>
                @else
                    <li class="nav-item nav-akun ms-lg-2">
                        <a class="btn btn-outline-light btn-sm me-2" href="{{ route('akun.login') }}">Login Akun</a>
                        <a class="btn btn-outline-light btn-sm me-2" href="{{ route('akun.register') }}">Daftar Akun</a>
                    </li>
                @endif
            </ul>
        </div>
    </div>
</nav>

<!-- Masthead -->
<header class="masthead">
    <div class="container text-center">
        <div class="masthead-subheading2">Selamat Datang di Koze Kost Management</div>
        <div class="masthead-heading text-uppercase" id="datetime-display">Memuat waktu...</div>
        <a class="btn btn-primary btn-xl text-uppercase" href="#list-kamar">Selengkapnya</a>
    </div>
</header>
