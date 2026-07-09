<x-app-layout>

    <div class="min-h-screen bg-gray-900 py-10">

        <div class="max-w-7xl mx-auto px-6">

            <div class="flex justify-between items-center mb-8">

                <div>

                    <h1 class="text-3xl font-bold text-white">
                        Booking Masuk
                    </h1>

                    <p class="text-gray-400 mt-2">
                        Kelola booking, cek bukti pembayaran, dan lakukan verifikasi.
                    </p>

                </div>

                <a href="{{ route('owner.dashboard') }}"
                   class="bg-indigo-600 hover:bg-indigo-500 text-white px-4 py-2 rounded-lg">

                    Dashboard

                </a>

            </div>

            @if (session('success'))

                <div class="bg-green-600 text-white p-4 rounded-lg mb-6">
                    {{ session('success') }}
                </div>

            @endif

            @if (session('error'))

                <div class="bg-red-600 text-white p-4 rounded-lg mb-6">
                    {{ session('error') }}
                </div>

            @endif

            <div class="space-y-6">

                @forelse ($bookings as $booking)

                    <div class="bg-gray-800 rounded-xl shadow p-6">

                        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                            <div class="lg:col-span-2">

                                <div class="flex items-start justify-between gap-4 mb-5">

                                    <div>

                                        <h2 class="text-2xl font-bold text-white mb-2">
                                            {{ $booking->jadwal->lapangan->nama_lapangan ?? '-' }}
                                        </h2>

                                        <p class="text-gray-400">
                                            User:
                                            <span class="text-white font-semibold">
                                                {{ $booking->user->name ?? '-' }}
                                            </span>
                                        </p>

                                        <p class="text-gray-400">
                                            Email:
                                            <span class="text-white">
                                                {{ $booking->user->email ?? '-' }}
                                            </span>
                                        </p>

                                    </div>

                                    <div>

                                        @if ($booking->status === 'pending' && ! $booking->bukti_pembayaran)

                                            <span class="bg-yellow-500 text-white px-3 py-1 rounded">
                                                Menunggu Pembayaran
                                            </span>

                                        @elseif ($booking->status === 'pending' && $booking->bukti_pembayaran)

                                            <span class="bg-blue-600 text-white px-3 py-1 rounded">
                                                Menunggu Verifikasi
                                            </span>

                                        @elseif ($booking->status === 'paid')

                                            <span class="bg-green-600 text-white px-3 py-1 rounded">
                                                Paid
                                            </span>

                                        @elseif ($booking->status === 'cancelled')

                                            <span class="bg-red-600 text-white px-3 py-1 rounded">
                                                Cancelled
                                            </span>

                                        @else

                                            <span class="bg-gray-600 text-white px-3 py-1 rounded">
                                                Completed
                                            </span>

                                        @endif

                                    </div>

                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-5">

                                    <div class="bg-gray-700 p-4 rounded-lg">

                                        <p class="text-gray-400 text-sm mb-1">
                                            Tanggal
                                        </p>

                                        <p class="text-white font-semibold">
                                            {{ \Carbon\Carbon::parse($booking->jadwal->tanggal)->format('d M Y') }}
                                        </p>

                                    </div>

                                    <div class="bg-gray-700 p-4 rounded-lg">

                                        <p class="text-gray-400 text-sm mb-1">
                                            Jam
                                        </p>

                                        <p class="text-white font-semibold">
                                            {{ substr($booking->jadwal->jam_mulai, 0, 5) }}
                                            -
                                            {{ substr($booking->jadwal->jam_selesai, 0, 5) }}
                                        </p>

                                    </div>

                                    <div class="bg-gray-700 p-4 rounded-lg">

                                        <p class="text-gray-400 text-sm mb-1">
                                            Total Bayar
                                        </p>

                                        <p class="text-yellow-400 font-bold">
                                            Rp {{ number_format($booking->total_bayar, 0, ',', '.') }}
                                        </p>

                                    </div>

                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                                    <div class="bg-gray-700 p-4 rounded-lg">

                                        <p class="text-gray-400 text-sm mb-1">
                                            Metode Pembayaran
                                        </p>

                                        <p class="text-white font-semibold">
                                            {{ $booking->metode_pembayaran ?? 'Belum diisi' }}
                                        </p>

                                    </div>

                                    <div class="bg-gray-700 p-4 rounded-lg">

                                        <p class="text-gray-400 text-sm mb-1">
                                            Tanggal Upload Bukti
                                        </p>

                                        <p class="text-white font-semibold">
                                            @if ($booking->tanggal_upload_bukti)
                                                {{ $booking->tanggal_upload_bukti->format('d M Y H:i') }}
                                            @else
                                                Belum upload bukti
                                            @endif
                                        </p>

                                    </div>

                                </div>

                                @if ($booking->catatan_pembayaran)

                                    <div class="bg-gray-700 p-4 rounded-lg mt-4">

                                        <p class="text-gray-400 text-sm mb-1">
                                            Catatan Pembayaran
                                        </p>

                                        <p class="text-white">
                                            {{ $booking->catatan_pembayaran }}
                                        </p>

                                    </div>

                                @endif

                                @if ($booking->bukti_pembayaran)

                                    <div class="bg-gray-700 p-4 rounded-lg mt-4">

                                        <p class="text-gray-400 text-sm mb-2">
                                            Bukti Pembayaran
                                        </p>

                                        <a href="{{ asset('storage/' . $booking->bukti_pembayaran) }}"
                                           target="_blank"
                                           class="inline-block bg-indigo-600 hover:bg-indigo-500 text-white px-4 py-2 rounded-lg">

                                            Lihat Bukti Pembayaran

                                        </a>

                                    </div>

                                @else

                                    <div class="bg-yellow-500/20 border border-yellow-500 text-yellow-300 p-4 rounded-lg mt-4">

                                        User belum mengupload bukti pembayaran.

                                    </div>

                                @endif

                            </div>

                            <div class="bg-gray-700 rounded-xl p-5">

                                <h3 class="text-xl font-bold text-white mb-4">
                                    Aksi Owner
                                </h3>

                                @if ($booking->status === 'pending' && $booking->bukti_pembayaran)

                                    <p class="text-gray-300 text-sm mb-5">
                                        Bukti pembayaran sudah diupload. Silakan cek bukti terlebih dahulu sebelum menyetujui booking.
                                    </p>

                                    <div class="space-y-3">

                                        <form action="{{ route('owner.bookings.approve', $booking->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menyetujui pembayaran ini?')">

                                            @csrf
                                            @method('PUT')

                                            <button type="submit"
                                                    class="w-full bg-green-600 hover:bg-green-500 text-white px-4 py-3 rounded-lg font-semibold">

                                                Approve Pembayaran

                                            </button>

                                        </form>

                                        <form action="{{ route('owner.bookings.reject', $booking->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menolak booking ini?')">

                                            @csrf
                                            @method('PUT')

                                            <button type="submit"
                                                    class="w-full bg-red-600 hover:bg-red-500 text-white px-4 py-3 rounded-lg font-semibold">

                                                Reject Booking

                                            </button>

                                        </form>

                                    </div>

                                @elseif ($booking->status === 'pending' && ! $booking->bukti_pembayaran)

                                    <div class="text-center">

                                        <div class="text-5xl mb-3">
                                            ⏳
                                        </div>

                                        <h3 class="text-lg font-bold text-white mb-2">
                                            Menunggu Pembayaran
                                        </h3>

                                        <p class="text-gray-300 text-sm mb-4">
                                            User belum mengupload bukti pembayaran.
                                        </p>

                                        <form action="{{ route('owner.bookings.reject', $booking->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin membatalkan booking ini?')">

                                            @csrf
                                            @method('PUT')

                                            <button type="submit"
                                                    class="w-full bg-red-600 hover:bg-red-500 text-white px-4 py-3 rounded-lg font-semibold">

                                                Batalkan Booking

                                            </button>

                                        </form>

                                    </div>

                                @elseif ($booking->status === 'paid')

                                    <div class="text-center">

                                        <div class="text-5xl mb-3">
                                            ✅
                                        </div>

                                        <h3 class="text-lg font-bold text-white mb-2">
                                            Pembayaran Disetujui
                                        </h3>

                                        <p class="text-gray-300 text-sm">
                                            Booking sudah berstatus paid dan masuk laporan pendapatan.
                                        </p>

                                    </div>

                                @elseif ($booking->status === 'cancelled')

                                    <div class="text-center">

                                        <div class="text-5xl mb-3">
                                            ❌
                                        </div>

                                        <h3 class="text-lg font-bold text-white mb-2">
                                            Booking Ditolak
                                        </h3>

                                        <p class="text-gray-300 text-sm">
                                            Booking ini sudah dibatalkan atau ditolak.
                                        </p>

                                    </div>

                                @else

                                    <div class="text-center">

                                        <div class="text-5xl mb-3">
                                            🏁
                                        </div>

                                        <h3 class="text-lg font-bold text-white mb-2">
                                            Booking Selesai
                                        </h3>

                                        <p class="text-gray-300 text-sm">
                                            Aktivitas booking telah selesai.
                                        </p>

                                    </div>

                                @endif

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="bg-gray-800 rounded-xl p-10 text-center">

                        <div class="text-6xl mb-4">
                            📋
                        </div>

                        <h2 class="text-2xl font-bold text-white mb-2">
                            Belum Ada Booking Masuk
                        </h2>

                        <p class="text-gray-400">
                            Belum ada user yang melakukan booking pada lapangan Anda.
                        </p>

                    </div>

                @endforelse

            </div>

        </div>

    </div>

</x-app-layout>