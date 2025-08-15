<!-- Platform Section -->
<section class="page-section bg-light" id="platform">
    <div class="container">
        <div class="text-center">
            <h2 class="section-heading text-uppercase">Platform</h2>
            <h3 class="section-subheading text-muted">
                Solusi lengkap untuk penyewa & pemilik kost <br> semua dalam satu platform.
            </h3>
        </div>
        <div class="row justify-content-center align-items-stretch">
            <!-- Platform untuk Penyewa Kost -->
            <div class="col-lg-5 col-md-6 mb-5 d-flex">
                <div class="platform-item text-center d-flex flex-column justify-content-between w-100 p-3 shadow-sm">
                    <div class="flex-grow-1 d-flex flex-column align-items-center">
                        <img class="img-fluid platform-image mb-3" src="front/assets/img/platform/penyewa.jpg"
                            alt="Penyewa Kost" />
                        <h4 class="platform-caption-heading">Untuk Penyewa Kost</h4>
                        <p class="text-muted">
                            Temukan kost ideal dengan cepat dan mudah. Jelajahi berbagai pilihan kost sesuai lokasi,
                            budget, dan fasilitas favoritmu.
                        </p>
                    </div>
                    @if (Auth::guard('akun')->check())
                        <a href="{{ route('landing') }}" class="btn btn-warning mt-2">Jelajahi Tempat Kost</a>
                    @elseif(Auth::guard('pemilik')->check())
                        <a href="#" class="btn btn mt-2 disabled" aria-disabled="true">Jelajahi Tempat Kost</a>
                    @else
                        <a href="{{ route('akun.login') }}" class="btn btn-warning mt-2">Jelajahi Tempat Kost</a>
                    @endif
                </div>
            </div>

            <!-- Platform untuk Pemilik Kost -->
            <div class="col-lg-5 col-md-6 mb-5 d-flex">
                <div class="platform-item text-center d-flex flex-column justify-content-between w-100 p-3 shadow-sm">
                    <div class="flex-grow-1 d-flex flex-column align-items-center">
                        <img class="img-fluid platform-image mb-3" src="front/assets/img/platform/pemilik.jpg"
                            alt="Pemilik Kost" />
                        <h4 class="platform-caption-heading">Untuk Pemilik Kost</h4>
                        <p class="text-muted">
                            Kelola dan pasarkan properti kost Anda dalam satu platform. Tingkatkan visibilitas, atur
                            penyewa, dan pantau performa kost Anda dengan mudah.
                        </p>
                    </div>
                    @if(Auth::guard('pemilik')->check())
                        <a href="{{ route('home') }}" class="btn btn-warning mt-2">Kelola Kost Anda</a>
                    @elseif(Auth::guard('akun')->check())
                        <a href="#" class="btn btn mt-2 disabled" aria-disabled="true">Kelola Kost Anda</a>
                    @else
                        <a href="{{ route('akun.login') }}" class="btn btn-warning mt-2">Kelola Kost Anda</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
