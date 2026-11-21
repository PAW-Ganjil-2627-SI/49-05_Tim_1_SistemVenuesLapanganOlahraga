<?php

namespace App\Http\Controllers;

use App\Models\Peralatan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PeralatanController extends Controller
{
    public function index()
    {
        $peralatan = Peralatan::orderBy('id')->get();
        return view('peralatan.index', compact('peralatan'));
    }

    public function create()
    {
        return view('peralatan.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_alat'  => 'required|max:100',
            'kategori'   => ['required', Rule::in(Peralatan::KATEGORI)],
            'tarif_sewa' => 'required|integer|min:0',
        ]);

        Peralatan::create($data);

        return redirect()->route('peralatan.index')
            ->with('success', 'Peralatan berhasil ditambahkan.');
    }

    public function edit(Peralatan $peralatan)
    {
        return view('peralatan.edit', compact('peralatan'));
    }

    public function update(Request $request, Peralatan $peralatan)
    {
    $aturan = [
        'nama_alat' => 'required|max:100',
        'kategori'  => ['required', Rule::in(Peralatan::KATEGORI)],
    ];
    
    if ($request->user()->can('ubahTarif', $peralatan)) {
        $aturan['tarif_sewa'] = 'required|integer|min:0';
    }

    $data = $request->validate($aturan);
    $peralatan->update($data);

    return redirect()->route('peralatan.index')
        ->with('success', 'Peralatan berhasil diperbarui.');
    }

    public function destroy(Peralatan $peralatan)
    {
        $peralatan->delete();

        return redirect()->route('peralatan.index')
            ->with('success', 'Peralatan berhasil dihapus.');
    }
}