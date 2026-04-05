<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\TeamMember;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use App\Mail\TeamRegisteredMail;

class TeamController extends Controller
{

    
    public function index()
    {
        $teams = Team::where('user_id', Auth::id())->get();
        return view('team.index', compact('teams'));
    }

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function create()
    {
        $team = Auth::user()->team;

        // Allow access if user has no team or team is rejected
        if (!$team || $team->status === 'rejected' || $team->status === 'pending') {
            return view('team.create', compact('team'));
        }

        // For other statuses (like 'approved'), redirect with a message
        return redirect()->route('dashboard')->with('error', 'Tim Anda tidak dapat diubah saat ini.');
    }
    

    public function store(Request $request)
    {
        
        // Cek apakah user sudah punya tim
        if (Auth::user()->hasTeam()) {
            return redirect()->route('dashboard')->with('error', 'Anda sudah mendaftarkan tim!');
        }

        $request->validate([
            'school_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'leader_email'  => 'nullable|email',
            'mentor_name' => 'required|string|max:255',
            'mentor_phone' => 'required|string|max:20',
            'level' => 'required|in:PMR Mula,PMR Madya,PMR Wira,KSR',
            
            // Validasi anggota tim             
            'members.*.name' => 'required|string|max:255',
            'members.*.competition' => 'required|string|max:100',
            'members.*.student_id' => 'nullable|string|max:50',
            'members.*.birth_date' => 'nullable|date|before:today',
            'members.*.gender' => 'required|in:L,P',
            
            // Validasi dokumen
            'surat_tugas' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'kta_idcard' => 'required|file|mimes:zip,ZIP,RAR,rar,7z|max:10240',
            'foto_peserta' => 'required|file|mimes:zip,ZIP,RAR,rar,7z|max:20480',
            'data_anggota' => 'required|file|mimes:pdf,doc,docx,xls,xlsx|max:5120',
            'bukti_pembayaran' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ], [
            'school_name.required' => 'Nama sekolah harus diisi',
            'email.required' => 'Email tim harus diisi',
            'mentor_name.required' => 'Nama pendamping harus diisi',
            'mentor_phone.required' => 'No WA pendamping harus diisi',
            'level.required' => 'Tingkatan harus dipilih',
            
            'members.*.name.required' => 'Nama anggota harus diisi',
            'members.*.gender.required' => 'Jenis kelamin harus dipilih',
            
            'surat_tugas.required' => 'Surat tugas harus diupload',
            'kta_idcard.required' => 'KTA/ID Card SIAMO harus diupload',
            'foto_peserta.required' => 'Foto peserta harus diupload',
            'data_anggota.required' => 'Data anggota harus diupload',
            'bukti_pembayaran.required' => 'Bukti pembayaran harus diupload',
            
            '*.mimes' => 'Format file tidak sesuai',
            '*.max' => 'Ukuran file terlalu besar',
        ]);
        
        DB::beginTransaction();
        
        
        try {
            // Simpan data tim
            $team = Team::create([
                'user_id' => Auth::id(),
                'school_name' => $request->school_name,
                'email' => $request->email,
                'mentor_name' => $request->mentor_name,
                'mentor_phone' => $request->mentor_phone,
                'level' => $request->level,
                'leader_email' => $request->leader_email ?? Auth::user()->email,
                'group_number' => (Team::max('group_number') ?? 0) + 1,
                'member_count' => count($request->members ?? []),
                'status' => 'pending',
            ]);
            // 2) Buat konten untuk QR (contoh: URL check-in)
            // 3) Generate PNG (binary) & simpan di storage/public/qrcodes
            
             // 4) Simpan path ke DB
            
            $targetEmail = $team->leader_email ?? (Auth::user()->email ?? null);
            if ($targetEmail) {
        // kirimkan juga base64 (untuk embed inline di email)
      Mail::to($targetEmail)->send(new TeamRegisteredMail($team));
            } else {
    \Log::error("Gagal kirim email: tidak ada alamat email untuk team ID {$team->id}");
}

            
            // Simpan anggota tim
            if ($request->has('members')) {
                foreach ($request->members as $memberData) {
                    if (!empty($memberData['name'])) {
                        TeamMember::create([
                            'team_id' => $team->id,
                            'name' => $memberData['name'],
                            'competition' => $memberData['competition'],
                            'student_id' => $memberData['student_id'] ?? null,
                            'birth_date' => $memberData['birth_date'] ?? null,
                            'gender' => $memberData['gender'],
                        ]);
                    }
                }
            }

            // Upload dan simpan dokumen
            $documents = [
                'surat_tugas' => 'Surat Tugas',
                'kta_idcard' => 'KTA/ID Card SIAMO',
                'foto_peserta' => 'Foto Peserta',
                'data_anggota' => 'Data Anggota',
                'bukti_pembayaran' => 'Bukti Pembayaran'
            ];

            foreach ($documents as $key => $label) {
                if ($request->hasFile($key)) {
                    $file = $request->file($key);
                    $fileName = time() . '_' . $key . '_' . $team->id . '.' . $file->getClientOriginalExtension();
                    $filePath = $file->storeAs('documents', $fileName, 'public');

                    Document::create([
                        'team_id' => $team->id,
                        'type' => $key,
                        'original_name' => $file->getClientOriginalName(),
                        'file_path' => $filePath,
                        'file_size' => $file->getSize(),
                        'mime_type' => $file->getMimeType(),
                    ]);
                }
            }
         
            DB::commit();

            return redirect()->route('dashboard')->with('success', 
                'Tim berhasil didaftarkan! Mohon tunggu verifikasi dari admin.');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()])->withInput();
        }
    }

   public function show()
{
    $team = Auth::user()->team;
    
    if (!$team) {
        return redirect()->route('team.create');
    }

    $team->load(['members', 'documents']);

    // Hitung nomor kelompok dinamis (berdasarkan urutan daftar)
    $teams = \App\Models\Team::orderBy('created_at', 'asc')->get();

    $groupNumber = $teams->search(function ($t) use ($team) {
        return $t->id === $team->id;
    }) + 1;

    return view('team.show', compact('team', 'groupNumber'));
}

    public function update(Request $request)
    {
        $team = Auth::user()->team;
        
        if (!$team || $team->status === 'approved') {
            return redirect()->route('dashboard')->with('error', 'Tim tidak dapat diupdate.');
        }

        // Validasi sama seperti store tapi beberapa field optional jika sudah ada dokumen
        $rules = [
            'school_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'mentor_name' => 'required|string|max:255',
            'mentor_phone' => 'required|string|max:20',
            'level' => 'required|in:PMR Mula,PMR Madya,PMR Wira,KSR',
            
            'members.*.name' => 'required|string|max:255',
            'members.*.competition' => 'required|string|max:100',
            'members.*.student_id' => 'nullable|string|max:50',
            'members.*.birth_date' => 'nullable|date|before:today',
            'members.*.gender' => 'required|in:L,P',
        ];

        // Tambahkan validasi dokumen hanya jika diupload ulang
        $documentTypes = ['surat_tugas', 'kta_idcard', 'foto_peserta', 'data_anggota', 'bukti_pembayaran'];
        foreach ($documentTypes as $type) {
            if ($request->hasFile($type)) {
                $rules[$type] = 'file|mimes:' . $this->getAllowedMimes($type) . '|max:' . $this->getMaxSize($type);
            }
        }

        $request->validate($rules);

        DB::beginTransaction();
        
        try {
            // Update data tim
            $team->update([
                'school_name' => $request->school_name,
                'email' => $request->email,
                'mentor_name' => $request->mentor_name,
                'mentor_phone' => $request->mentor_phone,
                'level' => $request->level,
                'member_count' => count($request->members ?? []),
                'status' => 'pending', // Reset ke pending setelah update
            ]);

            // Update anggota tim
            $team->members()->delete(); // Hapus semua anggota lama
            
            if ($request->has('members')) {
                foreach ($request->members as $memberData) {
                    if (!empty($memberData['name'])) {
                        TeamMember::create([
                            'team_id' => $team->id,
                            'name' => $memberData['name'],
                            'competition' => $memberData['competition'],
                            'student_id' => $memberData['student_id'] ?? null,
                            'birth_date' => $memberData['birth_date'] ?? null,
                            'gender' => $memberData['gender'],
                        ]);
                    }
                }
            }

            // Update dokumen jika ada file baru
            foreach ($documentTypes as $type) {
                if ($request->hasFile($type)) {
                    // Hapus dokumen lama
                    $oldDocument = $team->documents()->where('type', $type)->first();
                    if ($oldDocument) {
                        Storage::disk('public')->delete($oldDocument->file_path);
                        $oldDocument->delete();
                    }

                    // Upload dokumen baru
                    $file = $request->file($type);
                    $fileName = time() . '_' . $type . '_' . $team->id . '.' . $file->getClientOriginalExtension();
                    $filePath = $file->storeAs('documents', $fileName, 'public');

                    Document::create([
                        'team_id' => $team->id,
                        'type' => $type,
                        'original_name' => $file->getClientOriginalName(),
                        'file_path' => $filePath,
                        'file_size' => $file->getSize(),
                        'mime_type' => $file->getMimeType(),
                    ]);
                }
            }

            DB::commit();

            return redirect()->route('dashboard')->with('success', 
                'Data tim berhasil diupdate! Mohon tunggu verifikasi ulang dari admin.');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()])->withInput();
        }
    }

    private function getAllowedMimes($type)
    {
        $mimes = [
            'surat_tugas' => 'pdf,jpg,jpeg,png',
            'kta_idcard' => 'zip,rar,7z',
            'foto_peserta' => 'zip,rar,7z',
            'data_anggota' => 'pdf,doc,docx,xls,xlsx',
            'bukti_pembayaran' => 'pdf,jpg,jpeg,png',
        ];

        return $mimes[$type] ?? 'pdf,jpg,jpeg,png';
    }

    private function getMaxSize($type)
    {
        $sizes = [
            'surat_tugas' => 5120,      // 5MB
            'kta_idcard' => 10240,      // 10MB
            'foto_peserta' => 20480,    // 20MB
            'data_anggota' => 5120,     // 5MB
            'bukti_pembayaran' => 5120, // 5MB
        ];

        return $sizes[$type] ?? 5120;
    }
}
