<?php

namespace App\Http\Controllers;

use App\Models\Profil;
use Illuminate\Http\Request;

class ProfilController extends Controller
{
    public function index()
    {
        $profils = Profil::all();
        return view('admin.profil.index', compact('profils'));
    }

    public function create()
    {
        return view('admin.profil.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_perusahaan' => 'required',
            'deskripsi' => 'required',
            'alamat' => 'required',
            'telepon' => 'required',
            'jam_buka' => 'required',
        ]);

        Profil::create($request->all());

        return redirect()->route('admin.profil.index')->with('success', 'Profil perusahaan berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $profil = Profil::findOrFail($id);
        return view('admin.profil.edit', compact('profil'));
    }

    public function update(Request $request, $id)
    {
        $profil = Profil::findOrFail($id);

        $request->validate([
            'nama_perusahaan' => 'required',
            'deskripsi' => 'required',
            'alamat' => 'required',
            'telepon' => 'required',
            'jam_buka' => 'required',
        ]);

        $profil->update($request->all());

        return redirect()->route('admin.profil.index')->with('success', 'Profil perusahaan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Profil::findOrFail($id)->delete();
        return redirect()->route('admin.profil.index')->with('success', 'Profil perusahaan berhasil dihapus!');
    }
}
