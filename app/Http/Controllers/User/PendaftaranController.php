<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use App\Models\Kendaraan;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PendaftaranController extends Controller
{
    public function index()
    {
        $query = Pendaftaran::whereHas('kendaraan', function ($q) {
                $q->where('user_id', Auth::id());
            })
            ->with('kendaraan')
            ->latest();

        if (request('status') && request('status') !== 'semua') {
            $query->where('status', request('status'));
        }

        $pendaftarans = $query->paginate(10)->withQueryString();

        return view('pages.user.pendaftaran.index', compact('pendaftarans'));
    }

    public function create()
    {
        $kendaraans = Kendaraan::where('user_id', Auth::id())->get();
        return view('pages.user.pendaftaran.create', compact('kendaraans'));
    }

    public function form($kendaraan_id)
    {
        $kendaraan = Kendaraan::where('id', $kendaraan_id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('pages.user.pendaftaran.form', compact('kendaraan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kendaraan_id'   => 'required|exists:kendaraans,id',
            'ktp'            => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'stnk'           => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'srut'           => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'kartu_uji'      => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'sertifikat_uji' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $kendaraan = Kendaraan::where('id', $request->kendaraan_id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($kendaraan->vehicle_type === 'baru') {
            if (!$request->hasFile('srut')) {
                return back()->withInput()
                    ->withErrors(['srut' => 'SRUT wajib untuk kendaraan baru.']);
            }
        } else {
            if (!$request->hasFile('kartu_uji') || !$request->hasFile('sertifikat_uji')) {
                return back()->withInput()
                    ->withErrors(['dokumen' => 'Kartu Uji & Sertifikat Uji wajib untuk kendaraan lama.']);
            }
        }

        $pendaftaran = Pendaftaran::create([
            'kendaraan_id'   => $kendaraan->id,
            'tanggal_daftar' => now(),
            'jalur'          => 'online',
            'status'         => 'menunggu',
        ]);

        foreach (['ktp', 'stnk', 'srut', 'kartu_uji', 'sertifikat_uji'] as $doc) {
            if ($request->hasFile($doc)) {
                $path = $request->file($doc)->store('documents', 'public');
                Document::create([
                    'pendaftaran_id' => $pendaftaran->id,
                    'document_type'  => $doc,
                    'file_path'      => $path,
                ]);
            }
        }

        return redirect()->route('user.pendaftaran.index')
            ->with('success', 'Pendaftaran berhasil dikirim! Menunggu review admin.');
    }

    public function show($id)
    {
        $pendaftaran = Pendaftaran::whereHas('kendaraan', function ($q) {
                $q->where('user_id', Auth::id());
            })
            ->with(['kendaraan', 'documents', 'hasilAkhir'])
            ->findOrFail($id);

        return view('pages.user.pendaftaran.show', compact('pendaftaran'));
    }
}