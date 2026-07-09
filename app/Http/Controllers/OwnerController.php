<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Jadwal;
use App\Models\Lapangan;
use Illuminate\Http\Request;

class OwnerController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Dashboard Owner
    |--------------------------------------------------------------------------
    */

    public function dashboard()
    {
        $lapangans = Lapangan::where('owner_id', auth()->id())->get();

        $totalLapangans = $lapangans->count();

        $totalJadwals = Jadwal::whereHas('lapangan', function ($query) {
            $query->where('owner_id', auth()->id());
        })->count();

        $totalBookings = Booking::whereHas('jadwal.lapangan', function ($query) {
            $query->where('owner_id', auth()->id());
        })->count();

        return view(
            'owner.dashboard',
            compact(
                'lapangans',
                'totalLapangans',
                'totalJadwals',
                'totalBookings'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Kelola Lapangan
    |--------------------------------------------------------------------------
    */

    public function lapangans()
    {
        $lapangans = Lapangan::where('owner_id', auth()->id())
            ->latest()
            ->get();

        return view(
            'owner.lapangans.index',
            compact('lapangans')
        );
    }

    public function createLapangan()
    {
        return view('owner.lapangans.create');
    }

    public function storeLapangan(Request $request)
    {
        $request->validate([
            'nama_lapangan' => 'required|string|max:255',
            'olahraga'      => 'required|string|max:255',
            'lokasi'        => 'required|string|max:255',
            'alamat'        => 'required|string',
            'google_maps'   => 'nullable|string|max:255',
        ]);

        Lapangan::create([
            'owner_id'      => auth()->id(),
            'nama_lapangan' => $request->nama_lapangan,
            'olahraga'      => $request->olahraga,
            'lokasi'        => $request->lokasi,
            'alamat'        => $request->alamat,
            'google_maps'   => $request->google_maps,
        ]);

        return redirect()
            ->route('owner.lapangans')
            ->with('success', 'Lapangan berhasil ditambahkan.');
    }

    public function editLapangan($id)
    {
        $lapangan = Lapangan::where(
            'owner_id',
            auth()->id()
        )->findOrFail($id);

        return view(
            'owner.lapangans.edit',
            compact('lapangan')
        );
    }

    public function updateLapangan(Request $request, $id)
    {
        $lapangan = Lapangan::where(
            'owner_id',
            auth()->id()
        )->findOrFail($id);

        $request->validate([
            'nama_lapangan' => 'required|string|max:255',
            'olahraga'      => 'required|string|max:255',
            'lokasi'        => 'required|string|max:255',
            'alamat'        => 'required|string',
            'google_maps'   => 'nullable|string|max:255',
        ]);

        $lapangan->update([
            'nama_lapangan' => $request->nama_lapangan,
            'olahraga'      => $request->olahraga,
            'lokasi'        => $request->lokasi,
            'alamat'        => $request->alamat,
            'google_maps'   => $request->google_maps,
        ]);

        return redirect()
            ->route('owner.lapangans')
            ->with('success', 'Lapangan berhasil diperbarui.');
    }

    public function deleteLapangan($id)
    {
        $lapangan = Lapangan::where(
            'owner_id',
            auth()->id()
        )->findOrFail($id);

        $lapangan->delete();

        return redirect()
            ->route('owner.lapangans')
            ->with('success', 'Lapangan berhasil dihapus.');
    }

    /*
    |--------------------------------------------------------------------------
    | Kelola Jadwal
    |--------------------------------------------------------------------------
    */

    public function jadwals()
    {
        $jadwals = Jadwal::whereHas('lapangan', function ($query) {
            $query->where('owner_id', auth()->id());
        })
            ->with('lapangan')
            ->latest()
            ->get();

        return view(
            'owner.jadwals.index',
            compact('jadwals')
        );
    }

    public function createJadwal()
    {
        $lapangans = Lapangan::where(
            'owner_id',
            auth()->id()
        )->get();

        return view(
            'owner.jadwals.create',
            compact('lapangans')
        );
    }

    public function storeJadwal(Request $request)
    {
        $request->validate([
            'lapangan_id'     => 'required|exists:lapangans,id',
            'tanggal'         => 'required|date',
            'jam_mulai'       => 'required',
            'jam_selesai'     => 'required',
            'kuota'           => 'required|integer|min:1',
            'harga_per_orang' => 'required|numeric|min:0',
        ]);

        Jadwal::create([
            'lapangan_id'     => $request->lapangan_id,
            'tanggal'         => $request->tanggal,
            'jam_mulai'       => $request->jam_mulai,
            'jam_selesai'     => $request->jam_selesai,
            'kuota'           => $request->kuota,
            'slot_tersedia'   => $request->kuota,
            'harga_per_orang' => $request->harga_per_orang,
            'status'          => 'aktif',
        ]);

        return redirect()
            ->route('owner.jadwals')
            ->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function editJadwal($id)
    {
        $jadwal = Jadwal::whereHas('lapangan', function ($query) {
            $query->where('owner_id', auth()->id());
        })->findOrFail($id);

        return view(
            'owner.jadwals.edit',
            compact('jadwal')
        );
    }

    public function updateJadwal(Request $request, $id)
    {
        $jadwal = Jadwal::whereHas('lapangan', function ($query) {
            $query->where('owner_id', auth()->id());
        })->findOrFail($id);

        $request->validate([
            'tanggal'         => 'required|date',
            'jam_mulai'       => 'required',
            'jam_selesai'     => 'required',
            'kuota'           => 'required|integer|min:1',
            'harga_per_orang' => 'required|numeric|min:0',
        ]);

        $jadwal->update([
            'tanggal'         => $request->tanggal,
            'jam_mulai'       => $request->jam_mulai,
            'jam_selesai'     => $request->jam_selesai,
            'kuota'           => $request->kuota,
            'slot_tersedia'   => $request->kuota,
            'harga_per_orang' => $request->harga_per_orang,
        ]);

        return redirect()
            ->route('owner.jadwals')
            ->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function deleteJadwal($id)
    {
        $jadwal = Jadwal::whereHas('lapangan', function ($query) {
            $query->where('owner_id', auth()->id());
        })->findOrFail($id);

        $jadwal->delete();

        return redirect()
            ->route('owner.jadwals')
            ->with('success', 'Jadwal berhasil dihapus.');
    }

    /*
    |--------------------------------------------------------------------------
    | Booking
    |--------------------------------------------------------------------------
    */

    public function bookings()
    {
        $bookings = Booking::whereHas(
            'jadwal.lapangan',
            function ($query) {
                $query->where(
                    'owner_id',
                    auth()->id()
                );
            }
        )
            ->with([
                'user',
                'jadwal.lapangan'
            ])
            ->latest()
            ->get();

        return view(
            'owner.bookings.index',
            compact('bookings')
        );
    }

    public function approveBooking($id)
    {
        $booking = Booking::with('jadwal')
            ->findOrFail($id);

        if ($booking->status !== 'pending') {
            return back()->with(
                'error',
                'Booking sudah diproses.'
            );
        }

        if ($booking->jadwal->slot_tersedia <= 0) {
            return back()->with(
                'error',
                'Slot sudah penuh.'
            );
        }

        $booking->update([
            'status' => 'paid',
            'tanggal_verifikasi' => now(),
        ]);

        $booking->jadwal->decrement(
            'slot_tersedia'
        );

        return back()->with(
            'success',
            'Booking berhasil disetujui.'
        );
    }

    public function rejectBooking($id)
    {
        $booking = Booking::findOrFail($id);

        if ($booking->status !== 'pending') {
            return back()->with(
                'error',
                'Booking sudah diproses.'
            );
        }

        $booking->update([
            'status' => 'cancelled'
        ]);

        return back()->with(
            'success',
            'Booking berhasil ditolak.'
        );
    }
}