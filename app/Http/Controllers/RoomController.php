<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\RoomMember;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    /**
     * Daftar Room
     */
    public function index()
    {
        $rooms = Room::latest()->get();

        return view('rooms.index', compact('rooms'));
    }

    /**
     * Form Buat Room
     */
    public function create()
    {
        return view('rooms.create');
    }

    /**
     * Simpan Room Baru
     */
    public function store(Request $request)
    {
        Room::create([
            'nama_room' => $request->nama_room,
            'olahraga'  => $request->olahraga,
            'lokasi'    => $request->lokasi,
            'waktu'     => $request->waktu,
            'slot'      => $request->slot,
            'user_id'   => auth()->id(),
        ]);

        return redirect()
            ->route('rooms.index')
            ->with('success', 'Room berhasil dibuat!');
    }

    /**
     * Join Room
     */
    public function join($id)
    {
        $room = Room::findOrFail($id);

        // Cek apakah user masih aktif di room
        $alreadyJoined = RoomMember::where('room_id', $id)
            ->where('user_id', auth()->id())
            ->where('status', 'active')
            ->exists();

        if ($alreadyJoined) {
            return back()->with(
                'error',
                'Kamu sudah join room ini!'
            );
        }

        // Cek slot penuh
        if ($room->members()->count() >= $room->slot) {
            return back()->with(
                'error',
                'Slot sudah penuh!'
            );
        }

        // Cek apakah user pernah join sebelumnya
        $oldMember = RoomMember::where('room_id', $id)
            ->where('user_id', auth()->id())
            ->first();

        if ($oldMember) {

            $oldMember->update([
                'status' => 'active',
            ]);

        } else {

            RoomMember::create([
                'room_id' => $id,
                'user_id' => auth()->id(),
                'status'  => 'active',
            ]);

        }

        return back()->with(
            'success',
            'Berhasil join room!'
        );
    }

    /**
     * Keluar dari Room
     */
    public function leave($id)
    {
        $member = RoomMember::where('room_id', $id)
            ->where('user_id', auth()->id())
            ->where('status', 'active')
            ->first();

        if (!$member) {
            return back()->with(
                'error',
                'Kamu belum join room ini!'
            );
        }

        $member->update([
            'status' => 'left',
        ]);

        return back()->with(
            'success',
            'Berhasil keluar dari room!'
        );
    }

    /**
     * Hapus Room
     */
    public function destroy($id)
    {
        $room = Room::findOrFail($id);

        if ($room->user_id != auth()->id()) {
            return back()->with(
                'error',
                'Kamu bukan pemilik room!'
            );
        }

        RoomMember::where('room_id', $room->id)->delete();

        $room->delete();

        return redirect()
            ->route('rooms.index')
            ->with('success', 'Room berhasil dihapus!');
    }

    /**
     * Form Edit Room
     */
    public function edit($id)
    {
        $room = Room::findOrFail($id);

        if ($room->user_id != auth()->id()) {
            return back()->with(
                'error',
                'Kamu bukan pemilik room!'
            );
        }

        return view('rooms.edit', compact('room'));
    }

    /**
     * Update Room
     */
    public function update(Request $request, $id)
    {
        $room = Room::findOrFail($id);

        if ($room->user_id != auth()->id()) {
            return back()->with(
                'error',
                'Kamu bukan pemilik room!'
            );
        }

        $room->update([
            'nama_room' => $request->nama_room,
            'olahraga'  => $request->olahraga,
            'lokasi'    => $request->lokasi,
            'waktu'     => $request->waktu,
            'slot'      => $request->slot,
        ]);

        return redirect()
            ->route('rooms.index')
            ->with('success', 'Room berhasil diupdate!');
    }

    /**
     * Riwayat Booking
     */
    public function history()
    {
        $bookings = RoomMember::with('room')
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('rooms.history', compact('bookings'));
    }

    /**
     * Cetak Bukti Booking
     */
    public function printBooking($id)
    {
        $booking = RoomMember::with([
            'room',
            'user',
        ])->findOrFail($id);

        if ($booking->user_id != auth()->id()) {
            abort(403);
        }

        return view('rooms.print', compact('booking'));
    }
}
