<?php

namespace App\Http\Controllers;

use App\Models\Gejala;
use App\Models\Rule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RuleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $rules = Rule::orderBy('id', 'desc')->get();
        $gejala = Gejala::all();
        return view('dashboard.rule', compact('rules', 'gejala'));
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
        // Validasi data
        $validated = $request->validate([
            'gejala_dibutuhkan' => 'required|array|min:1',
            'gejala_dibutuhkan.*' => 'required|string',
            'keterangan' => 'required|string|max:500',
            'solusi' => 'required|string|max:1000',
        ]);

        try {
            // Ambil kode terakhir dari tabel rules
            $last = Rule::orderBy('id', 'desc')->first();

            if ($last && preg_match('/^A(\d+)$/', $last->kode, $m)) {
                // Jika format valid, increment angkanya
                $nextNumber = intval($m[1]) + 1;
            } else {
                // Jika tidak ada data atau format tidak valid
                $nextNumber = 1;
            }

            // Buat kode baru, misalnya A1
            $newCode = 'A' . $nextNumber;

            // Format gejala_dibutuhkan dengan pemisah &
            $gejalaString = implode('&', $request->gejala_dibutuhkan);

            // Buat rule baru dengan data yang lengkap
            $rule = Rule::create([
                'kode' => $newCode,
                'gejala_dibutuhkan' => $gejalaString,
                'keterangan' => $validated['keterangan'],
                'solusi' => $validated['solusi'],
            ]);

            return redirect()->route('rule.index')
                ->with('success', 'Rule berhasil ditambahkan!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menambahkan rule: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Rule $rule)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Rule $rule)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Rule $rule)
    {
        // Validasi data
        $validated = $request->validate([
            'gejala_dibutuhkan' => 'required|array|min:1',
            'gejala_dibutuhkan.*' => 'required|string',
            'keterangan' => 'required|string|max:500',
            'solusi' => 'required|string|max:1000',
        ]);

        try {

            // Format gejala_dibutuhkan dengan pemisah &
            $gejalaString = implode('&', $request->gejala_dibutuhkan);

            // Update data rule
            $rule->update([
                'gejala_dibutuhkan' => $gejalaString,
                'keterangan' => $validated['keterangan'],
                'solusi' => $validated['solusi'],
            ]);

            return redirect()->route('rule.index')
                ->with('success', 'Rule berhasil diperbarui!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal memperbarui rule: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Rule $rule)
    {
        try {
            $rule->delete();

            return redirect()->route('rule.index')
                ->with('success', 'Rule berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menghapus rule: ' . $e->getMessage());
        }
    }
}
