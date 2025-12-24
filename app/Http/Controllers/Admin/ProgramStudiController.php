<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProgramStudi;
use App\Models\Fakultas;
use Illuminate\Http\Request;

class ProgramStudiController extends Controller
{
    public function index(Request $request)
    {
        $query = ProgramStudi::with('fakultas');

        if ($request->filled('fakultas_id')) {
            $query->where('fakultas_id', $request->fakultas_id);
        }

        $programStudi = $query->latest()->paginate(10);
        $fakultas = Fakultas::active()->get();
        
        return view('admin.program-studi.index', compact('programStudi', 'fakultas'));
    }

    public function create()
    {
        $fakultas = Fakultas::active()->get();
        return view('admin.program-studi.create', compact('fakultas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'fakultas_id' => 'required|exists:fakultas,id',
            'kode' => 'required|string|max:10|unique:program_studi',
            'nama' => 'required|string|max:255',
            'jenjang' => 'required|in:D3,D4,S1,S2,S3',
            'is_active' => 'boolean',
        ]);

        ProgramStudi::create($request->all());

        return redirect()->route('program-studi.index')
            ->with('success', 'Program Studi berhasil ditambahkan.');
    }

    public function edit(ProgramStudi $programStudi)
    {
        $fakultas = Fakultas::active()->get();
        return view('admin.program-studi.edit', compact('programStudi', 'fakultas'));
    }

    public function update(Request $request, ProgramStudi $programStudi)
    {
        $request->validate([
            'fakultas_id' => 'required|exists:fakultas,id',
            'kode' => 'required|string|max:10|unique:program_studi,kode,' . $programStudi->id,
            'nama' => 'required|string|max:255',
            'jenjang' => 'required|in:D3,D4,S1,S2,S3',
            'is_active' => 'boolean',
        ]);

        $programStudi->update($request->all());

        return redirect()->route('program-studi.index')
            ->with('success', 'Program Studi berhasil diperbarui.');
    }

    public function destroy(ProgramStudi $programStudi)
    {
        try {
            $programStudi->delete();
            return redirect()->route('program-studi.index')
                ->with('success', 'Program Studi berhasil dihapus.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus program studi.');
        }
    }
}
