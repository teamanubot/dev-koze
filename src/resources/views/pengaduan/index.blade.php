@extends('auth.app')

@section('head')
    @include('components.partials.head-platform')
@endsection

@section('nav')
    @include('components.partials.nav-platform-pengaduan')
@endsection

@section('footer')
    @include('components.partials.footer')
@endsection

@section('bottom')
    @include('components.partials.bottom-platform')
@endsection

@section('content')
    @if (!Auth::guard('akun')->check())
        <div class="alert alert-warning text-center mt-4">
            Anda harus <a href="{{ route('akun.login') }}" class="fw-bold text-decoration-underline">login terlebih dahulu</a>
            untuk mengakses form ini.
        </div>
    @else
        <div class="container py-5" id="pengaduan">

            <!-- Header -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
                <h2 class="fw-bold mb-3 mb-md-0">📋 Daftar Pengaduan</h2>
                <a href="{{ route('pengaduan.create') }}" class="btn text-white fw-bold shadow-sm"
                    style="background-color: #0d6efd;">
                    <i class="bi bi-plus-circle me-1"></i> Buat Pengaduan Baru
                </a>
            </div>

            <!-- Search & Filter -->
            <form method="GET" action="{{ route('pengaduan.index') }}" class="row g-2 mb-4">
                <div class="col-md-6">
                    <input type="text" name="search" class="form-control"
                        placeholder="Cari judul laporan atau kosongkan..." value="{{ request('search') }}">
                </div>
                <div class="col-md-4">
                    <select name="status" class="form-select">
                        <option value="">-- Semua Status --</option>
                        <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                        <option value="diproses" {{ request('status') == 'diproses' ? 'selected' : '' }}>Diproses</option>
                        <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>
                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn text-white" style="background-color: #007BFF;">
                        <i class="bi bi-search me-1"></i> Cari
                    </button>
                </div>
            </form>

            @if ($pelaporans->isEmpty())
                <div class="text-center text-muted py-5">
                    <i class="bi bi-inbox fs-1 mb-3"></i>
                    <p class="mb-0">Belum ada pengaduan yang dibuat.</p>
                </div>
            @else
                <div class="row g-3">
                    @foreach ($pelaporans as $p)
                        <div class="col-12 col-md-6 col-lg-4">
                            <a href="{{ route('pengaduan.show', $p->id) }}" class="text-decoration-none text-dark">
                                <div class="card h-100 shadow-sm border-0 hover-shadow transition p-3">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h5 class="fw-bold mb-0">{{ $p->judul }}</h5>
                                        @php
                                            $statusColors = [
                                                'menunggu' => 'bg-warning text-dark', // kuning terang + teks gelap
                                                'diproses' => 'bg-info text-white', // biru muda (beda dari primary)
                                                'selesai' => 'bg-success text-white', // hijau
                                            ];
                                        @endphp
                                        <span
                                            class="badge {{ $statusColors[strtolower($p->status)] ?? 'bg-secondary text-white' }}">
                                            {{ ucfirst($p->status) }}
                                        </span>
                                    </div>
                                    <small class="text-muted">
                                        {{ \Carbon\Carbon::parse($p->tanggal_pengaduan)->format('d M Y') }}
                                    </small>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4">
                    {{ $pelaporans->withQueryString()->links() }}
                </div>
            @endif
        </div>

        <style>
            /* Efek hover pada card */
            .hover-shadow:hover {
                transform: translateY(-3px);
                box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1) !important;
            }

            .transition {
                transition: all 0.2s ease-in-out;
            }
        </style>
    @endif
@endsection
