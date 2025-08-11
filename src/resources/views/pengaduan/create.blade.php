@extends('auth.app')

@section('head')
    @include('components.partials.head-platform')
    <style>
        /* Tambahan styling modern */
        .form-container {
            background: #ffffff;
            border-radius: 12px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            margin-top: 2rem;
        }
        h2 {
            font-weight: 700;
            color: #0d6efd;
            margin-bottom: 1.5rem;
        }
        .btn-primary {
            background-color: #0d6efd;
            border: none;
            padding: 0.6rem 1.4rem;
            font-weight: 600;
            border-radius: 8px;
        }
        .btn-primary:hover {
            background-color: #0b5ed7;
        }
        .btn-secondary {
            border-radius: 8px;
            padding: 0.6rem 1.4rem;
            font-weight: 600;
        }
        label {
            font-weight: 600;
            margin-bottom: 0.4rem;
        }
        .form-control, .form-select {
            border-radius: 8px;
            padding: 0.6rem;
        }
    </style>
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
        <div class="container" id="pengaduan">
            <div class="form-container">
                <h2><i class="bi bi-pencil-square me-2"></i>Buat Pengaduan Baru</h2>

                <form action="{{ route('pengaduan.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label for="judul" class="form-label">Judul Pengaduan</label>
                        <input type="text" name="judul" id="judul" class="form-control" value="{{ old('judul') }}"
                            placeholder="Masukkan judul pengaduan" required>
                        @error('judul')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="kategori" class="form-label">Kategori</label>
                        <select name="kategori" id="kategori" class="form-select" required>
                            <option value="" selected disabled>-- Pilih Kategori --</option>
                            <option value="kerusakan" {{ old('kategori') == 'kerusakan' ? 'selected' : '' }}>Kerusakan</option>
                            <option value="keamanan" {{ old('kategori') == 'keamanan' ? 'selected' : '' }}>Keamanan</option>
                            <option value="kebocoran" {{ old('kategori') == 'kebocoran' ? 'selected' : '' }}>Kebocoran</option>
                            <option value="lainnya" {{ old('kategori') == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                        @error('kategori')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="pesan" class="form-label">Pesan</label>
                        <textarea name="pesan" id="pesan" class="form-control" rows="4" placeholder="Jelaskan detail pengaduan Anda..." required>{{ old('pesan') }}</textarea>
                        @error('pesan')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="image" class="form-label">Lampiran (opsional)</label>
                        <input type="file" name="image" id="image" class="form-control" accept="image/*">
                        @error('image')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-send me-1"></i> Kirim Pengaduan
                        </button>
                        <a href="{{ route('pengaduan.index') }}" class="btn btn-secondary">
                            <i class="bi bi-x-circle me-1"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
            <br><br>
        </div>
    @endif
@endsection
