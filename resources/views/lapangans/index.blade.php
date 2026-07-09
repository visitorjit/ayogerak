<x-app-layout>

    <div class="min-h-screen bg-gray-900 py-10">

        <div class="max-w-7xl mx-auto px-6">

            <!-- HEADER -->
            <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4 mb-8">

                <div>

                    <h1 class="text-3xl font-bold text-white">
                        Daftar Lapangan
                    </h1>

                    <p class="text-gray-400 mt-2">
                        Temukan lapangan olahraga yang tersedia di AyoGerak.
                    </p>

                </div>

                <a href="{{ route('dashboard') }}"
                   class="bg-indigo-600 hover:bg-indigo-500 text-white px-4 py-2 rounded-lg">

                    Dashboard

                </a>

            </div>

            <!-- LIST LAPANGAN -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                @forelse ($lapangans as $lapangan)

                    <div class="bg-gray-800 rounded-xl p-6 shadow hover:bg-gray-700 hover:scale-105 transition">

                        <div class="text-5xl mb-4">
                            🏟️
                        </div>

                        <h2 class="text-2xl font-bold text-white mb-2">
                            {{ $lapangan->nama_lapangan }}
                        </h2>

                        <span class="inline-block bg-indigo-600 text-white text-xs px-3 py-1 rounded-full mb-4">
                            {{ $lapangan->olahraga }}
                        </span>

                        <div class="space-y-3 mb-5">

                            <p class="text-gray-300 text-sm">
                                <span class="font-semibold text-white">
                                    Lokasi:
                                </span>
                                {{ $lapangan->lokasi }}
                            </p>

                            <p class="text-gray-400 text-sm leading-relaxed">
                                <span class="font-semibold text-white">
                                    Alamat:
                                </span>
                                {{ $lapangan->alamat }}
                            </p>

                            @if ($lapangan->owner)

                                <p class="text-gray-400 text-sm">
                                    <span class="font-semibold text-white">
                                        Owner:
                                    </span>
                                    {{ $lapangan->owner->name }}
                                </p>

                            @endif

                        </div>

                        <div class="flex flex-wrap gap-3">

                            <a href="{{ route('jadwals.index') }}"
                               class="bg-indigo-600 hover:bg-indigo-500 text-white px-4 py-2 rounded-lg text-sm">

                                Lihat Jadwal

                            </a>

                            @if ($lapangan->google_maps)

                                <a href="{{ $lapangan->google_maps }}"
                                   target="_blank"
                                   class="bg-green-600 hover:bg-green-500 text-white px-4 py-2 rounded-lg text-sm">

                                    Buka Maps

                                </a>

                            @else

                                <span class="bg-gray-600 text-gray-300 px-4 py-2 rounded-lg text-sm">
                                    Maps Belum Tersedia
                                </span>

                            @endif

                        </div>

                    </div>

                @empty

                    <div class="col-span-full bg-gray-800 rounded-xl p-10 text-center">

                        <div class="text-6xl mb-4">
                            🏟️
                        </div>

                        <h2 class="text-2xl font-bold text-white mb-2">
                            Belum Ada Lapangan
                        </h2>

                        <p class="text-gray-400">
                            Saat ini belum ada lapangan yang tersedia di AyoGerak.
                        </p>

                    </div>

                @endforelse

            </div>

        </div>

    </div>

</x-app-layout>