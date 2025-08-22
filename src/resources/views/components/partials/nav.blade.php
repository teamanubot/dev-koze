<nav class="navbar navbar-expand-lg navbar-dark fixed-top" id="mainNav">
    <div class="container">
        <a class="navbar-brand" href="/">Koze Kost Management</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive"
            aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
            Menu
            <i class="fas fa-bars ms-1"></i>
        </button>
        <div class="collapse navbar-collapse" id="navbarResponsive">
            <ul class="navbar-nav text-uppercase ms-auto py-4 py-lg-0">
                <li class="nav-item"><a class="nav-link" href="#services">Layanan</a></li>
                <li class="nav-item"><a class="nav-link" href="#platform">Platform</a></li>
                <li class="nav-item"><a class="nav-link" href="#about">Tentang</a></li>
                {{-- <li class="nav-item"><a class="nav-link" href="#team">Tim</a></li> --}}
                <li class="nav-item"><a class="nav-link" href="#contact">Kontak</a></li>

                @if (Auth::guard('pemilik')->check())
                    <li class="nav-item d-flex align-items-center nav-akun ms-lg-3">
                        <span class="me-2 small">
                            <span class="halo-text">
                                Halo, {{ Auth::guard('pemilik')->user()->name }}
                            </span>&nbsp;
                        </span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                        </form>
                    </li>
                @elseif (Auth::guard('akun')->check())
                    <li class="nav-item d-flex align-items-center nav-akun ms-lg-3">
                        <span class="me-2 small">
                            <span class="halo-text">
                                Halo, {{ Auth::guard('akun')->user()->name }}
                            </span>&nbsp;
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
        <a class="btn btn-primary btn-xl text-uppercase" href="#services">Selengkapnya</a>
    </div>
</header>
