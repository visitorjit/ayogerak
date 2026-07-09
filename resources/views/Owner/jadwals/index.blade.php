<x-app-layout>

    <div class="min-h-screen bg-gray-900 py-10">

        <div class="max-w-7xl mx-auto px-6">

            <div class="flex justify-between items-center mb-8">

                <h1 class="text-3xl font-bold text-white">
                    Jadwal Saya
                </h1>

                    <div class="flex gap-3">

                        <a href="{{ route('owner.jadwals.create') }}"
                            class="bg-green-600 hover:bg-green-500 text-white px-4 py-2 rounded-lg">

                            Tambah Jadwal

                        </a>

                        <a href="{{ route('owner.dashboard') }}"
                            class="bg-indigo-600 hover:bg-indigo-500 text-white px-4 py-2 rounded-lg">

                        Dashboard Owner

                    </a>

                </div> 

            </div>

            <div class="bg-gray-800 rounded-xl overflow-hidden shadow">

                <table class="w-full">

                    <thead class="bg-gray-700 text-white">

                        <tr>
                            <th class="p-4 text-left">Lapangan</th>
                            <th class="p-4 text-left">Tanggal</th>
                            <th class="p-4 text-left">Jam</th>
                            <th class="p-4 text-left">Kuota</th>
                            <th class="p-4 text-left">Slot</th>
                            <th class="p-4 text-left">Harga</th>
                            <th class="p-4 text-left">Status</th>
                            <th class="p-4 text-left">Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($jadwals as $jadwal)

                            <tr class="border-b border-gray-700">

                                <td class="p-4 text-white">
                                    {{ $jadwal->lapangan->nama_lapangan }}
                                </td>

                                <td class="p-4 text-gray-300">
                                    {{ $jadwal->tanggal }}
                                </td>

                                <td class="p-4 text-gray-300">
                                    {{ $jadwal->jam_mulai }}
                                    -
                                    {{ $jadwal->jam_selesai }}
                                </td>

                                <td class="p-4 text-gray-300">
                                    {{ $jadwal->kuota }}
                                </td>

                                <td class="p-4 text-gray-300">
                                    {{ $jadwal->slot_tersedia }}
                                </td>

                                <td class="p-4 text-gray-300">
                                    Rp {{ number_format($jadwal->harga_per_orang,0,',','.') }}
                                </td>

                                <td class="p-4 text-green-400">
                                    {{ ucfirst($jadwal->status) }}
                                </td>

                                <td class="p-4">

    <div class="flex gap-2">

        <a href="{{ route('owner.jadwals.edit', $jadwal->id) }}"
           class="bg-yellow-600 hover:bg-yellow-500 text-white px-3 py-2 rounded text-xs">

            Edit

        </a>

        <form
            action="{{ route('owner.jadwals.delete', $jadwal->id) }}"
            method="POST"
            onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">

            @csrf
            @method('DELETE')

            <button
                type="submit"
                class="bg-red-600 hover:bg-red-500 text-white px-3 py-2 rounded text-xs">

                Hapus

            </button>

        </form>

    </div>

</td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="8"
                                    class="p-6 text-center text-gray-400">

                                    Belum ada jadwal.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</x-app-layout>