@extends('auth.app')

@section('head')
    @include('components.partials.head-platform')
@endsection

@section('nav')
    @include('components.partials.nav-platform-detail')
@endsection

@section('footer')
    @include('components.partials.footer')
@endsection

@section('bottom')
    @include('components.partials.bottom-platform')
@endsection

@section('script')
    @include('components.partials.script-platform-detail')
@endsection

@section('content')
    @if (!Auth::guard('akun')->check())
        <div class="alert alert-warning text-center">
            Anda harus <a href="{{ route('akun.login') }}">login terlebih dahulu</a>
            untuk mengakses form ini.
        </div>
    @else
        <section class="page-section bg-light" id="list-kamar">
            <div class="container">
                <h2 class="section-heading text-center">{{ $unit->nama_unit }}</h2>
                @if ($unit->status === 'tidak_tersedia')
                    <p class="text-center">Unit ini sedang dalam perkembangan.</p>
                @else
                    <p class="text-muted text-center">{{ $unit->deskripsi }}</p>
                    <div class="row mt-4">
                        @forelse($unit->kamars as $kamar)
                            <div class="col-md-6 mb-4">
                                <div class="card h-100 shadow-sm">
                                    @if (is_array($kamar->image) && count($kamar->image))
                                        <div id="carouselKamar{{ $kamar->id }}" class="carousel slide"
                                            data-bs-ride="carousel">
                                            <div class="carousel-inner">
                                                @foreach ($kamar->image as $index => $img)
                                                    <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                                        <img src="{{ asset('storage/' . $img) }}" alt="Gambar Kamar"
                                                            class="d-block w-100 img-fluid popup-image">
                                                    </div>
                                                @endforeach
                                            </div>
                                            <button class="carousel-control-prev" type="button"
                                                data-bs-target="#carouselKamar{{ $kamar->id }}" data-bs-slide="prev">
                                                <span class="carousel-control-prev-icon">&lsaquo;</span>
                                            </button>

                                            <button class="carousel-control-next" type="button"
                                                data-bs-target="#carouselKamar{{ $kamar->id }}" data-bs-slide="next">
                                                <span class="carousel-control-next-icon">&rsaquo;</span>
                                            </button>
                                        </div>
                                    @endif

                                    <div class="card-body">
                                        <h5 class="card-title">Kamar {{ $kamar->no_kamar }}</h5>
                                        <p class="card-text">{{ Str::limit($kamar->deskripsi, 100) }}</p>
                                        <p class="card-text"><strong>Harga:</strong>
                                            Rp{{ number_format($kamar->harga, 0, ',', '.') }},00 / Bulan</p>
                                    </div>

                                    <div class="card-footer text-center">
                                        @if ($kamar->status === 'tersedia')
                                            <button class="btn btn-success w-100 btn-sewa"
                                                data-kamar-id="{{ $kamar->id }}"
                                                data-nama="{{ Auth::guard('akun')->user()->name }}"
                                                data-email="{{ Auth::guard('akun')->user()->email }}"
                                                data-nomor="{{ Auth::guard('akun')->user()->nomor }}">
                                                Sewa Sekarang
                                            </button>
                                        @else
                                            <button class="btn btn-secondary w-100" disabled>
                                                Tidak Tersedia
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p class="text-center">Tidak ada kamar untuk unit ini.</p>
                        @endforelse
                    </div>
                @endif
            </div>
        </section>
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
@endsection