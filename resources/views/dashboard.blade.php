<x-app-layout>

    <div class="min-h-screen bg-gray-900 py-10">

        <div class="max-w-6xl mx-auto px-6">

            <div class="mb-8">

                <h1 class="text-4xl font-bold text-white mb-2">
                    Dashboard AyoGerak
                </h1>

                <p class="text-gray-400">
                    Temukan lapangan olahraga, lakukan booking, dan pantau aktivitas olahraga kamu.
                </p>

            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">

                <div class="bg-gray-800 p-6 rounded-xl shadow">

                    <p class="text-gray-400 text-sm mb-2">
                        Total Lapangan
                    </p>

                    <p class="text-3xl font-bold text-white">
                        {{ \App\Models\Lapangan::count() }}
                    </p>

                </div>

                <div class="bg-gray-800 p-6 rounded-xl shadow">

                    <p class="text-gray-400 text-sm mb-2">
                        Jadwal Aktif
                    </p>

                    <p class="text-3xl font-bold text-white">
                        {{ \App\Models\Jadwal::where('status', 'aktif')->count() }}
                    </p>

                </div>

                <div class="bg-gray-800 p-6 rounded-xl shadow">

                    <p class="text-gray-400 text-sm mb-2">
                        Booking Saya
                    </p>

                    <p class="text-3xl font-bold text-white">
                        {{ \App\Models\Booking::where('user_id', auth()->id())->count() }}
                    </p>

                </div>

            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6">

                <a href="{{ route('lapangans.index') }}"
                   class="bg-gray-800 p-8 rounded-xl shadow hover:bg-gray-700 hover:scale-105 transition">

                    <div class="text-5xl mb-4">
                        🏟️
                    </div>

                    <h2 class="text-2xl font-bold text-white mb-2">
                        Lapangan
                    </h2>

                    <p class="text-gray-400">
                        Lihat seluruh lapangan yang tersedia.
                    </p>

                </a>

                <a href="{{ route('jadwals.index') }}"
                   class="bg-gray-800 p-8 rounded-xl shadow hover:bg-gray-700 hover:scale-105 transition">

                    <div class="text-5xl mb-4">
                        📅
                    </div>

                    <h2 class="text-2xl font-bold text-white mb-2">
                        Jadwal
                    </h2>

                    <p class="text-gray-400">
                        Cari jadwal olahraga dan lakukan booking.
                    </p>

                </a>

                <a href="{{ route('bookings.index') }}"
                   class="bg-gray-800 p-8 rounded-xl shadow hover:bg-gray-700 hover:scale-105 transition">

                    <div class="text-5xl mb-4">
                        📋
                    </div>

                    <h2 class="text-2xl font-bold text-white mb-2">
                        Booking Saya
                    </h2>

                    <p class="text-gray-400">
                        Lihat status seluruh booking.
                    </p>

                </a>

                <a href="{{ route('profile.edit') }}"
                   class="bg-gray-800 p-8 rounded-xl shadow hover:bg-gray-700 hover:scale-105 transition">

                    <div class="text-5xl mb-4">
                        👤
                    </div>

                    <h2 class="text-2xl font-bold text-white mb-2">
                        Profile
                    </h2>

                    <p class="text-gray-400">
                        Kelola akun kamu.
                    </p>

                </a>

                @if (auth()->user()->role === 'user')

                    <a href="{{ route('mitra.create') }}"
                       class="bg-gray-800 p-8 rounded-xl shadow hover:bg-gray-700 hover:scale-105 transition">

                        <div class="text-5xl mb-4">
                            🤝
                        </div>

                        <h2 class="text-2xl font-bold text-white mb-2">
                            Jadi Mitra
                        </h2>

                        <p class="text-gray-400">
                            Daftarkan lapangan olahraga dan mulai menjadi partner AyoGerak.
                        </p>

                    </a>

                @endif

                @if (auth()->user()->role === 'owner')

                    <a href="{{ route('owner.dashboard') }}"
                       class="bg-gray-800 p-8 rounded-xl shadow hover:bg-gray-700 hover:scale-105 transition">

                        <div class="text-5xl mb-4">
                            🏢
                        </div>

                        <h2 class="text-2xl font-bold text-white mb-2">
                            Dashboard Owner
                        </h2>

                        <p class="text-gray-400">
                            Kelola lapangan, jadwal, dan booking pelanggan.
                        </p>

                    </a>

                @endif

                @if (auth()->user()->role === 'admin')

                    <a href="{{ route('admin.dashboard') }}"
                       class="bg-gray-800 p-8 rounded-xl shadow hover:bg-gray-700 hover:scale-105 transition">

                        <div class="text-5xl mb-4">
                            🛡️
                        </div>

                        <h2 class="text-2xl font-bold text-white mb-2">
                            Dashboard Admin
                        </h2>

                        <p class="text-gray-400">
                            Kelola user, mitra, lapangan, booking, dan pendapatan.
                        </p>

                    </a>

                @endif

            </div>

        </div>

    </div>

</x-app-layout>