<x-app-layout>

<div class="min-h-screen bg-gray-900 py-10">

    <div class="max-w-7xl mx-auto px-6">

        <!-- HEADER -->
        <div class="flex justify-between items-center mb-8">

            <h1 class="text-3xl font-bold text-white">
                Lapangan Saya
            </h1>

            <div class="flex gap-3">

                <a href="{{ route('owner.lapangans.create') }}"
                   class="bg-green-600 hover:bg-green-500 text-white px-4 py-2 rounded-lg transition">

                    + Tambah Lapangan

                </a>

                <a href="{{ route('owner.dashboard') }}"
                   class="bg-indigo-600 hover:bg-indigo-500 text-white px-4 py-2 rounded-lg transition">

                    Dashboard Owner

                </a>

            </div>

        </div>

        <!-- TABEL LAPANGAN -->
        <div class="bg-gray-800 rounded-xl overflow-hidden shadow">

            <table class="w-full">

                <thead class="bg-gray-700 text-white">

                    <tr>

                        <th class="p-4 text-left">
                            Nama Lapangan
                        </th>

                        <th class="p-4 text-left">
                            Olahraga
                        </th>

                        <th class="p-4 text-left">
                            Lokasi
                        </th>

                        <th class="p-4 text-left">
                            Alamat
                        </th>

                        <th class="p-4 text-left">
                            Aksi
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($lapangans as $lapangan)

                        <tr class="border-b border-gray-700 hover:bg-gray-750">

                            <td class="p-4 text-white">
                                {{ $lapangan->nama_lapangan }}
                            </td>

                            <td class="p-4 text-gray-300">
                                {{ $lapangan->olahraga }}
                            </td>

                            <td class="p-4 text-gray-300">
                                {{ $lapangan->lokasi }}
                            </td>

                            <td class="p-4 text-gray-300">
                                {{ $lapangan->alamat }}
                            </td>

                            <td class="p-4">

                                <div class="flex gap-2">

                                    <a href="{{ route('owner.lapangans.edit', $lapangan->id) }}"
                                       class="bg-yellow-600 hover:bg-yellow-500 text-white px-3 py-2 rounded transition">

                                        Edit

                                    </a>

                                    <form method="POST"
                                          action="{{ route('owner.lapangans.delete', $lapangan->id) }}">

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            onclick="return confirm('Yakin ingin menghapus lapangan ini?')"
                                            class="bg-red-600 hover:bg-red-500 text-white px-3 py-2 rounded transition">

                                            Hapus

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="5"
                                class="p-10 text-center">

                                <div class="flex flex-col items-center">

                                    <div class="text-6xl mb-3">
                                        🏟️
                                    </div>

                                    <h3 class="text-xl font-semibold text-white mb-2">
                                        Belum Ada Lapangan
                                    </h3>

                                    <p class="text-gray-400 mb-5">
                                        Tambahkan lapangan pertama Anda untuk mulai menerima booking.
                                    </p>

                                    <a href="{{ route('owner.lapangans.create') }}"
                                       class="bg-green-600 hover:bg-green-500 px-5 py-3 rounded-lg text-white">

                                        + Tambah Lapangan

                                    </a>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

</x-app-layout>
