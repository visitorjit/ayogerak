<x-app-layout>

    <div class="min-h-screen bg-gray-900 py-10">

        <div class="max-w-7xl mx-auto px-6">

            <div class="flex justify-between items-center mb-8">

                <div>

                    <h1 class="text-3xl font-bold text-white">
                        Monitoring Booking
                    </h1>

                    <p class="text-gray-400 mt-2">
                        Pantau seluruh transaksi booking, pembayaran, dan status verifikasi.
                    </p>

                </div>

                <a href="{{ route('admin.dashboard') }}"
                   class="bg-indigo-600 hover:bg-indigo-500 text-white px-4 py-2 rounded-lg">

                    Dashboard Admin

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

                        <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-6 mb-6">

                            <div>

                                <h2 class="text-2xl font-bold text-white mb-2">
                                    {{ $booking->jadwal?->lapangan?->nama_lapangan ?? '-' }}
                                </h2>

                                <p class="text-gray-400">
                                    User:
                                    <span class="text-white font-semibold">
                                        {{ $booking->user?->name ?? '-' }}
                                    </span>
                                </p>

                                <p class="text-gray-400">
                                    Email User:
                                    <span class="text-white">
                                        {{ $booking->user?->email ?? '-' }}
                                    </span>
                                </p>

                                <p class="text-gray-400">
                                    Owner:
                                    <span class="text-white">
                                        {{ $booking->jadwal?->lapangan?->owner?->name ?? '-' }}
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

                                @elseif ($booking->status === 'completed')

                                    <span class="bg-purple-600 text-white px-3 py-1 rounded">
                                        Completed
                                    </span>

                                @else

                                    <span class="bg-gray-600 text-white px-3 py-1 rounded">
                                        {{ ucfirst($booking->status) }}
                                    </span>

                                @endif

                            </div>

                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-5">

                            <div class="bg-gray-700 p-4 rounded-lg">

                                <p class="text-gray-400 text-sm mb-1">
                                    Tanggal
                                </p>

                                <p class="text-white font-semibold">
                                    @if ($booking->jadwal)
                                        {{ \Carbon\Carbon::parse($booking->jadwal->tanggal)->format('d M Y') }}
                                    @else
                                        -
                                    @endif
                                </p>

                            </div>

                            <div class="bg-gray-700 p-4 rounded-lg">

                                <p class="text-gray-400 text-sm mb-1">
                                    Jam
                                </p>

                                <p class="text-white font-semibold">
                                    @if ($booking->jadwal)
                                        {{ substr($booking->jadwal->jam_mulai, 0, 5) }}
                                        -
                                        {{ substr($booking->jadwal->jam_selesai, 0, 5) }}
                                    @else
                                        -
                                    @endif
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

                            <div class="bg-gray-700 p-4 rounded-lg">

                                <p class="text-gray-400 text-sm mb-1">
                                    Metode Pembayaran
                                </p>

                                <p class="text-white font-semibold">
                                    {{ $booking->metode_pembayaran ?? 'Belum diisi' }}
                                </p>

                            </div>

                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-5">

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

                            <div class="bg-gray-700 p-4 rounded-lg">

                                <p class="text-gray-400 text-sm mb-1">
                                    Tanggal Verifikasi
                                </p>

                                <p class="text-white font-semibold">
                                    @if ($booking->tanggal_verifikasi)
                                        {{ $booking->tanggal_verifikasi->format('d M Y H:i') }}
                                    @else
                                        Belum diverifikasi
                                    @endif
                                </p>

                            </div>

                        </div>

                        @if ($booking->catatan_pembayaran)

                            <div class="bg-gray-700 p-4 rounded-lg mb-5">

                                <p class="text-gray-400 text-sm mb-1">
                                    Catatan Pembayaran
                                </p>

                                <p class="text-white">
                                    {{ $booking->catatan_pembayaran }}
                                </p>

                            </div>

                        @endif

                        <div class="bg-gray-700 p-4 rounded-lg">

                            <p class="text-gray-400 text-sm mb-2">
                                Bukti Pembayaran
                            </p>

                            @if ($booking->bukti_pembayaran)

                                <a href="{{ asset('storage/' . $booking->bukti_pembayaran) }}"
                                   target="_blank"
                                   class="inline-block bg-indigo-600 hover:bg-indigo-500 text-white px-4 py-2 rounded-lg">

                                    Lihat Bukti Pembayaran

                                </a>

                            @else

                                <p class="text-yellow-300">
                                    User belum mengupload bukti pembayaran.
                                </p>

                            @endif

                        </div>

                    </div>

                @empty

                    <div class="bg-gray-800 rounded-xl p-10 text-center">

                        <div class="text-6xl mb-4">
                            📋
                        </div>

                        <h2 class="text-2xl font-bold text-white mb-2">
                            Belum Ada Data Booking
                        </h2>

                        <p class="text-gray-400">
                            Belum ada transaksi booking yang masuk ke sistem.
                        </p>

                    </div>

                @endforelse

            </div>

        </div>

    </div>

</x-app-layout>