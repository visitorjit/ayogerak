<x-app-layout>

    <div class="min-h-screen bg-gray-900 py-10">

        <div class="max-w-7xl mx-auto px-6">

            <div class="mb-8">

                <h1 class="text-4xl font-bold text-white mb-2">
                    Dashboard Admin
                </h1>

                <p class="text-gray-400">
                    Monitoring pengguna, lapangan, jadwal, booking, dan pendapatan AyoGerak.
                </p>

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

            <!-- STATISTIK -->
            <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-10">

                <div class="bg-gray-800 p-5 rounded-xl shadow">

                    <p class="text-gray-400 text-sm mb-2">
                        User
                    </p>

                    <p class="text-3xl font-bold text-white">
                        {{ $totalUsers }}
                    </p>

                </div>

                <div class="bg-gray-800 p-5 rounded-xl shadow">

                    <p class="text-gray-400 text-sm mb-2">
                        Owner
                    </p>

                    <p class="text-3xl font-bold text-green-400">
                        {{ $totalOwners }}
                    </p>

                </div>

                <div class="bg-gray-800 p-5 rounded-xl shadow">

                    <p class="text-gray-400 text-sm mb-2">
                        Lapangan
                    </p>

                    <p class="text-3xl font-bold text-yellow-400">
                        {{ $totalLapangans }}
                    </p>

                </div>

                <div class="bg-gray-800 p-5 rounded-xl shadow">

                    <p class="text-gray-400 text-sm mb-2">
                        Jadwal
                    </p>

                    <p class="text-3xl font-bold text-blue-400">
                        {{ $totalJadwals }}
                    </p>

                </div>

                <div class="bg-gray-800 p-5 rounded-xl shadow">

                    <p class="text-gray-400 text-sm mb-2">
                        Booking
                    </p>

                    <p class="text-3xl font-bold text-purple-400">
                        {{ $totalBookings }}
                    </p>

                </div>

                <div class="bg-gray-800 p-5 rounded-xl shadow">

                    <p class="text-gray-400 text-sm mb-2">
                        Pendapatan
                    </p>

                    <p class="text-xl font-bold text-red-400">
                        Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                    </p>

                </div>

            </div>

            <!-- MENU -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6">

                <a href="{{ route('admin.users') }}"
                   class="bg-gray-800 p-8 rounded-xl shadow hover:bg-gray-700 hover:scale-105 transition">

                    <div class="text-5xl mb-4">
                        👥
                    </div>

                    <h2 class="text-2xl font-bold text-white mb-2">
                        Kelola User
                    </h2>

                    <p class="text-gray-400">
                        Kelola user, admin, dan owner.
                    </p>

                </a>

                <a href="{{ route('admin.lapangans') }}"
                   class="bg-gray-800 p-8 rounded-xl shadow hover:bg-gray-700 hover:scale-105 transition">

                    <div class="text-5xl mb-4">
                        🏟️
                    </div>

                    <h2 class="text-2xl font-bold text-white mb-2">
                        Kelola Lapangan
                    </h2>

                    <p class="text-gray-400">
                        Monitoring seluruh lapangan.
                    </p>

                </a>

                <a href="{{ route('admin.bookings') }}"
                   class="bg-gray-800 p-8 rounded-xl shadow hover:bg-gray-700 hover:scale-105 transition">

                    <div class="text-5xl mb-4">
                        📋
                    </div>

                    <h2 class="text-2xl font-bold text-white mb-2">
                        Monitoring Booking
                    </h2>

                    <p class="text-gray-400">
                        Lihat seluruh transaksi booking.
                    </p>

                </a>

                <a href="{{ route('admin.revenue') }}"
                   class="bg-gray-800 p-8 rounded-xl shadow hover:bg-gray-700 hover:scale-105 transition">

                    <div class="text-5xl mb-4">
                        💰
                    </div>

                    <h2 class="text-2xl font-bold text-white mb-2">
                        Laporan Pendapatan
                    </h2>

                    <p class="text-gray-400">
                        Pendapatan owner dan komisi AyoGerak.
                    </p>

                </a>

                <a href="{{ route('admin.mitra.index') }}"
                   class="bg-gray-800 p-8 rounded-xl shadow hover:bg-gray-700 hover:scale-105 transition">

                    <div class="text-5xl mb-4">
                        🤝
                    </div>

                    <h2 class="text-2xl font-bold text-white mb-2">
                        Pengajuan Mitra
                    </h2>

                    <p class="text-gray-400">
                        Review dan verifikasi calon mitra lapangan.
                    </p>

                </a>

            </div>

        </div>

    </div>

</x-app-layout>