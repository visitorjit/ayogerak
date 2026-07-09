<?php

namespace App\Http\Controllers;

use App\Models\Lapangan;
use App\Models\PengajuanMitra;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengajuanMitraController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Form Pengajuan Mitra
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        if (! auth()->check()) {
            return redirect()
                ->route('login')
                ->with('error', 'Silakan login terlebih dahulu untuk mengajukan mitra.');
        }

        $user = auth()->user();

        if ($user->role === 'owner') {
            return redirect()
                ->route('owner.dashboard')
                ->with('error', 'Anda sudah terdaftar sebagai Owner.');
        }

        if ($user->role === 'admin') {
            return redirect()
                ->route('admin.dashboard')
                ->with('error', 'Admin tidak perlu mengajukan mitra.');
        }

        $existing = PengajuanMitra::where('user_id', $user->id)
            ->where('status', 'pending')
            ->first();

        if ($existing) {
            return redirect()
                ->route('dashboard')
                ->with('error', 'Anda masih memiliki pengajuan mitra yang sedang diproses.');
        }

        return view('mitra.create');
    }

    /*
    |--------------------------------------------------------------------------
    | Simpan Pengajuan Mitra
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        if (! auth()->check()) {
            return redirect()
                ->route('login')
                ->with('error', 'Silakan login terlebih dahulu untuk mengajukan mitra.');
        }

        $user = auth()->user();

        if ($user->role === 'owner') {
            return redirect()
                ->route('owner.dashboard')
                ->with('error', 'Anda sudah terdaftar sebagai Owner.');
        }

        if ($user->role === 'admin') {
            return redirect()
                ->route('admin.dashboard')
                ->with('error', 'Admin tidak perlu mengajukan mitra.');
        }

        $validated = $request->validate([
            'nama_pemilik'  => 'required|string|max:255',
            'email'         => 'required|email|max:255',
            'telepon'       => 'required|string|max:30',
            'nama_lapangan' => 'required|string|max:255',
            'olahraga'      => 'required|string|max:100',
            'alamat'        => 'required|string',
            'deskripsi'     => 'nullable|string',
        ]);

        $existing = PengajuanMitra::where('user_id', $user->id)
            ->where('status', 'pending')
            ->first();

        if ($existing) {
            return redirect()
                ->route('dashboard')
                ->with('error', 'Anda masih memiliki pengajuan yang sedang diproses.');
        }

        PengajuanMitra::create([
            'user_id'       => $user->id,
            'nama_pemilik'  => $validated['nama_pemilik'],
            'email'         => $validated['email'],
            'telepon'       => $validated['telepon'],
            'nama_lapangan' => $validated['nama_lapangan'],
            'olahraga'      => $validated['olahraga'],
            'alamat'        => $validated['alamat'],
            'deskripsi'     => $validated['deskripsi'] ?? null,
            'status'        => 'pending',
        ]);

        return redirect()
            ->route('dashboard')
            ->with(
                'success',
                'Pengajuan mitra berhasil dikirim dan sedang menunggu verifikasi admin.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Daftar Pengajuan Mitra - Admin
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $pengajuans = PengajuanMitra::with('user')
            ->latest()
            ->get();

        return view(
            'admin.mitra.index',
            compact('pengajuans')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Approve Pengajuan Mitra - Admin
    |--------------------------------------------------------------------------
    */

    public function approve($id)
    {
        return DB::transaction(function () use ($id) {

            $pengajuan = PengajuanMitra::lockForUpdate()
                ->findOrFail($id);

            if ($pengajuan->status === 'approved') {
                return back()->with(
                    'error',
                    'Pengajuan ini sudah disetujui sebelumnya.'
                );
            }

            if ($pengajuan->status === 'rejected') {
                return back()->with(
                    'error',
                    'Pengajuan ini sudah ditolak sebelumnya.'
                );
            }

            $user = User::find($pengajuan->user_id);

            if (! $user) {
                return back()->with(
                    'error',
                    'User pengaju tidak ditemukan.'
                );
            }

            $user->update([
                'role' => 'owner',
            ]);

            Lapangan::create([
                'owner_id'      => $user->id,
                'nama_lapangan' => $pengajuan->nama_lapangan,
                'olahraga'      => $pengajuan->olahraga,
                'lokasi'        => mb_substr($pengajuan->alamat, 0, 255),
                'alamat'        => $pengajuan->alamat,
                'google_maps'   => null,
            ]);

            $pengajuan->update([
                'status' => 'approved',
            ]);

            return back()->with(
                'success',
                'Pengajuan berhasil disetujui. User telah menjadi Owner dan lapangan berhasil didaftarkan.'
            );
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Reject Pengajuan Mitra - Admin
    |--------------------------------------------------------------------------
    */

    public function reject($id)
    {
        $pengajuan = PengajuanMitra::findOrFail($id);

        if ($pengajuan->status === 'approved') {
            return back()->with(
                'error',
                'Pengajuan yang sudah disetujui tidak dapat ditolak.'
            );
        }

        if ($pengajuan->status === 'rejected') {
            return back()->with(
                'error',
                'Pengajuan ini sudah ditolak sebelumnya.'
            );
        }

        $pengajuan->update([
            'status' => 'rejected',
        ]);

        return back()->with(
            'success',
            'Pengajuan mitra berhasil ditolak.'
        );
    }
}