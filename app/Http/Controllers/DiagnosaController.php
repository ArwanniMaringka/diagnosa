<?php

namespace App\Http\Controllers;

use App\Models\Gejala;
use App\Models\Riwayat;
use App\Models\Rule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DiagnosaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $gejala = Gejala::all();
        return view('dashboard.diagnosa', compact('gejala'));
    }


    /**
     * Process diagnosa dengan forward chaining
     */ public function process(Request $request)
    {
        $request->validate([
            'gejala' => 'required|array|min:1',
            'gejala.*' => 'required|string'
        ]);

        try {
            $selectedGejala = $request->gejala;

            // Format gejala yang diinput untuk disimpan
            $gejalaInput = implode('&', $selectedGejala);

            // Ambil semua rule dari database
            $rules = Rule::all();
            $hasilDiagnosa = [];

            // Algoritma Forward Chaining
            foreach ($rules as $rule) {
                // Parse gejala yang dibutuhkan untuk rule ini
                $gejalaDibutuhkan = explode('&', $rule->gejala_dibutuhkan);

                // Hitung berapa banyak gejala yang cocok
                $gejalaCocok = array_intersect($gejalaDibutuhkan, $selectedGejala);
                $persentaseKecocokan = (count($gejalaCocok) / count($gejalaDibutuhkan)) * 100;

                // Jika kecocokan di atas 50%, masukkan ke hasil
                if ($persentaseKecocokan >= 50) {
                    $hasilDiagnosa[] = [
                        'kode' => $rule->kode,
                        'gejala_dibutuhkan' => $rule->gejala_dibutuhkan,
                        'gejala_terdeteksi' => $this->formatGejalaTerdeteksi($gejalaCocok, $gejalaDibutuhkan),
                        'keterangan' => $rule->keterangan,
                        'solusi' => $rule->solusi,
                        'persentase' => round($persentaseKecocokan, 2),
                        'gejala_cocok' => count($gejalaCocok),
                        'total_gejala_dibutuhkan' => count($gejalaDibutuhkan)
                    ];
                }
            }

            // Urutkan berdasarkan persentase tertinggi
            usort($hasilDiagnosa, function ($a, $b) {
                return $b['persentase'] <=> $a['persentase'];
            });

            // Format hasil untuk disimpan ke riwayat
            $hasilUntukRiwayat = $this->formatHasilUntukRiwayat($hasilDiagnosa);

            // Simpan ke tabel riwayats dengan tambahan field gejala
            $riwayat = $this->simpanRiwayat($hasilUntukRiwayat, count($selectedGejala), $gejalaInput);

            return response()->json([
                'success' => true,
                'hasil' => $hasilDiagnosa,
                'total_gejala_dipilih' => count($selectedGejala),
                'total_rule_ditemukan' => count($hasilDiagnosa),
                'riwayat_id' => $riwayat->id
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Format hasil untuk disimpan ke tabel riwayats
     */
    private function formatHasilUntukRiwayat($hasilDiagnosa)
    {
        if (empty($hasilDiagnosa)) {
            return "Tidak ditemukan diagnosa yang sesuai dengan gejala yang dipilih.";
        }

        $formattedHasil = [];

        foreach ($hasilDiagnosa as $index => $hasil) {
            $prefix = "";

            // Beri prefix berdasarkan persentase kecocokan
            if ($hasil['persentase'] >= 90) {
                $prefix = "✅ Kemungkinan Besar: ";
            } elseif ($hasil['persentase'] >= 70) {
                $prefix = "⚠️ Kemungkinan: ";
            } else {
                $prefix = "❓ Kemungkinan: ";
            }

            $formattedHasil[] = $prefix . $hasil['keterangan'] .
                " (Kecocokan: " . $hasil['persentase'] . "%)";
        }

        return implode("\n", $formattedHasil);
    }

    /**
     * Simpan hasil diagnosa ke tabel riwayats
     */
    private function simpanRiwayat($hasil, $totalGejala, $gejalaInput)
    {
        // Generate kode riwayat
        $lastRiwayat = Riwayat::orderBy('id', 'desc')->first();

        if ($lastRiwayat && preg_match('/^R(\d+)$/', $lastRiwayat->kode, $matches)) {
            $nextNumber = intval($matches[1]) + 1;
        } else {
            $nextNumber = 1;
        }

        $kodeRiwayat = 'R' . str_pad($nextNumber, 2, '0', STR_PAD_LEFT);

        // Tentukan nama user
        $namaUser = "Tamu";
        if (Auth::check() && Auth::user()->nama) {
            $namaUser = Auth::user()->nama;
        }

        // Simpan ke database dengan field gejala
        $riwayat = Riwayat::create([
            'kode' => $kodeRiwayat,
            'nama' => $namaUser,
            'hasil' => $hasil,
            'total_gejala' => $totalGejala,
            'gejala' => $gejalaInput, // Simpan gejala yang diinput
            'tanggal' => now()
        ]);

        return $riwayat;
    }

    /**
     * Format gejala terdeteksi untuk ditampilkan
     */
    private function formatGejalaTerdeteksi($gejalaCocok, $gejalaDibutuhkan)
    {
        $gejalaList = Gejala::whereIn('kode', $gejalaDibutuhkan)->get()->keyBy('kode');
        $formatted = [];

        foreach ($gejalaDibutuhkan as $kode) {
            $status = in_array($kode, $gejalaCocok) ? '✅' : '❌';
            $deskripsi = $gejalaList[$kode]->deskripsi ?? $kode;
            $formatted[] = "$status $kode - $deskripsi";
        }

        return implode('<br>', $formatted);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
