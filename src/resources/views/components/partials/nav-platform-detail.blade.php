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
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="akunDropdown" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            Halo, {{ Auth::guard('akun')->user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="akunDropdown">
                            <li>
                                <form method="POST" action="{{ route('akun.logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="btn btn-outline-light btn-sm me-2" href="{{ route('akun.login') }}">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-outline-light btn-sm" href="{{ route('akun.register') }}">Daftar</a>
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
