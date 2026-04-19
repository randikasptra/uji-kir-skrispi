<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use App\Models\Kendaraan;
use Illuminate\Http\Request;

class OperatorDashboardController extends Controller
{
    public function dashboard()
    {
        $antrian_terbaru = Pendaftaran::with('kendaraan')
            ->where('status', 'disetujui')
            ->latest()
            ->take(5)
            ->get();

        $statistics = [
            'antrian'              => Pendaftaran::where('status', 'disetujui')->count(),
            'proses'               => Pendaftaran::where('status', 'proses')->count(),
            'lulus_hari_ini'       => Pendaftaran::whereDate('updated_at', today())->where('status', 'lulus')->count(),
            'tidak_lulus_hari_ini' => Pendaftaran::whereDate('updated_at', today())->where('status', 'tidak_lulus')->count(),
        ];

        return view('pages.operator.dashboard', compact('antrian_terbaru', 'statistics'));
    }

    public function antrian()
    {
        $antrians = Pendaftaran::with('kendaraan')
            ->where('status', 'disetujui')
            ->latest()
            ->paginate(15);

        return view('pages.operator.antrian', compact('antrians'));
    }

    public function scanPlat()
    {
        return view('pages.operator.uji.scan-ocr');
    }

    public function cariPlat(Request $request)
    {
        $request->validate([
            'no_plat' => 'required|string|max:20',
        ]);

        $plat = strtoupper(trim($request->no_plat));

        $kendaraan = Kendaraan::where('no_plat', $plat)->latest()->first();

        if (!$kendaraan) {
            return back()->withErrors(['no_plat' => "Plat $plat tidak ditemukan di sistem."])->withInput();
        }

        $pendaftaran = Pendaftaran::where('kendaraan_id', $kendaraan->id)
            ->where('status', 'disetujui')
            ->latest()
            ->first();

        if (!$pendaftaran) {
            return back()->withErrors(['no_plat' => "Kendaraan $plat tidak ada dalam antrian uji (belum disetujui atau sudah diuji)."])->withInput();
        }

        return redirect()->route('operator.uji.create', $pendaftaran->id);
    }

    public function laporan()
    {
        return view('pages.operator.laporan');
    }

    public function ocrPlat(Request $request)
    {
        $imageData = $request->input('image');

        // Decode base64 → simpan temp
        $base64 = preg_replace('/^data:image\/\w+;base64,/', '', $imageData);
        $tempPath = storage_path('app/temp_ocr_' . uniqid() . '.jpg');
        file_put_contents($tempPath, base64_decode($base64));

        try {
            $tesseract = config(
                'services.tesseract.path',
                'C:\\Program Files\\Tesseract-OCR\\tesseract.exe'
            );

            // Config khusus plat nomor: hanya karakter alfanumerik
            $output = shell_exec(
                '"' . $tesseract . '" "' . $tempPath . '" stdout ' .
                    '--psm 8 --oem 3 -c tessedit_char_whitelist=ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789 2>/dev/null'
            );

            $plat = preg_replace('/[^A-Z0-9\s]/', '', strtoupper(trim($output)));
            $plat = preg_replace('/\s+/', ' ', $plat);
        } catch (\Exception $e) {
            $plat = null;
        } finally {
            @unlink($tempPath);
        }

        return response()->json([
            'plat'  => $plat ?: null,
            'raw'   => $output ?? null,
        ]);
    }
}
