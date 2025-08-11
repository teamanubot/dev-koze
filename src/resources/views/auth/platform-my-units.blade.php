@extends('auth.app')

@section('head')
    @include('components.partials.head-platform')
@endsection

@section('nav')
    @include('components.partials.nav-platform-kamar-saya')
@endsection

@section('footer')
    @include('components.partials.footer')
@endsection

@section('bottom')
    @include('components.partials.bottom-platform')
@endsection

@section('content')
    @if (!Auth::guard('akun')->check())
        <div class="alert alert-warning text-center">
            Anda harus <a href="{{ route('akun.login') }}">login terlebih dahulu</a>
            untuk mengakses form ini.
        </div>
    @else
        <div class="container py-4" id="kamar-saya">
            <h2 class="mb-4">Kamar yang Anda Sewa</h2>

            @if ($penghuniList->isEmpty())
                <p class="text-muted">Anda belum menyewa kamar apapun.</p>
            @else
                <div class="row">
                    @foreach ($penghuniList as $penghuni)
                        <div class="col-md-6 mb-4">
                            <div class="card h-100 shadow-sm">
                                @if (is_array($penghuni->kamar->image) && count($penghuni->kamar->image))
                                    <div id="carouselKamar{{ $penghuni->kamar->id }}" class="carousel slide"
                                        data-bs-ride="carousel">
                                        <div class="carousel-inner">
                                            @foreach ($penghuni->kamar->image as $index => $img)
                                                <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                                    <img src="{{ asset('storage/' . $img) }}" alt="Gambar Kamar"
                                                        class="d-block w-100 img-fluid popup-image">
                                                </div>
                                            @endforeach
                                        </div>
                                        <button class="carousel-control-prev" type="button"
                                            data-bs-target="#carouselKamar{{ $penghuni->kamar->id }}" data-bs-slide="prev">
                                            <span class="carousel-control-prev-icon">&lsaquo;</span>
                                        </button>
                                        <button class="carousel-control-next" type="button"
                                            data-bs-target="#carouselKamar{{ $penghuni->kamar->id }}" data-bs-slide="next">
                                            <span class="carousel-control-next-icon">&rsaquo;</span>
                                        </button>
                                    </div>
                                @else
                                    <img src="{{ asset('images/default-kamar.png') }}" alt="default" class="card-img-top">
                                @endif

                                <div class="card-body">
                                    <h5 class="card-title">{{ $penghuni->unit->nama_unit }} - Kamar
                                        {{ $penghuni->kamar->no_kamar }}</h5>
                                    <p class="card-text">{{ Str::limit($penghuni->kamar->deskripsi, 100) }}</p>
                                    <p class="card-text"><strong>Harga:</strong>
                                        Rp{{ number_format($penghuni->kamar->harga, 0, ',', '.') }},00 / Bulan</p>
                                    <p class="card-text"><strong>Status:</strong>
                                        {{ ucfirst($penghuni->status ?? 'aktif') }}</p>
                                </div>

                                <div class="card-footer text-center">
                                    <a href="/pengaduan" class="btn btn-warning w-100">
                                        Buat Pengaduan
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Modal Gambar -->
                <div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content bg-transparent border-0">
                            <div class="modal-body p-0 text-center">
                                <img src="" id="modalImage" class="img-fluid rounded shadow" alt="Preview Gambar">
                            </div>
                        </div>
                    </div>
                </div>
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const popupImages = document.querySelectorAll('.popup-image');
                        const modalImage = document.getElementById('modalImage');
                        const imageModal = new bootstrap.Modal(document.getElementById('imageModal'));

                        popupImages.forEach(img => {
                            img.style.cursor = 'zoom-in';
                            img.addEventListener('click', () => {
                                modalImage.src = img.src;
                                imageModal.show();
                            });
                        });
                    });
                </script>
            @endif
        </div>
    @endif
@endsection
