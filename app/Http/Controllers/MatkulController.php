<?php

namespace App\Http\Controllers;

use App\Models\Matkul;
use Illuminate\Http\Request;

class MatkulController extends Controller
{
    public function index(Request $request)
    {
        $matkuls = Matkul::latest()->get();
        $editMatkul = null;

        if ($request->filled('edit')) {
            $editMatkul = Matkul::find($request->query('edit'));
        }

        return view('matkuls.index', compact('matkuls', 'editMatkul'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode' => 'required|string|max:255|unique:matkuls,kode',
            'nama' => 'required|string|max:255',
            'jurusan' => 'required|string|max:255',
        ]);

        Matkul::create($validated);

        return redirect()->route('matkuls.index')->with('success', 'Data matkul berhasil ditambahkan.');
    }

    public function update(Request $request, Matkul $matkul)
    {
        $validated = $request->validate([
            'kode' => 'required|string|max:255|unique:matkuls,kode,' . $matkul->id,
            'nama' => 'required|string|max:255',
            'jurusan' => 'required|string|max:255',
        ]);

        $matkul->update($validated);

        return redirect()->route('matkuls.index')->with('success', 'Data matkul berhasil diperbarui.');
    }

    public function destroy(Matkul $matkul)
    {
        $matkul->delete();

        return redirect()->route('matkuls.index')->with('success', 'Data matkul berhasil dihapus.');
    }
}
