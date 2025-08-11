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
        <div class="alert alert-warning text-center">
            Anda harus <a href="{{ route('akun.login') }}">login terlebih dahulu</a>
            untuk mengakses form ini.
        </div>
    @else
        <div class="container my-5">

            <!-- Judul Laporan -->
            @php
                // Mapping warna badge berdasarkan status
                $statusColors = [
                    'menunggu' => 'bg-warning text-dark', // kuning terang + teks gelap
                    'diproses' => 'bg-info text-white', // biru muda (beda dari primary)
                    'selesai' => 'bg-success text-white', // hijau
                ];
                $statusLower = strtolower($pelaporan->status);
                $badgeClass = $statusColor[$statusLower] ?? 'secondary';
            @endphp

            <h4 class="mb-4 fw-bold">
                {{ $pelaporan->judul }}
                <span class="badge {{ $statusColors[strtolower($pelaporan       ->status)] ?? 'bg-secondary text-white' }}">
                    {{ ucfirst($pelaporan->status) }}
                </span>
            </h4>

            <!-- Chat Box -->
            <div id="chatBox" class="card-body p-4 overflow-auto" style="max-height: 400px; background-color: #f8f9fa;">
                @foreach ($pelaporan->feedback as $msg)
                    @php
                        $isPelapor = strtolower($msg->tipe_pengirim) === 'pelapor';
                        $bgColor = $isPelapor ? '#0d6efd' : '#fff3cd';
                        $textColor = $isPelapor ? '#fff' : '#000';
                        $border = $isPelapor ? 'none' : '1px solid #ffeeba';
                    @endphp

                    <div class="d-flex mb-3 {{ $isPelapor ? 'justify-content-end' : 'justify-content-start' }}">
                        <div class="px-3 py-2 rounded-4 shadow-sm"
                            style="max-width: 75%; background-color: {{ $bgColor }}; 
                                    color: {{ $textColor }}; border: {{ $border }};">
                            {{-- Jika ada gambar --}}
                            @if ($pelaporan->image)
                                <img src="{{ asset('storage/' . $pelaporan->image) }}" alt="Gambar Pelaporan"
                                    class="img-thumbnail mb-2" style="max-width: 150px; cursor:pointer;"
                                    onclick="previewImage('{{ asset('storage/' . $pelaporan->image) }}')">
                            @endif

                            {{-- Pesan teks --}}
                            <div>{{ $msg->pesan }}</div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Form Kirim Pesan -->
            @if (!in_array(strtolower($pelaporan->status), ['menunggu', 'selesai']))
                <form id="chatForm" action="{{ route('pengaduan.send', $pelaporan->id) }}" method="POST" class="pb-4">
                    @csrf
                    <div class="input-group shadow-sm">
                        <input type="text" name="pesan" id="chatInput" class="form-control border-0 py-3"
                            placeholder="Ketik pesan..." required>
                        <button class="btn btn-success px-4" type="submit">
                            <i class="bi bi-send-fill"></i> Kirim
                        </button>
                    </div>
                </form>
            @else
                <div class="alert alert-secondary text-center">
                    Pesan tidak dapat dikirim karena status pengaduan
                    <b>{{ ucfirst($pelaporan->status) }}</b>.
                </div>
            @endif

            <!-- Modal Preview Gambar -->
            <div id="imagePreviewModal"
                style="display:none; position:fixed; top:0; left:0; width:100%; height:100%;
                        background:transparant; justify-content:center; align-items:center; z-index:9999;">
                <img id="previewImage" src="" alt="Preview"
                    style="max-width:90%; max-height:90%; border-radius:10px; 
                            box-shadow:0 0 20px rgba(0,0,0,0.5);">
            </div>

        </div>

        <script>
            // Load pesan
            function loadMessages() {
                fetch('{{ route('pengaduan.messages', $pelaporan->id) }}')
                    .then(response => response.json())
                    .then(data => {
                        console.log(data);
                        let chatBox = document.getElementById('chatBox');
                        chatBox.innerHTML = '';

                        data.forEach((msg, index) => {
                            let alignment = msg.tipe_pengirim && msg.tipe_pengirim.toLowerCase() === 'pelapor' ?
                                'justify-content-end' :
                                'justify-content-start';

                            let bubbleStyle = msg.tipe_pengirim && msg.tipe_pengirim.toLowerCase() === 'pelapor' ?
                                'background-color:#0d6efd; color:#fff; border:none;' :
                                'background-color:#fff3cd; color:#000; border:1px solid #ffeeba;';

                            let imageHtml = '';

                            // Jika pesan punya image dari API
                            if (msg.image) {
                                let imgSrc = `/storage/${msg.image}`;
                                imageHtml = `<img src="${imgSrc}" alt="Gambar Pelaporan"
                                    class="img-thumbnail mb-2 chat-image"
                                    style="max-width:150px; cursor:pointer;"
                                    onclick="previewImage('${imgSrc}')">`;
                            }

                            // Jika pesan pertama & tidak ada msg.image tapi laporan punya image
                            if (!msg.image && index === 0 && "{{ $pelaporan->image }}") {
                                let imgSrc = `{{ asset('storage/' . $pelaporan->image) }}`;
                                imageHtml = `<img src="${imgSrc}" alt="Gambar Pelaporan"
                                    class="img-thumbnail mb-2 chat-image"
                                    style="max-width:150px; cursor:pointer;"
                                    onclick="previewImage('${imgSrc}')">`;
                            }

                            chatBox.innerHTML += `
                    <div class="d-flex mb-3 ${alignment}">
                        <div class="px-3 py-2 rounded-4 shadow-sm" style="max-width:75%; ${bubbleStyle}">
                            ${imageHtml}
                            <div>${msg.pesan}</div>
                        </div>
                    </div>
                `;
                        });

                        chatBox.scrollTop = chatBox.scrollHeight;
                    })
                    .catch(error => console.error('Error loading messages:', error));
            }


            // Preview gambar
            function previewImage(src) {
                let modal = document.getElementById('imagePreviewModal');
                let img = document.getElementById('previewImage');
                img.src = src;
                modal.style.display = 'flex';
            }

            document.getElementById('imagePreviewModal').addEventListener('click', function(e) {
                if (e.target.id === 'imagePreviewModal') {
                    this.style.display = 'none';
                }
            });

            // Form submit AJAX
            let chatForm = document.getElementById('chatForm');
            if (chatForm) {
                chatForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    let formData = new FormData(this);
                    fetch(this.action, {
                            method: 'POST',
                            body: formData,
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            }
                        })
                        .then(response => {
                            if (response.ok) {
                                document.getElementById('chatInput').value = '';
                                loadMessages();
                            } else {
                                alert('Gagal mengirim pesan.');
                            }
                        })
                        .catch(error => console.error('Error sending message:', error));
                });
            }

            // Jalankan pertama kali saat load
            loadMessages();

            // Auto refresh tiap 60 detik
            setInterval(loadMessages, 60000);
        </script>
    @endif
@endsection
