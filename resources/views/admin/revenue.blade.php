<x-app-layout>

    <div class="min-h-screen bg-gray-900 py-10">

        <div class="max-w-7xl mx-auto px-6">

            <div class="flex justify-between items-center mb-8">

                <div>

                    <h1 class="text-3xl font-bold text-white">
                        Laporan Pendapatan
                    </h1>

                    <p class="text-gray-400 mt-2">
                        Ringkasan transaksi paid, pembagian pendapatan owner, dan komisi platform AyoGerak.
                    </p>

                </div>

                <a href="{{ route('admin.dashboard') }}"
                   class="bg-indigo-600 hover:bg-indigo-500 text-white px-4 py-2 rounded-lg">

                    Dashboard Admin

                </a>

            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">

                <div class="bg-gray-800 p-6 rounded-xl shadow">

                    <p class="text-gray-400 text-sm mb-2">
                        Booking Paid
                    </p>

                    <p class="text-3xl font-bold text-green-400">
                        {{ $paidBookings }}
                    </p>

                </div>

                <div class="bg-gray-800 p-6 rounded-xl shadow">

                    <p class="text-gray-400 text-sm mb-2">
                        Total Transaksi
                    </p>

                    <p class="text-2xl font-bold text-white">
                        Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                    </p>

                </div>

                <div class="bg-gray-800 p-6 rounded-xl shadow">

                    <p class="text-gray-400 text-sm mb-2">
                        Pendapatan Owner (80%)
                    </p>

                    <p class="text-2xl font-bold text-blue-400">
                        Rp {{ number_format($ownerRevenue, 0, ',', '.') }}
                    </p>

                </div>

                <div class="bg-gray-800 p-6 rounded-xl shadow">

                    <p class="text-gray-400 text-sm mb-2">
                        Komisi AyoGerak (20%)
                    </p>

                    <p class="text-2xl font-bold text-yellow-400">
                        Rp {{ number_format($ayoGerakRevenue, 0, ',', '.') }}
                    </p>

                </div>

            </div>

            <div class="bg-gray-800 rounded-xl shadow p-6 mb-8">

                <h2 class="text-2xl font-bold text-white mb-3">
                    Model Pembagian Pendapatan
                </h2>

                <p class="text-gray-300 leading-relaxed">
                    Setiap transaksi booking yang telah berstatus
                    <span class="text-green-400 font-semibold">paid</span>
                    akan dihitung sebagai pendapatan platform.
                    Dari total transaksi tersebut, sebesar
                    <span class="text-blue-400 font-semibold">80%</span>
                    menjadi pendapatan owner lapangan, sedangkan
                    <span class="text-yellow-400 font-semibold">20%</span>
                    menjadi komisi platform AyoGerak.
                </p>

            </div>

            <div class="bg-gray-800 rounded-xl shadow overflow-hidden">

                <div class="p-6 border-b border-gray-700">

                    <h2 class="text-2xl font-bold text-white">
                        Daftar Transaksi Paid
                    </h2>

                    <p class="text-gray-400 mt-2">
                        Data transaksi yang sudah diverifikasi dan masuk ke laporan pendapatan.
                    </p>

                </div>

                <div class="overflow-x-auto">

                    <table class="w-full">

                        <thead class="bg-gray-700 text-white">

                            <tr>

                                <th class="p-4 text-left">
                                    User
                                </th>

                                <th class="p-4 text-left">
                                    Owner
                                </th>

                                <th class="p-4 text-left">
                                    Lapangan
                                </th>

                                <th class="p-4 text-left">
                                    Metode
                                </th>

                                <th class="p-4 text-left">
                                    Total
                                </th>

                                <th class="p-4 text-left">
                                    Owner 80%
                                </th>

                                <th class="p-4 text-left">
                                    AyoGerak 20%
                                </th>

                                <th class="p-4 text-left">
                                    Verifikasi
                                </th>

                            </tr>

                        </thead>

                        <tbody>

                            @forelse ($paidTransactions as $booking)

                                <tr class="border-b border-gray-700">

                                    <td class="p-4 text-white">
                                        {{ $booking->user?->name ?? '-' }}
                                    </td>

                                    <td class="p-4 text-gray-300">
                                        {{ $booking->jadwal?->lapangan?->owner?->name ?? '-' }}
                                    </td>

                                    <td class="p-4 text-gray-300">
                                        {{ $booking->jadwal?->lapangan?->nama_lapangan ?? '-' }}
                                    </td>

                                    <td class="p-4 text-gray-300">
                                        {{ $booking->metode_pembayaran ?? '-' }}
                                    </td>

                                    <td class="p-4 text-yellow-400 font-semibold">
                                        Rp {{ number_format($booking->total_bayar, 0, ',', '.') }}
                                    </td>

                                    <td class="p-4 text-blue-400 font-semibold">
                                        Rp {{ number_format($booking->total_bayar * 0.8, 0, ',', '.') }}
                                    </td>

                                    <td class="p-4 text-green-400 font-semibold">
                                        Rp {{ number_format($booking->total_bayar * 0.2, 0, ',', '.') }}
                                    </td>

                                    <td class="p-4 text-gray-300">

                                        @if ($booking->tanggal_verifikasi)
                                            {{ $booking->tanggal_verifikasi->format('d M Y H:i') }}
                                        @else
                                            -
                                        @endif

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="8"
                                        class="p-8 text-center text-gray-400">

                                        Belum ada transaksi paid.

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>