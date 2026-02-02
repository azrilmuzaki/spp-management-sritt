<?php

namespace App\Http\Controllers;

use App\Models\ProgramStudi;
use Illuminate\Http\Request;

class ProgramStudiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Ambil semua data program studi
        $programStudi = ProgramStudi::all();
        
        return view('program-studi.index', compact('programStudi'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'nama_prodi' => 'required|string|max:100|unique:program_studi,nama_prodi',
        ]);

        // Simpan data program studi baru
        ProgramStudi::create($validated);
        
        return redirect()->route('program-studi.index')
            ->with('success', 'Data program studi berhasil ditambahkan.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // Validasi input
        $validated = $request->validate([
            'nama_prodi' => 'required|string|max:100|unique:program_studi,nama_prodi,' . $id,
        ]);

        // Update data program studi
        $programStudi = ProgramStudi::findOrFail($id);
        $programStudi->update($validated);
        
        return redirect()->route('program-studi.index')
            ->with('success', 'Data program studi berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        // Hapus data program studi
        $programStudi = ProgramStudi::findOrFail($id);
        
        // Cek apakah program studi memiliki siswa
        if ($programStudi->siswa()->count() > 0) {
            return redirect()->route('program-studi.index')
                ->with('error', 'Tidak dapat menghapus program studi karena masih memiliki siswa.');
        }
        
        $programStudi->delete();
        
        return redirect()->route('program-studi.index')
            ->with('success', 'Data program studi berhasil dihapus.');
    }
}