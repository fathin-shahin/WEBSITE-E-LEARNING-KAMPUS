<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fakultas;
use Illuminate\Http\Request;

class FakultasController extends Controller
{
    public function index()
    {
        $fakultas = Fakultas::withCount('programStudi')->latest()->paginate(10);
        return view('admin.fakultas.index', compact('fakultas'));
    }

    public function create()
    {
        return view('admin.fakultas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required|string|max:10|unique:fakultas',
            'nama' => 'required|string|max:255',
            'is_active' => 'boolean',
        ]);

        Fakultas::create($request->all());

        return redirect()->route('fakultas.index')
            ->with('success', 'Fakultas berhasil ditambahkan.');
    }

    public function edit(Fakultas $fakulta)
    {
        return view('admin.fakultas.edit', compact('fakulta'));
    }

    public function update(Request $request, Fakultas $fakulta)
    {
        $request->validate([
            'kode' => 'required|string|max:10|unique:fakultas,kode,' . $fakulta->id,
            'nama' => 'required|string|max:255',
            'is_active' => 'boolean',
        ]);

        $fakulta->update($request->all());

        return redirect()->route('fakultas.index')
            ->with('success', 'Fakultas berhasil diperbarui.');
    }

    public function destroy(Fakultas $fakulta)
    {
        try {
            $fakulta->delete();
            return redirect()->route('fakultas.index')
                ->with('success', 'Fakultas berhasil dihapus.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus fakultas. Mungkin masih ada program studi yang terkait.');
        }
    }
}
