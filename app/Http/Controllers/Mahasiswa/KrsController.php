<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Krs;
use App\Models\Kelas;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KrsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        
        $mahasiswa = $user->mahasiswa;
        
        if (!$mahasiswa) {
            return redirect()->back()->with('error', 'Data mahasiswa tidak ditemukan. Silakan hubungi administrator.');
        }

        $krs = Krs::with(['kelas.mataKuliah', 'kelas.dosen.user'])
            ->where('mahasiswa_id', $mahasiswa->id)
            ->orderBy('tahun_akademik', 'desc')
            ->orderBy('semester', 'desc')
            ->get();

        // Calculate total SKS
        $totalSks = $krs->sum(function ($k) {
            return $k->kelas->mataKuliah->sks;
        });

        return view('mahasiswa.krs.index', compact('krs', 'mahasiswa', 'totalSks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = Auth::user();
        $mahasiswa = $user->mahasiswa;

        if (!$mahasiswa) {
            return redirect()->back()->with('error', 'Data mahasiswa tidak ditemukan.');
        }

        // Get already enrolled class IDs for this mahasiswa
        $enrolledKelasIds = Krs::where('mahasiswa_id', $mahasiswa->id)
            ->pluck('kelas_id')
            ->toArray();

        // Get all available classes (no filtering by program_studi)
        $kelas = Kelas::with(['mataKuliah', 'dosen.user', 'krs'])
            ->whereNotIn('id', $enrolledKelasIds)
            ->orderBy('tahun_akademik', 'desc')
            ->orderBy('semester', 'desc')
            ->get();

        return view('mahasiswa.krs.create', compact('kelas', 'mahasiswa'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kelas_ids' => 'required|array',
            'kelas_ids.*' => 'exists:kelas,id',
        ]);

        $user = Auth::user();
        $mahasiswa = $user->mahasiswa;

        if (!$mahasiswa) {
            return back()->with('error', 'Data mahasiswa tidak ditemukan.');
        }

        $successCount = 0;
        $alreadyTakenCount = 0;

        foreach ($request->kelas_ids as $kelasId) {
            $kelas = Kelas::findOrFail($kelasId);

            // Check if already taken
            $exists = Krs::where('mahasiswa_id', $mahasiswa->id)
                ->where('kelas_id', $kelas->id)
                ->where('tahun_akademik', $kelas->tahun_akademik)
                ->where('semester', $kelas->semester)
                ->exists();

            if ($exists) {
                $alreadyTakenCount++;
                continue;
            }

            // Create KRS
            Krs::create([
                'mahasiswa_id' => $mahasiswa->id,
                'kelas_id' => $kelas->id,
                'tahun_akademik' => $kelas->tahun_akademik,
                'semester' => $kelas->semester,
                'status' => 'draft',
                'tanggal_pengambilan' => now(),
            ]);

            $successCount++;
        }

        if ($successCount > 0) {
            return redirect()->route('mahasiswa.krs.index')->with('success', "$successCount mata kuliah berhasil ditambahkan ke KRS.");
        } 
        
        if ($alreadyTakenCount > 0) {
            return back()->with('error', 'Semua mata kuliah yang dipilih sudah ada di KRS Anda.');
        }

        return back()->with('error', 'Tidak ada mata kuliah yang dipilih.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $krs = Krs::findOrFail($id);
        
        // Authorization check: ensure KRS belongs to current student
        if ($krs->mahasiswa_id !== Auth::user()->mahasiswa->id) {
            abort(403, 'Unauthorized action.');
        }

        $krs->delete();

        return redirect()->route('mahasiswa.krs.index')->with('success', 'Mata kuliah berhasil dihapus dari KRS.');
    }
}
