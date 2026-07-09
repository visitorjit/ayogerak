<x-app-layout>

    <div class="min-h-screen bg-gray-900 py-10">

        <div class="max-w-6xl mx-auto px-6">

            <div class="flex justify-between items-center mb-8">

                <h1 class="text-3xl font-bold text-white">
                    Kelola Room
                </h1>

                <a href="{{ route('admin.dashboard') }}"
                   class="bg-indigo-600 hover:bg-indigo-500 text-white px-4 py-2 rounded-lg">
                    Dashboard Admin
                </a>

            </div>

            @if(session('success'))
                <div class="bg-green-500 text-white p-4 rounded-lg mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-gray-800 rounded-xl overflow-hidden">

                <table class="w-full">

                    <thead class="bg-gray-700 text-white">

                        <tr>
                            <th class="p-4 text-left">ID</th>
                            <th class="p-4 text-left">Nama Room</th>
                            <th class="p-4 text-left">Owner</th>
                            <th class="p-4 text-left">Olahraga</th>
                            <th class="p-4 text-left">Slot</th>
                            <th class="p-4 text-left">Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($rooms as $room)

                            <tr class="border-b border-gray-700">

                                <td class="p-4 text-gray-300">
                                    {{ $room->id }}
                                </td>

                                <td class="p-4 text-white">
                                    {{ $room->nama_room }}
                                </td>

                                <td class="p-4 text-gray-300">
                                    {{ $room->user->name }}
                                </td>

                                <td class="p-4 text-gray-300">
                                    {{ $room->olahraga }}
                                </td>

                                <td class="p-4 text-gray-300">
                                    {{ $room->slot }}
                                </td>

                                <td class="p-4">

                                    <form
                                        action="{{ route('admin.rooms.delete', $room->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus room ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            class="bg-red-600 hover:bg-red-500 text-white px-3 py-2 rounded text-xs">
                                            Hapus
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6"
                                    class="p-6 text-center text-gray-400">
                                    Belum ada room.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</x-app-layout>