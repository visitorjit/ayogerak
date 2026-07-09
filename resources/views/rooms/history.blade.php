<x-app-layout>

    <div class="min-h-screen bg-gray-900 py-10">

        <div class="max-w-7xl mx-auto px-6">

            <!-- HEADER -->
            <div class="flex justify-between items-center mb-8">

                <div>
                    <h1 class="text-4xl font-bold text-white mb-2">
                        Riwayat Booking
                    </h1>

                    <p class="text-gray-400">
                        Daftar room yang pernah kamu ikuti.
                    </p>
                </div>

                <a href="{{ route('dashboard') }}"
                   class="bg-indigo-600 hover:bg-indigo-500 text-white px-6 py-3 rounded-lg">
                    Dashboard
                </a>

            </div>

            <!-- TABLE -->
            <div class="bg-gray-800 rounded-xl overflow-hidden shadow">

                <table class="w-full">

                    <thead class="bg-gray-700 text-white">

                        <tr>
                            <th class="p-4 text-left">Room</th>
                            <th class="p-4 text-left">Olahraga</th>
                            <th class="p-4 text-left">Lokasi</th>
                            <th class="p-4 text-left">Waktu</th>
                            <th class="p-4 text-center">Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($bookings as $booking)

                            <tr class="border-b border-gray-700">

                                <td class="p-4 text-white">
                                    {{ $booking->room->nama_room }}
                                </td>

                                <td class="p-4 text-gray-300">
                                    {{ $booking->room->olahraga }}
                                </td>

                                <td class="p-4 text-gray-300">
                                    {{ $booking->room->lokasi }}
                                </td>

                                <td class="p-4 text-gray-300">
                                    {{ \Carbon\Carbon::parse($booking->room->waktu)->format('d M Y H:i') }}
                                </td>

                                <td class="p-4 text-center">

                                    <a href="{{ route('rooms.print', $booking->id) }}"
                                       target="_blank"
                                       class="bg-green-600 hover:bg-green-500 text-white px-4 py-2 rounded-lg text-sm">

                                        Cetak Bukti

                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="5"
                                    class="text-center text-gray-400 py-10">

                                    Belum ada riwayat booking

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</x-app-layout>