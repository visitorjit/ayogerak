<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Jadwal;
use App\Models\Lapangan;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Dashboard Admin
    |--------------------------------------------------------------------------
    */

    public function dashboard()
    {
        $totalRevenue = Booking::where('status', 'paid')
            ->sum('total_bayar');

        return view('admin.dashboard', [
            'totalUsers'     => User::where('role', 'user')->count(),
            'totalOwners'    => User::where('role', 'owner')->count(),
            'totalAdmins'    => User::where('role', 'admin')->count(),
            'totalLapangans' => Lapangan::count(),
            'totalJadwals'   => Jadwal::count(),
            'totalBookings'  => Booking::count(),
            'totalRevenue'   => $totalRevenue,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Kelola User
    |--------------------------------------------------------------------------
    */

    public function users()
    {
        $users = User::latest()->get();

        return view(
            'admin.users',
            compact('users')
        );
    }

    public function makeAdmin($id)
    {
        $user = User::findOrFail($id);

        $user->update([
            'role' => 'admin',
        ]);

        return back()->with(
            'success',
            'User berhasil dijadikan Admin.'
        );
    }

    public function makeOwner($id)
    {
        $user = User::findOrFail($id);

        $user->update([
            'role' => 'owner',
        ]);

        return back()->with(
            'success',
            'User berhasil dijadikan Owner.'
        );
    }

    public function removeAdmin($id)
    {
        $user = User::findOrFail($id);

        if ($user->id === auth()->id()) {
            return back()->with(
                'error',
                'Admin tidak bisa menurunkan role dirinya sendiri.'
            );
        }

        $user->update([
            'role' => 'user',
        ]);

        return back()->with(
            'success',
            'Admin berhasil diturunkan menjadi User.'
        );
    }

    public function removeOwner($id)
    {
        $user = User::findOrFail($id);

        $user->update([
            'role' => 'user',
        ]);

        return back()->with(
            'success',
            'Owner berhasil diturunkan menjadi User.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Kelola Lapangan
    |--------------------------------------------------------------------------
    */

    public function lapangans()
    {
        $lapangans = Lapangan::with('owner')
            ->latest()
            ->get();

        return view(
            'admin.lapangans',
            compact('lapangans')
        );
    }

    public function createLapangan()
    {
        return view('admin.create-lapangan');
    }

    public function storeLapangan(Request $request)
    {
        $validated = $request->validate([
            'nama_lapangan' => 'required|string|max:255',
            'olahraga'      => 'required|string|max:255',
            'lokasi'        => 'required|string|max:255',
            'alamat'        => 'nullable|string',
            'google_maps'   => 'nullable|string|max:255',
        ]);

        Lapangan::create($validated);

        return redirect()
            ->route('admin.lapangans')
            ->with(
                'success',
                'Lapangan berhasil ditambahkan.'
            );
    }

    public function editLapangan($id)
    {
        $lapangan = Lapangan::findOrFail($id);

        return view(
            'admin.edit-lapangan',
            compact('lapangan')
        );
    }

    public function updateLapangan(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_lapangan' => 'required|string|max:255',
            'olahraga'      => 'required|string|max:255',
            'lokasi'        => 'required|string|max:255',
            'alamat'        => 'nullable|string',
            'google_maps'   => 'nullable|string|max:255',
        ]);

        $lapangan = Lapangan::findOrFail($id);

        $lapangan->update($validated);

        return redirect()
            ->route('admin.lapangans')
            ->with(
                'success',
                'Lapangan berhasil diperbarui.'
            );
    }

    public function deleteLapangan($id)
    {
        $lapangan = Lapangan::findOrFail($id);

        $lapangan->delete();

        return redirect()
            ->route('admin.lapangans')
            ->with(
                'success',
                'Lapangan berhasil dihapus.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Monitoring Booking
    |--------------------------------------------------------------------------
    */

    public function bookings()
    {
        $bookings = Booking::with([
            'user',
            'jadwal.lapangan',
        ])
            ->latest()
            ->get();

        return view(
            'admin.bookings',
            compact('bookings')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Laporan Pendapatan
    |--------------------------------------------------------------------------
    */

    public function revenue()
    {
    $paidTransactions = Booking::with([
        'user',
        'jadwal.lapangan.owner',
    ])
        ->where('status', 'paid')
        ->latest()
        ->get();

    $totalRevenue = $paidTransactions->sum('total_bayar');

    $ownerRevenue = $totalRevenue * 0.8;

    $ayoGerakRevenue = $totalRevenue * 0.2;

    $paidBookings = $paidTransactions->count();

    return view(
        'admin.revenue',
        compact(
            'paidTransactions',
            'totalRevenue',
            'ownerRevenue',
            'ayoGerakRevenue',
            'paidBookings'
            )
        );
    }
}