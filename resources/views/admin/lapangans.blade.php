<x-app-layout>

    <div class="min-h-screen bg-gray-900 py-10">

        <div class="max-w-7xl mx-auto px-6">

            {{-- Header --}}
            <div class="flex justify-between items-center mb-8">

                <div>
                    <h1 class="text-4xl font-bold text-white">
                        Kelola Lapangan
                    </h1>

                    <p class="text-gray-400 mt-2">
                        Tambah, edit, dan hapus data lapangan olahraga.
                    </p>
                </div>

                <div class="flex gap-3">

                    <a href="{{ route('admin.dashboard') }}"
                       class="bg-indigo-600 hover:bg-indigo-500 text-white px-5 py-3 rounded-xl">
                        Dashboard Admin
                    </a>

                    <a href="{{ route('admin.lapangans.create') }}"
                       class="bg-green-600 hover:bg-green-500 text-white px-5 py-3 rounded-xl">
                        + Tambah Lapangan
                    </a>

                </div>

            </div>

            {{-- Alert Success --}}
            @if(session('success'))

                <div class="mb-6 bg-green-600 text-white px-5 py-4 rounded-xl">
                    {{ session('success') }}
                </div>

            @endif

            {{-- Table --}}
            <div class="bg-gray-800 rounded-2xl overflow-hidden shadow">

                <table class="w-full">

                    <thead class="bg-gray-700 text-white">

                        <tr>
                            <th class="p-4 text-left">ID</th>
                            <th class="p-4 text-left">Nama Lapangan</th>
                            <th class="p-4 text-left">Olahraga</th>
                            <th class="p-4 text-left">Lokasi</th>
                            <th class="p-4 text-left">Alamat</th>
                            <th class="p-4 text-center">Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($lapangans as $lapangan)

                            <tr class="border-b border-gray-700">

                                <td class="p-4 text-gray-300">
                                    {{ $lapangan->id }}
                                </td>

                                <td class="p-4 text-white font-semibold">
                                    {{ $lapangan->nama_lapangan }}
                                </td>

                                <td class="p-4">

                                    <span class="bg-indigo-600 text-white px-3 py-1 rounded-full text-xs">
                                        {{ $lapangan->olahraga }}
                                    </span>

                                </td>

                                <td class="p-4 text-gray-300">
                                    {{ $lapangan->lokasi }}
                                </td>

                                <td class="p-4 text-gray-300">
                                    {{ $lapangan->alamat }}
                                </td>

                                <td class="p-4">

                                    <div class="flex justify-center gap-2">

                                        <a href="{{ route('admin.lapangans.edit', $lapangan->id) }}"
                                           class="bg-yellow-500 hover:bg-yellow-400 text-white px-3 py-2 rounded-lg text-sm">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.lapangans.delete', $lapangan->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus lapangan ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                class="bg-red-600 hover:bg-red-500 text-white px-3 py-2 rounded-lg text-sm">
                                                Hapus
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="6"
                                    class="p-6 text-center text-gray-400">
                                    Belum ada data lapangan.
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</x-app-layout>