<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookingController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Daftar Booking User
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $bookings = Booking::with([
            'jadwal.lapangan',
        ])
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view(
            'bookings.index',
            compact('bookings')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Upload Bukti Pembayaran
    |--------------------------------------------------------------------------
    */

    public function uploadPayment(Request $request, $id)
    {
        $booking = Booking::where('user_id', auth()->id())
            ->findOrFail($id);

        if ($booking->status !== 'pending') {
            return back()->with(
                'error',
                'Bukti pembayaran hanya dapat diupload untuk booking yang masih pending.'
            );
        }

        $validated = $request->validate([
            'metode_pembayaran' => 'required|string|max:100',
            'bukti_pembayaran'  => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'catatan_pembayaran'=> 'nullable|string|max:1000',
        ]);

        if (
            $booking->bukti_pembayaran &&
            Storage::disk('public')->exists($booking->bukti_pembayaran)
        ) {
            Storage::disk('public')->delete($booking->bukti_pembayaran);
        }

        $path = $request->file('bukti_pembayaran')
            ->store('bukti-pembayaran', 'public');

        $booking->update([
            'metode_pembayaran'   => $validated['metode_pembayaran'],
            'bukti_pembayaran'    => $path,
            'tanggal_upload_bukti'=> now(),
            'catatan_pembayaran'  => $validated['catatan_pembayaran'] ?? null,
            'status'              => 'pending',
        ]);

        return redirect()
            ->route('bookings.index')
            ->with(
                'success',
                'Bukti pembayaran berhasil diupload dan sedang menunggu verifikasi.'
            );
    }
}