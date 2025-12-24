<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MataKuliah;
use Illuminate\Http\Request;
use App\Exports\MataKuliahExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class MataKuliahController extends Controller
{
    public function index(Request $request)
    {
        $query = MataKuliah::query();
        
        // Filter by program studi
        if ($request->filled('program_studi')) {
            $query->where('program_studi', $request->program_studi);
        }
        
        // Search by Nama MK
        if ($request->filled('search_nama')) {
            $query->where('nama_mk', 'like', "%{$request->search_nama}%");
        }

        // Search by Kode MK
        if ($request->filled('search_kode')) {
            $query->where('kode_mk', 'like', "%{$request->search_kode}%");
        }
        
        // Pagination with per_page
        $perPage = $request->get('per_page', 10);
        $mataKuliah = $query->orderBy('kode_mk')->paginate($perPage)->withQueryString();
        $programStudi = \App\Models\ProgramStudi::all();
        
        return view('admin.mata-kuliah.index', compact('mataKuliah', 'programStudi'));
    }

    public function create()
    {
        $fakultas = \App\Models\Fakultas::active()->get();
        return view('admin.mata-kuliah.create', compact('fakultas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_mk' => 'required|string|max:20|unique:mata_kuliah,kode_mk',
            'nama_mk' => 'required|string|max:255',
            'sks' => 'required|integer|min:1|max:6',
            'semester' => 'required|integer|min:1|max:14',
            'program_studi' => 'required|string|max:255',
            'fakultas' => 'required|string|max:255',
            'jenis' => 'required|in:wajib,pilihan',
            'deskripsi' => 'nullable|string',
        ]);

        MataKuliah::create($validated);

        return redirect()->route('mata-kuliah.index')
            ->with('success', 'Mata kuliah berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(MataKuliah $mataKuliah)
    {
        return view('admin.mata-kuliah.edit', compact('mataKuliah'));
    }

    public function update(Request $request, MataKuliah $mataKuliah)
    {
        $validated = $request->validate([
            'kode_mk' => 'required|string|max:20|unique:mata_kuliah,kode_mk,' . $mataKuliah->id,
            'nama_mk' => 'required|string|max:255',
            'sks' => 'required|integer|min:1|max:6',
            'semester' => 'required|integer|min:1|max:14',
            'program_studi' => 'required|string|max:255',
            'fakultas' => 'required|string|max:255',
            'jenis' => 'required|in:wajib,pilihan',
            'deskripsi' => 'nullable|string',
        ]);

        $mataKuliah->update($validated);

        return redirect()->route('mata-kuliah.index')
            ->with('success', 'Mata kuliah berhasil diperbarui.');
    }

    public function destroy(MataKuliah $mataKuliah)
    {
        $mataKuliah->delete();

        return redirect()->route('mata-kuliah.index')
            ->with('success', 'Mata kuliah berhasil dihapus.');
    }

    public function exportExcel()
    {
        return Excel::download(new MataKuliahExport, 'mata-kuliah-' . date('Y-m-d') . '.xlsx');
    }

    public function exportPdf()
    {
        $mataKuliah = MataKuliah::orderBy('kode_mk')->get();
        $pdf = Pdf::loadView('admin.mata-kuliah.pdf-template', compact('mataKuliah'))
            ->setPaper('a4', 'landscape');
        
        return $pdf->download('mata-kuliah-' . date('Y-m-d') . '.pdf');
    }
}
