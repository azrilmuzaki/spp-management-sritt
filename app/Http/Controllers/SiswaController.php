<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\ProgramStudi;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    // Menampilkan semua siswa
    public function index()
    {
        $siswa = Siswa::with(['kelas', 'programStudi'])->get();
        $kelas = Kelas::all();
        $prodi = ProgramStudi::all();
        
        return view('siswa.index', compact('siswa', 'kelas', 'prodi'));
    }

    // SiswaController.php
public function create()
{
    // Untuk sementara redirect ke index
    return redirect()->route('siswa.index');
}

    // Menyimpan data siswa baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nis' => 'required|unique:siswa,nis|max:20',
            'nama' => 'required|max:100',
            'kelas_id' => 'required|exists:kelas,id',
            'program_studi_id' => 'required|exists:program_studi,id',
        ]);

        Siswa::create($validated);
        
        return redirect()->route('siswa.index')
            ->with('success', 'Data siswa berhasil ditambahkan.');
    }

    // Mengupdate data siswa
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nis' => 'required|max:20|unique:siswa,nis,' . $id,
            'nama' => 'required|max:100',
            'kelas_id' => 'required|exists:kelas,id',
            'program_studi_id' => 'required|exists:program_studi,id',
        ]);

        $siswa = Siswa::findOrFail($id);
        $siswa->update($validated);
        
        return redirect()->route('siswa.index')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    // Menghapus data siswa
    public function destroy($id)
    {
        $siswa = Siswa::findOrFail($id);
        $siswa->delete();
        
        return redirect()->route('siswa.index')
            ->with('success', 'Data siswa berhasil dihapus.');
    }
}