<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use App\Models\User;
use App\Models\Dosen;
use App\Models\MahasiswaHealthRecord;
use App\Models\MahasiswaIpkHistory;
use App\Models\MahasiswaMedicalHistory;
use App\Models\Fakultas;
use App\Models\ProgramStudi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class MahasiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Mahasiswa::with(['user', 'dosenWali.user']);

        // Search
        // Search by Nama
        if ($request->filled('search_nama')) {
            $search = $request->search_nama;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        // Search by NIM
        if ($request->filled('search_nim')) {
            $query->where('nim', 'like', "%{$request->search_nim}%");
        }

        // Filter: Program Studi
        if ($request->filled('program_studi_id')) {
            $query->where('program_studi_id', $request->program_studi_id);
        }

        // Filter: Status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Pagination size
        $perPage = $request->input('per_page', 10);
        $mahasiswa = $query->paginate($perPage);
        $programStudi = ProgramStudi::all();
        
        return view('admin.mahasiswa.index', compact('mahasiswa', 'programStudi'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $dosen = Dosen::with('user')->get();
        $fakultas = Fakultas::active()->get();
        // Don't fetch all programs initially, they will be fetched via AJAX based on selected faculty
        $programStudi = collect([]); 
        return view('admin.mahasiswa.create', compact('dosen', 'fakultas', 'programStudi'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'nim' => 'required|string|unique:mahasiswa',
            'program_studi_id' => 'required|exists:program_studi,id',
            'fakultas_id' => 'required|exists:fakultas,id',
            'angkatan' => 'required|integer|min:2000|max:' . (date('Y') + 1),
            'status' => 'required|in:Aktif,Cuti,Lulus,Drop Out,Non-Aktif',
            'tanggal_masuk' => 'required|date',
            'dosen_wali_id' => 'nullable|exists:dosen,id',
            'jenis_kelamin' => 'required|in:L,P',
            'telepon_orang_tua' => 'nullable|string',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required|string|max:500',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'file_ijazah' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        try {
            DB::beginTransaction();

            // Handle Avatar Upload
            $avatarPath = null;
            if ($request->hasFile('avatar')) {
                $avatarPath = $request->file('avatar')->store('avatars', 'public');
            }

            // Handle Ijazah Upload
            $ijazahPath = null;
            if ($request->hasFile('file_ijazah')) {
                $file = $request->file('file_ijazah');
                $filename = time() . '_' . $file->getClientOriginalName();
                $ijazahPath = $file->storeAs('ijazah', $filename, 'public');
            }

            // Create User
            $user = User::create([
                'username' => $request->nim, // Use NIM as username
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'mahasiswa',
                'is_active' => true,
                'avatar' => $avatarPath,
            ]);

            // Create Mahasiswa
            Mahasiswa::create([
                'user_id' => $user->id,
                'nim' => $request->nim,
                'program_studi_id' => $request->program_studi_id,
                'fakultas_id' => $request->fakultas_id,
                'angkatan' => $request->angkatan,
                'status' => $request->status,
                'tanggal_masuk' => $request->tanggal_masuk,
                'dosen_wali_id' => $request->dosen_wali_id,
                'jenis_kelamin' => $request->jenis_kelamin,
                'telepon_orang_tua' => $request->telepon_orang_tua,
                'tempat_lahir' => $request->tempat_lahir,
                'tanggal_lahir' => $request->tanggal_lahir,
                'alamat' => $request->alamat,
                'file_ijazah' => $ijazahPath,
            ]);

            DB::commit();

            return redirect()->route('mahasiswa.index')->with('success', 'Mahasiswa berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Terjadi kesalahan saat menambahkan data: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $mahasiswa = Mahasiswa::with(['user', 'healthRecord', 'ipkHistory', 'medicalHistory'])->findOrFail($id);
        $dosen = Dosen::with('user')->get();
        $fakultas = Fakultas::active()->get();
        $programStudi = ProgramStudi::active()->where('fakultas_id', $mahasiswa->fakultas_id)->get();
        return view('admin.mahasiswa.edit', compact('mahasiswa', 'dosen', 'fakultas', 'programStudi'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($mahasiswa->user_id)],
            'password' => 'nullable|string|min:8|confirmed',
            'nim' => ['required', 'string', Rule::unique('mahasiswa')->ignore($mahasiswa->id)],
            'program_studi_id' => 'required|exists:program_studi,id',
            'fakultas_id' => 'required|exists:fakultas,id',
            'angkatan' => 'required|integer',
            'status' => 'required|in:Aktif,Cuti,Lulus,Drop Out,Non-Aktif',
            'tanggal_masuk' => 'required|date',
            'dosen_wali_id' => 'nullable|exists:dosen,id',
            'jenis_kelamin' => 'required|in:L,P',
            'telepon_orang_tua' => 'nullable|string',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required|string|max:500',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'file_ijazah' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        try {
            DB::beginTransaction();

            // Update User
            $userData = [
                'name' => $request->name,
                'email' => $request->email,
                'username' => $request->nim,
            ];

            if ($request->filled('password')) {
                $userData['password'] = Hash::make($request->password);
            }

            if ($request->hasFile('avatar')) {
                // Delete old avatar if exists
                if ($mahasiswa->user->avatar) {
                    Storage::disk('public')->delete($mahasiswa->user->avatar);
                }
                $userData['avatar'] = $request->file('avatar')->store('avatars', 'public');
            }

            $mahasiswa->user->update($userData);

            // Update Mahasiswa
            $mahasiswaData = [
                'nim' => $request->nim,
                'program_studi_id' => $request->program_studi_id,
                'fakultas_id' => $request->fakultas_id,
                'angkatan' => $request->angkatan,
                'status' => $request->status,
                'tanggal_masuk' => $request->tanggal_masuk,
                'dosen_wali_id' => $request->dosen_wali_id,
                'jenis_kelamin' => $request->jenis_kelamin,
                'telepon_orang_tua' => $request->telepon_orang_tua,
                'tempat_lahir' => $request->tempat_lahir,
                'tanggal_lahir' => $request->tanggal_lahir,
                'alamat' => $request->alamat,
            ];

            if ($request->hasFile('file_ijazah')) {
                // Delete old ijazah if exists
                if ($mahasiswa->file_ijazah) {
                    if (Storage::disk('public')->exists($mahasiswa->file_ijazah)) {
                        Storage::disk('public')->delete($mahasiswa->file_ijazah);
                    }
                }
                $file = $request->file('file_ijazah');
                $filename = time() . '_' . $file->getClientOriginalName();
                $mahasiswaData['file_ijazah'] = $file->storeAs('ijazah', $filename, 'public');
            }

            $mahasiswa->update($mahasiswaData);

            DB::commit();

            return redirect()->route('mahasiswa.index')
                ->with('success', 'Data mahasiswa berhasil diperbarui.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            DB::beginTransaction();
            
            $mahasiswa = Mahasiswa::findOrFail($id);
            $user = $mahasiswa->user;
            
            $mahasiswa->delete();
            $user->delete();
            
            DB::commit();
            
            return redirect()->route('mahasiswa.index')
                ->with('success', 'Mahasiswa berhasil dihapus.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }

    /**
     * Update or Create Health Record
     */
    public function updateHealthRecord(Request $request, string $id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        
        $validated = $request->validate([
            'golongan_darah' => 'nullable|in:A,B,AB,O',
            'rhesus' => 'nullable|in:+,-',
            'tinggi_badan' => 'nullable|integer',
            'berat_badan' => 'nullable|numeric',
            'alergi' => 'nullable|string',
            'kontak_darurat_nama' => 'required|string',
            'kontak_darurat_hubungan' => 'required|string',
            'kontak_darurat_telepon' => 'required|string',
        ]);

        $mahasiswa->healthRecord()->updateOrCreate(
            ['mahasiswa_id' => $mahasiswa->id],
            $validated
        );

        return back()->with('success', 'Data kesehatan berhasil diperbarui.');
    }

    /**
     * Store IPK History
     */
    public function storeIpk(Request $request, string $id)
    {
        $validated = $request->validate([
            'semester' => 'required|integer',
            'tahun_akademik' => 'required|string',
            'ips' => 'required|numeric|min:0|max:4',
            'ipk' => 'required|numeric|min:0|max:4',
            'sks_semester' => 'required|integer',
            'sks_kumulatif' => 'required|integer',
            'sks_lulus' => 'required|integer',
        ]);

        $mahasiswa = Mahasiswa::findOrFail($id);
        $mahasiswa->ipkHistory()->create($validated);

        return back()->with('success', 'Riwayat IPK berhasil ditambahkan.');
    }

    /**
     * Store Medical History
     */
    public function storeMedical(Request $request, string $id)
    {
        $validated = $request->validate([
            'jenis_penyakit' => 'required|string',
            'tanggal_diagnosa' => 'required|date',
            'keterangan' => 'nullable|string',
            'status' => 'required|in:sembuh,dalam_perawatan,kronis',
            'dokter_penanganan' => 'nullable|string',
            'rumah_sakit' => 'nullable|string',
        ]);

        $mahasiswa = Mahasiswa::findOrFail($id);
        $mahasiswa->medicalHistory()->create($validated);

        return back()->with('success', 'Riwayat penyakit berhasil ditambahkan.');
    }

    /**
     * Destroy IPK History
     */
    public function destroyIpk(string $id)
    {
        $ipk = MahasiswaIpkHistory::findOrFail($id);
        $ipk->delete();
        return back()->with('success', 'Riwayat IPK berhasil dihapus.');
    }

    /**
     * Destroy Medical History
     */
    public function destroyMedical(string $id)
    {
        $medical = MahasiswaMedicalHistory::findOrFail($id);
        $medical->delete();
        return back()->with('success', 'Riwayat penyakit berhasil dihapus.');
    }

    public function downloadIjazah($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        
        if (!$mahasiswa->file_ijazah || !Storage::disk('public')->exists($mahasiswa->file_ijazah)) {
            return back()->with('error', 'File ijazah tidak ditemukan.');
        }

        return Storage::disk('public')->download($mahasiswa->file_ijazah);
    }

    public function deleteIjazah($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);

        if ($mahasiswa->file_ijazah) {
            if (Storage::disk('public')->exists($mahasiswa->file_ijazah)) {
                Storage::disk('public')->delete($mahasiswa->file_ijazah);
            }
            $mahasiswa->update(['file_ijazah' => null]);
            return back()->with('success', 'File ijazah berhasil dihapus.');
        }

        return back()->with('error', 'File ijazah tidak ditemukan.');
    }

    public function exportExcel() 
    {
        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\MahasiswaExport, 'mahasiswa.xlsx');
    }

    public function exportPdf()
    {
        $mahasiswa = Mahasiswa::with('user')->get();
        $date = date('d-m-Y H:i:s');
        
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.mahasiswa.pdf', compact('mahasiswa', 'date'));
        $pdf->setPaper('a4', 'landscape');
        
        return $pdf->download('laporan-mahasiswa.pdf');
    }
}
