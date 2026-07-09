<x-app-layout>

    <div class="min-h-screen bg-gray-900 py-10">

        <div class="max-w-7xl mx-auto px-6">

            <!-- HEADER -->
            <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4 mb-8">

                <div>

                    <h1 class="text-4xl font-bold text-white mb-2">
                        Dashboard Owner
                    </h1>

                    <p class="text-gray-400">
                        Kelola lapangan, jadwal olahraga, booking pelanggan, dan verifikasi pembayaran.
                    </p>

                </div>

                <div class="flex flex-wrap gap-3">

                    <a href="{{ route('owner.lapangans.create') }}"
                       class="bg-green-600 hover:bg-green-500 text-white px-4 py-2 rounded-lg transition">

                        + Tambah Lapangan

                    </a>

                    <a href="{{ route('owner.jadwals.create') }}"
                       class="bg-indigo-600 hover:bg-indigo-500 text-white px-4 py-2 rounded-lg transition">

                        + Tambah Jadwal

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

            <!-- STATISTICS -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">

                <div class="bg-gray-800 p-6 rounded-xl shadow">

                    <p class="text-gray-400 text-sm mb-2">
                        Total Lapangan
                    </p>

                    <p class="text-3xl font-bold text-yellow-400">
                        {{ $totalLapangans }}
                    </p>

                </div>

                <div class="bg-gray-800 p-6 rounded-xl shadow">

                    <p class="text-gray-400 text-sm mb-2">
                        Total Jadwal
                    </p>

                    <p class="text-3xl font-bold text-green-400">
                        {{ $totalJadwals ?? 0 }}
                    </p>

                </div>

                <div class="bg-gray-800 p-6 rounded-xl shadow">

                    <p class="text-gray-400 text-sm mb-2">
                        Booking Masuk
                    </p>

                    <p class="text-3xl font-bold text-indigo-400">
                        {{ $totalBookings ?? 0 }}
                    </p>

                </div>

            </div>

            <!-- MENU -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <!-- LAPANGAN -->
                <a href="{{ route('owner.lapangans') }}"
                   class="bg-gray-800 p-8 rounded-xl shadow hover:bg-gray-700 hover:scale-105 transition">

                    <div class="text-5xl mb-4">
                        🏟️
                    </div>

                    <h2 class="text-2xl font-bold text-white mb-2">
                        Lapangan Saya
                    </h2>

                    <p class="text-gray-400">
                        Kelola data lapangan yang Anda daftarkan di AyoGerak.
                    </p>

                </a>

                <!-- JADWAL -->
                <a href="{{ route('owner.jadwals') }}"
                   class="bg-gray-800 p-8 rounded-xl shadow hover:bg-gray-700 hover:scale-105 transition">

                    <div class="text-5xl mb-4">
                        📅
                    </div>

                    <h2 class="text-2xl font-bold text-white mb-2">
                        Jadwal Saya
                    </h2>

                    <p class="text-gray-400">
                        Atur tanggal, jam, kuota, dan harga booking lapangan.
                    </p>

                </a>

                <!-- BOOKING -->
                <a href="{{ route('owner.bookings') }}"
                   class="bg-gray-800 p-8 rounded-xl shadow hover:bg-gray-700 hover:scale-105 transition">

                    <div class="text-5xl mb-4">
                        📋
                    </div>

                    <h2 class="text-2xl font-bold text-white mb-2">
                        Booking Masuk
                    </h2>

                    <p class="text-gray-400">
                        Cek booking pelanggan, bukti pembayaran, dan lakukan verifikasi.
                    </p>

                </a>

            </div>

        </div>

    </div>

</x-app-layout>