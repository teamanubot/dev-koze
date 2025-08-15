@extends('auth.app')

@section('nav')
    @include('components.partials.nav-platform')
@endsection

@section('footer')
    @include('components.partials.footer')
@endsection

@section('bottom')
    @include('components.partials.bottom-platform')
@endsection

@section('content')
    @if (Auth::guard('akun')->check())
        <div class="container" id="list-unit">
            <br>
            <h2 class="section-heading text-center">List Unit</h2>
            <p class="text-muted text-center">Dibawah ini adalah unit yang disediakan oleh kami.</p>
            <div class="row">
                @foreach ($units as $unit)
                    <div class="col-md-6 mb-4 d-flex">
                        <div
                            class="platform-item text-center d-flex flex-column justify-content-between w-100 p-3 shadow-sm">
                            <div class="flex-grow-1 d-flex flex-column align-items-center">

                                <h4 class="platform-caption-heading text-capitalize">{{ $unit->nama_unit }}</h4>
                                @if ($unit->image)
                                    <img class="img-fluid platform-image mb-3" src="{{ asset('storage/' . $unit->image) }}"
                                        alt="{{ $unit->nama_unit }}" />
                                @else
                                    <img class="img-fluid platform-image mb-3" src="{{ asset('images/default-unit.png') }}"
                                        alt="default" />
                                @endif
                                <p class="text-muted">{{ $unit->deskripsi }}</p>
                            </div>
                            @if ($unit->status === 'tersedia' && $unit->kamars->contains('status', 'tersedia'))
                                <a href="{{ route('unit.show', $unit->id) }}" class="btn btn-warning mt-2">
                                    Lihat Detail Kamar
                                </a>
                            @else
                                <button class="btn btn-secondary mt-2" disabled>
                                    Tidak Tersedia
                                </button>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>  
    @else
        <div class="alert alert-warning text-center">
            Anda harus <a href="{{ route('akun.login') }}">login terlebih dahulu</a>
            untuk mengakses form ini.
        </div>
    @endif
@endsection
