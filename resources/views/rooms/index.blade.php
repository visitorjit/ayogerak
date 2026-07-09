<x-app-layout>

    <div class="min-h-screen bg-gray-900 py-10">

        <div class="max-w-5xl mx-auto px-6">

            {{-- ALERT --}}
            @if(session('success'))
                <div class="bg-green-500 text-white p-3 rounded-lg mb-4 shadow">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-500 text-white p-3 rounded-lg mb-4 shadow">
                    {{ session('error') }}
                </div>
            @endif

            {{-- HEADER --}}
            <div class="flex justify-between items-center mb-8">

                <h1 class="text-3xl font-bold text-white">
                    Daftar Room AyoGerak
                </h1>

                <a href="{{ route('rooms.create') }}"
                   class="bg-green-600 hover:bg-green-500 text-white px-4 py-2 rounded-lg shadow transition">
                    + Buat Room
                </a>

            </div>

            {{-- LIST ROOM --}}
            @forelse($rooms as $room)

                @php

                    $joined = \App\Models\RoomMember::where('room_id', $room->id)
                        ->where('user_id', auth()->id())
                        ->where('status', 'active')
                        ->exists();

                    $sisaSlot = $room->slot - $room->members->count();

                @endphp

                <div class="bg-gray-800 p-5 rounded-xl shadow mb-5 hover:shadow-xl transition duration-200">

                    <div class="flex justify-between items-start">

                        {{-- INFO ROOM --}}
                        <div class="w-full">

                            <h3 class="text-xl font-semibold text-white mb-2">
                                {{ $room->nama_room }}
                            </h3>

                            <p class="text-sm text-gray-400 mb-2">
                                👤 Dibuat oleh:
                                <span class="text-indigo-400 font-semibold">
                                    {{ $room->user->name }}
                                </span>
                            </p>

                            <span class="inline-block bg-indigo-600 text-white text-xs px-3 py-1 rounded-full mb-3">
                                {{ $room->olahraga }}
                            </span>

                            <p class="text-gray-400 text-sm mb-1">
                                📍 {{ $room->lokasi }}
                            </p>

                            <p class="text-gray-500 text-sm">
                                ⏰ {{ \Carbon\Carbon::parse($room->waktu)->format('d M Y, H:i') }}
                            </p>

                            {{-- MEMBER ROOM --}}
                            <div class="mt-4">

                                <p class="text-sm text-gray-400 mb-2">
                                    👥 Member Room
                                </p>

                                <div class="flex flex-wrap gap-2">

                                    @forelse($room->members as $member)

                                        <span class="bg-gray-700 text-white text-xs px-3 py-1 rounded-full">
                                            {{ $member->user->name }}
                                        </span>

                                    @empty

                                        <span class="text-gray-500 text-sm">
                                            Belum ada member
                                        </span>

                                    @endforelse

                                </div>

                            </div>

                        </div>

                        {{-- SLOT --}}
                        <div class="text-right ml-4">

                            <p class="text-indigo-400 font-bold text-2xl">
                                {{ $sisaSlot }}
                            </p>

                            <p class="text-gray-500 text-xs">
                                slot tersisa
                            </p>

                        </div>

                    </div>

                    {{-- ACTION --}}
                    <div class="mt-5 flex justify-end gap-2">

                        {{-- OWNER ROOM --}}
                        @if($room->user_id == auth()->id())

                            <a href="{{ route('rooms.edit', $room->id) }}"
                               class="bg-yellow-500 hover:bg-yellow-400 text-white px-4 py-2 rounded text-sm transition">
                                Edit Room
                            </a>

                            <form action="{{ route('rooms.destroy', $room->id) }}"
                                  method="POST">

                                @csrf
                                @method('DELETE')

                                <button
                                    onclick="return confirm('Yakin ingin menghapus room ini?')"
                                    class="bg-red-700 hover:bg-red-600 text-white px-4 py-2 rounded text-sm transition">
                                    Delete Room
                                </button>

                            </form>

                        @endif

                        {{-- MEMBER ROOM --}}
                        @if($joined)

                            <form action="{{ route('rooms.leave', $room->id) }}"
                                  method="POST">

                                @csrf
                                @method('DELETE')

                                <button
                                    class="bg-red-500 hover:bg-red-400 text-white px-4 py-2 rounded text-sm transition">
                                    Leave Room
                                </button>

                            </form>

                        @elseif($sisaSlot <= 0)

                            <button
                                class="bg-gray-500 text-white px-4 py-2 rounded text-sm cursor-not-allowed">
                                Penuh
                            </button>

                        @else

                            <form action="{{ route('rooms.join', $room->id) }}"
                                  method="POST">

                                @csrf

                                <button
                                    class="bg-indigo-600 hover:bg-indigo-500 text-white px-4 py-2 rounded text-sm transition">
                                    Join Room
                                </button>

                            </form>

                        @endif

                    </div>

                </div>

            @empty

                {{-- EMPTY STATE --}}
                <div class="text-center mt-20">

                    <p class="text-gray-400 text-lg mb-4">
                        😢 Belum ada room tersedia
                    </p>

                    <a href="{{ route('rooms.create') }}"
                       class="bg-green-600 hover:bg-green-500 text-white px-5 py-2 rounded-lg">
                        + Buat Room Pertama
                    </a>

                </div>

            @endforelse

        </div>

    </div>

</x-app-layout>