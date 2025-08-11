@section('nav')
    @include('components.partials.nav')
@endsection

@section('platform')
    @include('components.partials.platform')
@endsection

@section('footer')
    @include('components.partials.footer')
@endsection

@section('bottom')
    @include('components.partials.bottom')
@endsection

<main>
    <!-- Services -->
    <section class="page-section" id="services">
        <div class="container">
            <div class="text-center">
                <h2 class="section-heading text-uppercase">Layanan Kami</h2>
                <h3 class="section-subheading text-muted">
                    Koze Management hadir untuk memaksimalkan keuntungan dan kenyamanan bagi pemilik unit kost.
                </h3>
            </div>
            <div class="row text-center">
                <div class="col-md-4">
                    <span class="fa-stack fa-4x">
                        <i class="fas fa-circle fa-stack-2x text-primary"></i>
                        <i class="fas fa-handshake fa-stack-1x fa-inverse"></i>
                    </span>
                    <h4 class="my-3">Manajemen Properti</h4>
                    <p class="text-muted">
                        Koze Management mengelola operasional harian unit kost Anda mulai dari pemasaran, penyaringan penyewa,
                        hingga layanan pelanggan.
                    </p>
                </div>
                <div class="col-md-4">
                    <span class="fa-stack fa-4x">
                        <i class="fas fa-circle fa-stack-2x text-primary"></i>
                        <i class="fas fa-chart-line fa-stack-1x fa-inverse"></i>
                    </span>
                    <h4 class="my-3">Optimasi Keuntungan</h4>
                    <p class="text-muted">
                        Kami menggunakan analisis pasar dan strategi harga dinamis untuk memastikan pendapatan maksimal
                        bagi pemilik unit.
                    </p>
                </div>
                <div class="col-md-4">
                    <span class="fa-stack fa-4x">
                        <i class="fas fa-circle fa-stack-2x text-primary"></i>
                        <i class="fas fa-shield-alt fa-stack-1x fa-inverse"></i>
                    </span>
                    <h4 class="my-3">Transparansi & Keamanan</h4>
                    <p class="text-muted">
                        Setiap laporan keuangan, status hunian, dan kegiatan operasional dapat diakses secara real-time
                        oleh pemilik.
                    </p>
                </div>
            </div>
        </div>
    </section>
</main>
