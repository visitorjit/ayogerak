<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>AyoGerak</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-950 text-white overflow-x-hidden">

    <!-- BACKGROUND GLOW -->
    <div class="fixed top-0 right-0 w-96 h-96 bg-indigo-600/20 blur-3xl rounded-full"></div>
    <div class="fixed bottom-0 left-0 w-96 h-96 bg-purple-600/20 blur-3xl rounded-full"></div>

    <!-- NAVBAR -->
    <nav class="border-b border-gray-800 backdrop-blur-md sticky top-0 z-50 bg-gray-950/90">

        <div class="max-w-7xl mx-auto px-6 py-5 flex justify-between items-center">

            <h1 class="text-3xl font-bold">
                🏸 <span class="text-indigo-500">AyoGerak</span>
            </h1>

            <div class="flex items-center gap-4">

                <a href="{{ route('login') }}"
                   class="text-gray-300 hover:text-white transition">
                    Login
                </a>

                <a href="{{ route('register') }}"
                   class="bg-indigo-600 hover:bg-indigo-500 px-5 py-2 rounded-lg transition text-white">
                    Register
                </a>

            </div>

        </div>

    </nav>

    <!-- HERO -->
    <section class="relative max-w-7xl mx-auto px-6 py-24">

        <div class="grid lg:grid-cols-2 gap-16 items-center">

            <div>

                <div class="inline-block mb-6 px-4 py-2 rounded-full border border-indigo-500/40 bg-indigo-500/10 text-indigo-300 text-sm">
                    Platform Komunitas & Booking Olahraga
                </div>

                <h1 class="text-5xl lg:text-7xl font-bold leading-tight mb-8">

                    Temukan Teman,
                    Komunitas &

                    <span class="block bg-gradient-to-r from-indigo-400 via-purple-400 to-blue-400 bg-clip-text text-transparent">
                        Lapangan Terbaikmu
                    </span>

                </h1>

                <p class="text-gray-400 text-xl leading-relaxed mb-10">

                    AyoGerak menghubungkan pemain, komunitas olahraga,
                    dan pemilik lapangan dalam satu platform digital.
                    Cari teman bermain, gabung komunitas, serta booking
                    lapangan dengan lebih mudah dan cepat.

                </p>

                <div class="flex flex-wrap gap-4">

                    <a href="{{ route('register') }}"
                       class="bg-indigo-600 hover:bg-indigo-500 px-8 py-4 rounded-xl font-semibold text-lg transition">
                        🚀 Mulai Booking
                    </a>

                    <a href="{{ route('login') }}"
                       class="border border-gray-700 hover:border-indigo-500 px-8 py-4 rounded-xl text-lg transition">
                        Login
                    </a>

                </div>

                <!-- STATS -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mt-16">

                    <div>
                        <h3 class="text-3xl font-bold text-indigo-400">
                            500+
                        </h3>
                        <p class="text-gray-400">
                            Pengguna
                        </p>
                    </div>

                    <div>
                        <h3 class="text-3xl font-bold text-green-400">
                            150+
                        </h3>
                        <p class="text-gray-400">
                            Lapangan
                        </p>
                    </div>

                    <div>
                        <h3 class="text-3xl font-bold text-yellow-400">
                            1000+
                        </h3>
                        <p class="text-gray-400">
                            Booking
                        </p>
                    </div>

                    <div>
                        <h3 class="text-3xl font-bold text-purple-400">
                            25+
                        </h3>
                        <p class="text-gray-400">
                            Komunitas
                        </p>
                    </div>

                </div>

            </div>

            <div>

                <div class="bg-gray-900/70 backdrop-blur-md border border-gray-800 rounded-3xl p-8 shadow-2xl">

                    <div class="text-center mb-8">

                        <div class="text-7xl mb-4">
                            🏟️
                        </div>

                        <h2 class="text-3xl font-bold">
                            Booking Lebih Mudah
                        </h2>

                        <p class="text-gray-400 mt-3">
                            Semua kebutuhan olahraga dalam satu platform.
                        </p>

                    </div>

                    <div class="space-y-4">

                        <div class="bg-gray-800 p-5 rounded-xl flex justify-between items-center">
                            <span>📍 Lapangan Terdekat</span>
                            <span class="text-green-400">Aktif</span>
                        </div>

                        <div class="bg-gray-800 p-5 rounded-xl flex justify-between items-center">
                            <span>📅 Jadwal Real-Time</span>
                            <span class="text-blue-400">Online</span>
                        </div>

                        <div class="bg-gray-800 p-5 rounded-xl flex justify-between items-center">
                            <span>✅ Booking Mudah</span>
                            <span class="text-yellow-400">Cepat</span>
                        </div>

                        <div class="bg-gray-800 p-5 rounded-xl flex justify-between items-center">
                            <span>👥 Komunitas Aktif</span>
                            <span class="text-purple-400">Aktif</span>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- CARA KERJA -->
    <section class="max-w-7xl mx-auto px-6 py-20">

        <h2 class="text-4xl font-bold text-center mb-14">
            Cara Kerja AyoGerak
        </h2>

        <div class="grid md:grid-cols-4 gap-8">

            <div class="bg-gray-900 border border-gray-800 rounded-2xl p-8 text-center">
                <div class="text-5xl mb-4">🏟️</div>
                <h3 class="font-bold text-xl mb-3">Cari Lapangan</h3>
                <p class="text-gray-400">Pilih lapangan olahraga favoritmu.</p>
            </div>

            <div class="bg-gray-900 border border-gray-800 rounded-2xl p-8 text-center">
                <div class="text-5xl mb-4">📅</div>
                <h3 class="font-bold text-xl mb-3">Pilih Jadwal</h3>
                <p class="text-gray-400">Lihat slot yang masih tersedia.</p>
            </div>

            <div class="bg-gray-900 border border-gray-800 rounded-2xl p-8 text-center">
                <div class="text-5xl mb-4">✅</div>
                <h3 class="font-bold text-xl mb-3">Booking</h3>
                <p class="text-gray-400">Lakukan pemesanan secara online.</p>
            </div>

            <div class="bg-gray-900 border border-gray-800 rounded-2xl p-8 text-center">
                <div class="text-5xl mb-4">🏸</div>
                <h3 class="font-bold text-xl mb-3">Mulai Bermain</h3>
                <p class="text-gray-400">Datang sesuai jadwal dan bermain.</p>
            </div>

        </div>

    </section>

    <!-- KEUNGGULAN -->
    <section class="max-w-7xl mx-auto px-6 py-20">

        <h2 class="text-4xl font-bold text-center mb-14">
            Kenapa Memilih AyoGerak?
        </h2>

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">

            <div class="bg-gray-900 border border-gray-800 rounded-2xl p-8">
                <div class="text-5xl mb-4">💻</div>
                <h3 class="font-bold text-xl mb-3">Booking Online</h3>
                <p class="text-gray-400">Pemesanan dapat dilakukan kapan saja.</p>
            </div>

            <div class="bg-gray-900 border border-gray-800 rounded-2xl p-8">
                <div class="text-5xl mb-4">📅</div>
                <h3 class="font-bold text-xl mb-3">Jadwal Real-Time</h3>
                <p class="text-gray-400">Ketersediaan slot selalu diperbarui.</p>
            </div>

            <div class="bg-gray-900 border border-gray-800 rounded-2xl p-8">
                <div class="text-5xl mb-4">🛡️</div>
                <h3 class="font-bold text-xl mb-3">Mitra Terpercaya</h3>
                <p class="text-gray-400">Dikelola oleh owner yang terverifikasi.</p>
            </div>

            <div class="bg-gray-900 border border-gray-800 rounded-2xl p-8">
                <div class="text-5xl mb-4">📍</div>
                <h3 class="font-bold text-xl mb-3">Banyak Pilihan</h3>
                <p class="text-gray-400">Tersedia berbagai lapangan olahraga.</p>
            </div>

        </div>

    </section>

    <!-- TARGET USER -->
    <section class="max-w-7xl mx-auto px-6 py-20">

        <h2 class="text-4xl font-bold text-center mb-14">
            Untuk Siapa AyoGerak?
        </h2>

        <div class="grid md:grid-cols-3 gap-8">

            <div class="bg-gray-900 border border-gray-800 rounded-2xl p-8">

                <div class="text-5xl mb-4">
                    🏃
                </div>

                <h3 class="font-bold text-xl mb-3">
                    Pemain
                </h3>

                <p class="text-gray-400">
                    Cari teman olahraga, komunitas, dan lapangan terdekat.
                </p>

            </div>

            <div class="bg-gray-900 border border-gray-800 rounded-2xl p-8">

                <div class="text-5xl mb-4">
                    👥
                </div>

                <h3 class="font-bold text-xl mb-3">
                    Komunitas
                </h3>

                <p class="text-gray-400">
                    Kelola anggota dan jadwal kegiatan olahraga komunitas.
                </p>

            </div>

            <div class="bg-gray-900 border border-gray-800 rounded-2xl p-8">

                <div class="text-5xl mb-4">
                    🏟️
                </div>

                <h3 class="font-bold text-xl mb-3">
                    Mitra Lapangan
                </h3>

                <p class="text-gray-400">
                    Kelola booking dan promosikan lapangan kepada pengguna.
                </p>

            </div>

        </div>

    </section>

    <!-- CTA -->
    <section class="max-w-5xl mx-auto px-6 py-20 text-center">

        <div class="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-3xl p-12">

            <h2 class="text-4xl font-bold mb-4">
                Siap Memulai?
            </h2>

            <p class="text-lg mb-8 text-gray-100">
                Temukan lapangan dan jadwal olahraga favoritmu sekarang juga.
            </p>

            <a href="{{ route('register') }}"
               class="bg-white text-indigo-700 px-8 py-4 rounded-xl font-bold hover:bg-gray-200 transition">
                Daftar Sekarang
            </a>

        </div>

    </section>

    <!-- FOOTER -->
    <footer class="border-t border-gray-800 py-8 text-center text-gray-500">

        © 2026 AyoGerak - Platform Komunitas dan Booking Olahraga Digital

    </footer>

</body>
</html>