<?php

namespace App\Http\Controllers;

use App\Models\Pelaporan;
use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PengaduanController extends Controller
{
    public function index(Request $request)
    {
        if (Auth::guard('pemilik')->check()) {
            // pemilik login → redirect ke home (atau dashboard pemilik)
            return redirect()->route('home');
        }

        if (!Auth::guard('akun')->check()) {
            // bukan pemilik, bukan akun → redirect ke login
            return redirect()->route('akun.login');
        }


        /** @var \App\Models\Akun $akun */
        $akun = Auth::guard('akun')->user();

        // Pastikan akun punya penghuni
        if (!$akun->penghunis()->exists()) {
            return redirect()->route('dashboard')
                ->with('error', 'Anda belum terdaftar sebagai penghuni.');
        }

        $pelaporans = Pelaporan::whereHas('penghuni', function ($q) use ($akun) {
            $q->where('akun_id', $akun->id);
        })
            ->when($request->search, function ($q) use ($request) {
                $q->where('judul', 'like', '%' . $request->search . '%');
            })
            ->when($request->status, function ($q) use ($request) {
                $q->where('status', $request->status);
            })
            ->orderBy('id', 'asc')
            ->paginate(9)
            ->withQueryString();

        return view('pengaduan.index', compact('pelaporans'));
    }


    public function create()
    {
        if (Auth::guard('pemilik')->check()) {
            // pemilik login → redirect ke home (atau dashboard pemilik)
            return redirect()->route('home');
        }

        if (!Auth::guard('akun')->check()) {
            // bukan pemilik, bukan akun → redirect ke login
            return redirect()->route('akun.login');
        }

        /** @var \App\Models\Akun $akun */
        $akun = Auth::guard('akun')->user();

        if (!$akun->penghunis()->exists()) {
            return redirect()->route('pengaduan.index')
                ->with('error', 'Anda belum terdaftar sebagai penghuni.');
        }

        return view('pengaduan.create');
    }

    public function store(Request $request)
    {
        if (Auth::guard('pemilik')->check()) {
            // pemilik login → redirect ke home (atau dashboard pemilik)
            return redirect()->route('home');
        }

        if (!Auth::guard('akun')->check()) {
            // bukan pemilik, bukan akun → redirect ke login
            return redirect()->route('akun.login');
        }

        /** @var \App\Models\Akun $akun */
        $akun = Auth::guard('akun')->user();

        // Pastikan akun punya penghuni
        $penghuni = $akun->penghunis()->first();
        if (!$penghuni) {
            return redirect()->route('pengaduan.index')
                ->with('error', 'Anda belum terdaftar sebagai penghuni.');
        }

        $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|in:kerusakan,keamanan,kebocoran,lainnya',
            'pesan' => 'required|string',
            'image' => 'nullable|image|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('pengaduan', 'public');
        }

        $pelaporan = Pelaporan::create([
            'penghuni_id' => $penghuni->id,
            'kategori' => $request->kategori,
            'judul' => $request->judul,
            'tanggal_pengaduan' => Carbon::today(),
            'image' => $imagePath,
            'pesan' => $request->pesan,
        ]);

        Feedback::create([
            'pengirim' => $akun->name,
            'pelaporan_id' => $pelaporan->id,
            'tipe_pengirim' => 'pelapor',
            'pesan' => $request->pesan,
        ]);

        return redirect()->route('pengaduan.show', $pelaporan->id)
            ->with('success', 'Pengaduan berhasil dibuat');
    }

    public function show(Pelaporan $pelaporan)
    {
        if (Auth::guard('pemilik')->check()) {
            // pemilik login → redirect ke home (atau dashboard pemilik)
            return redirect()->route('home');
        }

        if (!Auth::guard('akun')->check()) {
            // bukan pemilik, bukan akun → redirect ke login
            return redirect()->route('akun.login');
        }

        $akun = Auth::guard('akun')->user();

        // Cegah lihat laporan milik orang lain
        if ($pelaporan->penghuni->akun_id !== $akun->id) {
            abort(403, 'Anda tidak memiliki akses ke pengaduan ini.');
        }

        $pelaporan->load('feedback');
        return view('pengaduan.show', compact('pelaporan'));
    }

    public function sendMessage(Request $request, Pelaporan $pelaporan)
    {
        if (Auth::guard('pemilik')->check()) {
            // pemilik login → redirect ke home (atau dashboard pemilik)
            return redirect()->route('home');
        }

        if (!Auth::guard('akun')->check()) {
            // bukan pemilik, bukan akun → redirect ke login
            return redirect()->route('akun.login');
        }

        $akun = Auth::guard('akun')->user();

        if ($pelaporan->penghuni->akun_id !== $akun->id) {
            abort(403, 'Anda tidak memiliki akses untuk mengirim pesan.');
        }

        $request->validate([
            'pesan' => 'required|string',
        ]);

        Feedback::create([
            'pengirim' => $akun->name,
            'pelaporan_id' => $pelaporan->id,
            'tipe_pengirim' => 'pelapor',
            'pesan' => $request->pesan,
        ]);

        return back();
    }

    public function getMessages(Pelaporan $pelaporan)
    {
        $akun = Auth::guard('akun')->user();
        if ($pelaporan->penghuni->akun_id !== $akun->id) {
            abort(403, 'Anda tidak memiliki akses.');
        }

        $messages = $pelaporan->feedback()
            ->orderBy('created_at')
            ->get()
            ->map(function ($msg) {
                return [
                    'id'            => $msg->id,
                    'pengirim'      => $msg->pengirim, // Tambahin nama pengirim
                    'pesan'         => $msg->pesan,
                    'tipe_pengirim' => $msg->tipe_pengirim,
                    'image'         => $msg->image ? asset('storage/' . $msg->image) : null,
                    'created_at'    => $msg->created_at->format('Y-m-d H:i:s'),
                ];
            });

        return response()->json($messages);
    }
}
