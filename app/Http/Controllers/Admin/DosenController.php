<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Dosen;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

use App\Models\Fakultas;
use App\Models\ProgramStudi;

class DosenController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Dosen::with(['user', 'fakultas', 'programStudi']);

        // Search by Nama
        if ($request->filled('search_nama')) {
            $search = $request->search_nama;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        // Search by NIDN
        if ($request->filled('search_nidn')) {
            $query->where('nidn', 'like', "%{$request->search_nidn}%");
        }

        // Filter: Prodi
        if ($request->filled('program_studi_id')) {
            $query->where('program_studi_id', $request->program_studi_id);
        }

        $perPage = $request->input('per_page', 10);
        $dosen = $query->paginate($perPage);
        $programStudi = ProgramStudi::all();

        return view('admin.dosen.index', compact('dosen', 'programStudi'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $fakultas = Fakultas::active()->get();
        $programStudi = collect([]);
        return view('admin.dosen.create', compact('fakultas', 'programStudi'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            // User Data
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            
            // Dosen Data
            'nidn' => ['required', 'string', 'max:20', 'unique:dosen'],
            'nip' => ['nullable', 'string', 'max:20', 'unique:dosen'],
            'program_studi_id' => ['required', 'exists:program_studi,id'],
            'fakultas_id' => ['required', 'exists:fakultas,id'],
            'alamat' => ['nullable', 'string'],
            'jabatan_akademik' => ['nullable', 'in:Asisten Ahli,Lektor,Lektor Kepala,Profesor'],
            'status_kepegawaian' => ['required', 'in:PNS,Dosen Tetap,Dosen Tidak Tetap,Dosen Luar Biasa'],
            'pendidikan_terakhir' => ['required', 'in:S2,S3'],
            'universitas_pendidikan' => ['required', 'string'],
            'bidang_keahlian' => ['required', 'string'],
            'tanggal_mulai_mengajar' => ['required', 'date'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        try {
            DB::beginTransaction();

            // Handle Avatar Upload
            $avatarPath = null;
            if ($request->hasFile('avatar')) {
                $avatarPath = $request->file('avatar')->store('avatars', 'public');
            }

            // Create User
            $user = User::create([
                'username' => $request->nidn, // Use NIDN as username
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'dosen',
                'is_active' => true,
                'avatar' => $avatarPath,
            ]);

            // Create Dosen
            Dosen::create([
                'user_id' => $user->id,
                'nidn' => $request->nidn,
                'nip' => $request->nip,
                'program_studi_id' => $request->program_studi_id,
                'fakultas_id' => $request->fakultas_id,
                'alamat' => $request->alamat,
                'jabatan_akademik' => $request->jabatan_akademik,
                'status_kepegawaian' => $request->status_kepegawaian,
                'pendidikan_terakhir' => $request->pendidikan_terakhir,
                'universitas_pendidikan' => $request->universitas_pendidikan,
                'bidang_keahlian' => $request->bidang_keahlian,
                'tanggal_mulai_mengajar' => $request->tanggal_mulai_mengajar,
                'jenis_kelamin' => $request->jenis_kelamin,
            ]);

            DB::commit();

            return redirect()->route('dosen.index')->with('success', 'Data Dosen berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menambahkan data dosen: ' . $e->getMessage())->withInput();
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
        $dosen = Dosen::with('user')->findOrFail($id);
        $fakultas = Fakultas::active()->get();
        $programStudi = ProgramStudi::active()->where('fakultas_id', $dosen->fakultas_id)->get();
        return view('admin.dosen.edit', compact('dosen', 'fakultas', 'programStudi'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $dosen = Dosen::findOrFail($id);
        
        $request->validate([
            // User Data
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($dosen->user_id)],
            
            // Dosen Data
            'nidn' => ['required', 'string', 'max:20', Rule::unique('dosen')->ignore($dosen->id)],
            'nip' => ['nullable', 'string', 'max:20', Rule::unique('dosen')->ignore($dosen->id)],
            'program_studi_id' => ['required', 'exists:program_studi,id'],
            'fakultas_id' => ['required', 'exists:fakultas,id'],
            'alamat' => ['nullable', 'string'],
            'jabatan_akademik' => ['nullable', 'in:Asisten Ahli,Lektor,Lektor Kepala,Profesor'],
            'status_kepegawaian' => ['required', 'in:PNS,Dosen Tetap,Dosen Tidak Tetap,Dosen Luar Biasa'],
            'pendidikan_terakhir' => ['required', 'in:S2,S3'],
            'universitas_pendidikan' => ['required', 'string'],
            'bidang_keahlian' => ['required', 'string'],
            'tanggal_mulai_mengajar' => ['required', 'date'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        try {
            DB::beginTransaction();

            // Update User
            $dosen->user->update([
                'name' => $request->name,
                'email' => $request->email,
            ]);

            // Update Password only if filled
            if ($request->filled('password')) {
                $request->validate([
                    'password' => ['min:8', 'confirmed'],
                ]);
                $dosen->user->update([
                    'password' => Hash::make($request->password),
                ]);
            }

            if ($request->hasFile('avatar')) {
                // Delete old avatar if exists
                if ($dosen->user->avatar) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($dosen->user->avatar);
                }
                $avatarPath = $request->file('avatar')->store('avatars', 'public');
                $dosen->user->update(['avatar' => $avatarPath]);
            }

            // Update Dosen
            $dosen->update([
                'nidn' => $request->nidn,
                'nip' => $request->nip,
                'program_studi_id' => $request->program_studi_id,
                'fakultas_id' => $request->fakultas_id,
                'alamat' => $request->alamat,
                'jabatan_akademik' => $request->jabatan_akademik,
                'status_kepegawaian' => $request->status_kepegawaian,
                'pendidikan_terakhir' => $request->pendidikan_terakhir,
                'universitas_pendidikan' => $request->universitas_pendidikan,
                'bidang_keahlian' => $request->bidang_keahlian,
                'tanggal_mulai_mengajar' => $request->tanggal_mulai_mengajar,
                'jenis_kelamin' => $request->jenis_kelamin,
            ]);

            DB::commit();

            return redirect()->route('dosen.index')->with('success', 'Data Dosen berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memperbarui data dosen: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $dosen = Dosen::findOrFail($id);
            // Delete User (Cascade deletion or manual)
            // Since Dosen belongsTo User, and migration has cascade on delete?
            // The migration for dosen table: $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            // Wait, usually it's the other way round or we delete the parent (User).
            // If we delete User, Dosen is deleted via cascade.
            
            $user = $dosen->user;
            $user->delete(); // This should cascade delete the Dosen record

            return redirect()->route('dosen.index')->with('success', 'Data Dosen berhasil dihapus.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus data dosen: ' . $e->getMessage());
        }
    }

    public function exportExcel() 
    {
        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\DosenExport, 'dosen.xlsx');
    }

    public function exportPdf()
    {
        $dosen = Dosen::with('user')->get();
        $date = date('d-m-Y H:i:s');
        
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.dosen.pdf', compact('dosen', 'date'));
        $pdf->setPaper('a4', 'landscape');
        
        return $pdf->download('laporan-dosen.pdf');
    }
}
