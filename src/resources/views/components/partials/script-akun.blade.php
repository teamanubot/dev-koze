<!-- JS Plugins -->
<script src="{{ asset('front/plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('front/plugins/bootstrap/bootstrap.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

<!-- Main Script -->
<script src="{{ asset('front/js/script.js') }}"></script>
@livewireScripts
@stack('scripts')