<?php

namespace App\Http\Controllers;

use App\Models\Gejala;
use Illuminate\Http\Request;

class GejalaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $gejala = Gejala::orderBy('id', 'desc')->get();
        return view('dashboard.gejala', compact('gejala'));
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
        try {
            // Validasi data
            $validated = $request->validate([
                'deskripsi' => 'required|string|max:255',
            ]);

            // Ambil kode terakhir dari tabel gejalas
            $last = Gejala::orderBy('id', 'desc')->first();

            if ($last && preg_match('/^G(\d+)$/', $last->kode, $m)) {
                // Jika format valid, increment angkanya
                $nextNumber = intval($m[1]) + 1;
            } else {
                // Jika tidak ada data atau format tidak valid
                $nextNumber = 1;
            }

            // Buat kode baru, misalnya G51
            $newCode = 'G' . $nextNumber;

            // Tambahkan kode ke dalam data yang divalidasi
            $validated['kode'] = $newCode;

            // Simpan data
            Gejala::create($validated);

            return redirect()->route('gejala.index')
                ->with('success', 'Data bencana berhasil ditambahkan!')
                ->with('analyzing', true);
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Gejala $gejala)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Gejala $gejala)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Gejala $gejala)
    {
        // Validasi data
        $validated = $request->validate([
            'deskripsi' => 'required|string|max:255',
        ], [
            'deskripsi.required' => 'Deskripsi gejala harus diisi.',
            'deskripsi.string' => 'Deskripsi harus berupa teks.',
            'deskripsi.max' => 'Deskripsi maksimal 255 karakter.',
        ]);

        try {

            // Update data
            $gejala->update([
                'deskripsi' => $request->deskripsi,
            ]);

            // Redirect dengan pesan sukses
            return redirect()->route('gejala.index')
                ->with('success', 'Data gejala berhasil diupdate!');
        } catch (\Exception $e) {
            // Jika terjadi error
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Gejala $gejala)
    {
        $gejala->delete();

        return redirect()->back()->with('success', 'Data Gejala Berhasil dihapus!');
    }
}
