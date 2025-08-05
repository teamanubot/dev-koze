<!DOCTYPE html>

<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    @include('components.partials.head-akun')
<body>
    @include('components.partials.nav-akun')
    <main>
        @yield('content')
    </main>
    @include('components.partials.bottom-akun')
</body>
    @include('components.partials.script-akun')
</html>