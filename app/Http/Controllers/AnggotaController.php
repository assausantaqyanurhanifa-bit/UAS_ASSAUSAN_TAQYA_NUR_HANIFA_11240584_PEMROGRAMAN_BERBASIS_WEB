<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use Illuminate\Http\Request;

class AnggotaController extends Controller
{
    // 1. Menampilkan Tabel Anggota
    public function index(Request $request)
    {
        $search = $request->get('search');

        // Filter berdasarkan nama atau email anggota
        if ($search) {
            $anggotas = Anggota::where('nama', 'LIKE', "%$search%")
                               ->orWhere('email', 'LIKE', "%$search%")
                               ->paginate(10);
        } else {
            // ✅ PERBAIKAN: Ganti all() dengan paginate(10)
            $anggotas = Anggota::paginate(10);
        }

        return view('anggota.index', compact('anggotas', 'search'));
    }

    // 2. Menampilkan Form Tambah Anggota
    public function create()
    {
        return view('anggota.create');
    }

    // 3. Menyimpan Anggota Baru
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'alamat' => 'required',
            'no_hp' => 'required',
            'email' => 'required|email',
        ]);

        Anggota::create($request->all());
        return redirect()->route('anggota.index')->with('msg', 'Anggota baru berhasil terdaftar!');
    }

    // 4. Menampilkan Form Edit Anggota
    public function edit($id)
    {
        $anggota = Anggota::findOrFail($id);
        return view('anggota.edit', compact('anggota'));
    }

    // 5. Memperbarui Data Anggota
    public function update(Request $request, $id)
    {
        $anggota = Anggota::findOrFail($id);

        $request->validate([
            'nama' => 'required',
            'alamat' => 'required',
            'no_hp' => 'required',
            'email' => 'required|email',
        ]);

        $anggota->update($request->all());
        return redirect()->route('anggota.index')->with('msg', 'Data anggota berhasil diperbarui!');
    }

    // 6. Menghapus Anggota
    public function destroy($id)
    {
        $anggota = Anggota::findOrFail($id);
        $anggota->delete();
        return redirect()->route('anggota.index')->with('msg', 'Data anggota berhasil dihapus!');
    }
}