<!DOCTYPE html>

<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
@hasSection('head')
    @yield('head')
@else
    @include('components.partials.head') {{-- Navbar default --}}
@endif

<body>
    @hasSection('nav')
        @yield('nav')
    @else
        {{-- Tidak ada navbar ditampilkan --}}
    @endif
    @hasSection('content')
        @yield('content')
    @else
        {{-- Tidak ada konten ditampilkan --}}
    @endif
    @hasSection('platform')
        @yield('platform')
    @else
        {{-- Tidak ada produk ditampilkan --}}
    @endif

    @hasSection('bottom')
        @yield('bottom')
    @else
        {{-- Tidak ada bottom ditampilkan --}}
    @endif
    @hasSection('footer')
        @yield('footer')
    @else
        {{-- Tidak ada produk ditampilkan --}}
    @endif
</body>
@hasSection('script')
    @yield('script')
@else
    @include('components.partials.script') {{-- Navbar default --}}
@endif

</html>
