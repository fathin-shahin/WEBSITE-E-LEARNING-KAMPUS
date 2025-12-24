<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\MataKuliah;
use App\Models\Dosen;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Kelas::with(['mataKuliah', 'dosen.user', 'krs']);
        
        // Filter by Dosen
        if ($request->filled('dosen_id')) {
            $query->where('dosen_id', $request->dosen_id);
        }

        // Filter by Program Studi (via Mata Kuliah)
        if ($request->filled('program_studi')) {
            $query->whereHas('mataKuliah', function($q) use ($request) {
                $q->where('program_studi', $request->program_studi);
            });
        }
        
        $query->orderBy('tahun_akademik', 'desc')
              ->orderBy('semester', 'desc');
        
        // Pagination with per_page
        $perPage = $request->get('per_page', 10);
        $kelas = $query->paginate($perPage)->withQueryString();
        
        $dosen = Dosen::with('user')->get();
        $programStudi = \App\Models\ProgramStudi::all();

        return view('admin.kelas.index', compact('kelas', 'dosen', 'programStudi'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $mataKuliah = MataKuliah::orderBy('nama_mk')->get();
        $dosen = Dosen::with('user')->get();

        return view('admin.kelas.create', compact('mataKuliah', 'dosen'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'mata_kuliah_id' => 'required|exists:mata_kuliah,id',
            'dosen_id' => 'required|exists:dosen,id',
            'kode_kelas' => 'required|string|max:10',
            'tahun_akademik' => 'required|string|max:10',
            'semester' => 'required|in:ganjil,genap',
            'hari' => 'nullable|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu',
            'jam_mulai' => 'nullable|date_format:H:i',
            'jam_selesai' => 'nullable|date_format:H:i',
            'ruangan' => 'nullable|string|max:50',
            'kapasitas' => 'required|integer|min:1',
        ]);

        Kelas::create($validated);

        return redirect()->route('kelas.index')
            ->with('success', 'Kelas berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $kelas = Kelas::findOrFail($id);
        $mataKuliah = MataKuliah::orderBy('nama_mk')->get();
        $dosen = Dosen::with('user')->get();

        return view('admin.kelas.edit', compact('kelas', 'mataKuliah', 'dosen'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $kelas = Kelas::findOrFail($id);

        $validated = $request->validate([
            'mata_kuliah_id' => 'required|exists:mata_kuliah,id',
            'dosen_id' => 'required|exists:dosen,id',
            'kode_kelas' => 'required|string|max:10',
            'tahun_akademik' => 'required|string|max:10',
            'semester' => 'required|in:ganjil,genap',
            'hari' => 'nullable|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu',
            'jam_mulai' => 'nullable|date_format:H:i',
            'jam_selesai' => 'nullable|date_format:H:i',
            'ruangan' => 'nullable|string|max:50',
            'kapasitas' => 'required|integer|min:1',
        ]);

        $kelas->update($validated);

        return redirect()->route('kelas.index')
            ->with('success', 'Kelas berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $kelas = Kelas::findOrFail($id);
        $kelas->delete();

        return redirect()->route('kelas.index')
            ->with('success', 'Kelas berhasil dihapus.');
    }
}
