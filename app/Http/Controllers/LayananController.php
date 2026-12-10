<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    public function index()
    {
        $layanans = Layanan::all();
        return view('layanan', compact('layanans'));
    }

    public function adminIndex()
    {
        $layanans = Layanan::all();
        return view('admin.layanan.index', compact('layanans'));
    }

    public function create()
    {
        return view('admin.layanan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_layanan' => 'required',
            'kategori' => 'required',
            'harga' => 'required|numeric',
            'satuan' => 'required',
            'estimasi_waktu' => 'required',
            'deskripsi' => 'required',
            'gambar' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $namaFile = time() . '_' . $request->file('gambar')->getClientOriginalName();
        $request->file('gambar')->move(public_path('images'), $namaFile);

        Layanan::create([
            'nama_layanan' => $request->nama_layanan,
            'kategori' => $request->kategori,
            'harga' => $request->harga,
            'satuan' => $request->satuan,
            'estimasi_waktu' => $request->estimasi_waktu,
            'deskripsi' => $request->deskripsi,
            'gambar' => 'images/' . $namaFile,
        ]);

        return redirect()->route('admin.layanan.index')->with('success', 'Data layanan berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $layanan = Layanan::findOrFail($id);
        return view('admin.layanan.edit', compact('layanan'));
    }

    public function update(Request $request, $id)
    {
        $layanan = Layanan::findOrFail($id);

        $request->validate([
            'nama_layanan' => 'required',
            'kategori' => 'required',
            'harga' => 'required|numeric',
            'satuan' => 'required',
            'estimasi_waktu' => 'required',
            'deskripsi' => 'required',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->only(['nama_layanan', 'kategori', 'harga', 'satuan', 'estimasi_waktu', 'deskripsi']);

        if ($request->hasFile('gambar')) {
            $namaFile = time() . '_' . $request->file('gambar')->getClientOriginalName();
            $request->file('gambar')->move(public_path('images'), $namaFile);
            $data['gambar'] = 'images/' . $namaFile;
        }

        $layanan->update($data);

        return redirect()->route('admin.layanan.index')->with('success', 'Data layanan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $layanan = Layanan::findOrFail($id);
        $layanan->delete();

        return redirect()->route('admin.layanan.index')->with('success', 'Data layanan berhasil dihapus!');
    }

    public function cetakPdf()
    {
        $layanans = Layanan::all();
        $pdf = Pdf::loadView('admin.layanan.pdf', compact('layanans'));
        return $pdf->stream('laporan-layanan-woodley-wash.pdf');
    }
}
