<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Booking;

class JadwalController extends Controller
{
    public function index()
    {
        $jadwals = Jadwal::with('lapangan')
            ->where('status', 'aktif')
            ->where('slot_tersedia', '>', 0)
            ->orderBy('tanggal')
            ->get();

        return view(
            'jadwals.index',
            compact('jadwals')
        );
    }

    public function booking($id)
    {
        if (auth()->user()->role !== 'user') {

        return back()->with(
        'error',
        'Hanya user yang dapat melakukan booking.'
    );

}
        $jadwal = Jadwal::findOrFail($id);

        $alreadyBooked = Booking::where(
            'jadwal_id',
            $id
        )
        ->where(
            'user_id',
            auth()->id()
        )
        ->exists();

        if ($alreadyBooked) {

            return back()->with(
                'error',
                'Anda sudah terdaftar pada jadwal ini'
            );

        }

        Booking::create([
            'jadwal_id'   => $jadwal->id,
            'user_id'     => auth()->id(),
            'total_bayar' => $jadwal->harga_per_orang,
            'status'      => 'pending',
        ]);

        return back()->with(
            'success',
            'Booking berhasil dibuat'
        );
    }
}