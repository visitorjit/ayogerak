<x-app-layout>

    <div class="min-h-screen bg-gray-900 py-10">

        <div class="max-w-7xl mx-auto px-6">

            <!-- HEADER -->
            <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4 mb-8">

                <div>

                    <h1 class="text-3xl font-bold text-white">
                        Jadwal Olahraga
                    </h1>

                    <p class="text-gray-400 mt-2">
                        Pilih jadwal olahraga yang tersedia dan lakukan booking lapangan.
                    </p>

                </div>

                <div class="flex gap-3">

                    <a href="{{ route('lapangans.index') }}"
                       class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">

                        Daftar Lapangan

                    </a>

                    <a href="{{ route('dashboard') }}"
                       class="bg-indigo-600 hover:bg-indigo-500 text-white px-4 py-2 rounded-lg">

                        Dashboard

                    </a>

                </div>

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

            <!-- LIST JADWAL -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                @forelse ($jadwals as $jadwal)

                    @php
                        $booking = null;

                        if (auth()->check()) {
                            $booking = \App\Models\Booking::where('jadwal_id', $jadwal->id)
                                ->where('user_id', auth()->id())
                                ->first();
                        }
                    @endphp

                    <div class="bg-gray-800 rounded-xl shadow p-6 hover:bg-gray-700 hover:scale-105 transition">

                        <div class="flex justify-between items-start gap-4 mb-5">

                            <div>

                                <div class="text-5xl mb-4">
                                    📅
                                </div>

                                <h2 class="text-2xl font-bold text-white mb-2">
                                    {{ $jadwal->lapangan->nama_lapangan ?? '-' }}
                                </h2>

                                <p class="text-gray-400">
                                    {{ $jadwal->lapangan->lokasi ?? '-' }}
                                </p>

                            </div>

                            <div>

                                @if ($jadwal->status === 'aktif')

                                    <span class="bg-green-600 text-white px-3 py-1 rounded text-sm">
                                        Aktif
                                    </span>

                                @else

                                    <span class="bg-gray-600 text-white px-3 py-1 rounded text-sm">
                                        Tidak Aktif
                                    </span>

                                @endif

                            </div>

                        </div>

                        <div class="space-y-3 mb-5">

                            <div class="bg-gray-700 p-4 rounded-lg">

                                <p class="text-gray-400 text-sm mb-1">
                                    Tanggal
                                </p>

                                <p class="text-white font-semibold">
                                    {{ \Carbon\Carbon::parse($jadwal->tanggal)->format('d M Y') }}
                                </p>

                            </div>

                            <div class="bg-gray-700 p-4 rounded-lg">

                                <p class="text-gray-400 text-sm mb-1">
                                    Jam
                                </p>

                                <p class="text-white font-semibold">
                                    {{ substr($jadwal->jam_mulai, 0, 5) }}
                                    -
                                    {{ substr($jadwal->jam_selesai, 0, 5) }}
                                </p>

                            </div>

                            <div class="grid grid-cols-2 gap-3">

                                <div class="bg-gray-700 p-4 rounded-lg">

                                    <p class="text-gray-400 text-sm mb-1">
                                        Slot
                                    </p>

                                    <p class="text-green-400 font-bold">
                                        {{ $jadwal->slot_tersedia }}
                                    </p>

                                </div>

                                <div class="bg-gray-700 p-4 rounded-lg">

                                    <p class="text-gray-400 text-sm mb-1">
                                        Harga
                                    </p>

                                    <p class="text-yellow-400 font-bold">
                                        Rp {{ number_format($jadwal->harga_per_orang, 0, ',', '.') }}
                                    </p>

                                </div>

                            </div>

                        </div>

                        <div>

                            @if (auth()->user()->role !== 'user')

                                <div class="bg-gray-700 text-gray-300 px-4 py-3 rounded-lg text-center">
                                    Booking hanya tersedia untuk role User.
                                </div>

                            @elseif ($booking)

                                @if ($booking->status === 'pending' && ! $booking->bukti_pembayaran)

                                    <a href="{{ route('bookings.index') }}"
                                       class="block text-center bg-yellow-500 hover:bg-yellow-400 text-white px-4 py-3 rounded-lg font-semibold">

                                        Menunggu Pembayaran

                                    </a>

                                @elseif ($booking->status === 'pending' && $booking->bukti_pembayaran)

                                    <a href="{{ route('bookings.index') }}"
                                       class="block text-center bg-blue-600 hover:bg-blue-500 text-white px-4 py-3 rounded-lg font-semibold">

                                        Menunggu Verifikasi

                                    </a>

                                @elseif ($booking->status === 'paid')

                                    <a href="{{ route('bookings.index') }}"
                                       class="block text-center bg-green-600 hover:bg-green-500 text-white px-4 py-3 rounded-lg font-semibold">

                                        Sudah Dibayar

                                    </a>

                                @elseif ($booking->status === 'cancelled')

                                    <span class="block text-center bg-red-600 text-white px-4 py-3 rounded-lg font-semibold">
                                        Booking Dibatalkan
                                    </span>

                                @elseif ($booking->status === 'completed')

                                    <span class="block text-center bg-purple-600 text-white px-4 py-3 rounded-lg font-semibold">
                                        Selesai
                                    </span>

                                @endif

                            @elseif ($jadwal->slot_tersedia <= 0)

                                <span class="block text-center bg-red-600 text-white px-4 py-3 rounded-lg font-semibold">
                                    Slot Penuh
                                </span>

                            @else

                                <form action="{{ route('jadwals.booking', $jadwal->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin booking jadwal ini?')">

                                    @csrf

                                    <button type="submit"
                                            class="w-full bg-green-600 hover:bg-green-500 text-white px-4 py-3 rounded-lg font-semibold">

                                        Booking Sekarang

                                    </button>

                                </form>

                            @endif

                        </div>

                    </div>

                @empty

                    <div class="col-span-full bg-gray-800 rounded-xl p-10 text-center">

                        <div class="text-6xl mb-4">
                            📅
                        </div>

                        <h2 class="text-2xl font-bold text-white mb-2">
                            Belum Ada Jadwal
                        </h2>

                        <p class="text-gray-400">
                            Saat ini belum ada jadwal olahraga yang tersedia.
                        </p>

                    </div>

                @endforelse

            </div>

        </div>

    </div>

</x-app-layout>