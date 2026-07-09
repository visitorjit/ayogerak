<x-app-layout>

    <div class="min-h-screen bg-gray-900 py-10">

        <div class="max-w-2xl mx-auto px-6">

            <div class="bg-gray-800 rounded-2xl shadow-lg p-8">

                <h1 class="text-3xl font-bold text-white mb-8 text-center">
                    Edit Room
                </h1>

                <form action="{{ route('rooms.update', $room->id) }}" method="POST">

                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="text-gray-300 block mb-2">
                            Nama Room
                        </label>

                        <input type="text"
                               name="nama_room"
                               value="{{ $room->nama_room }}"
                               class="w-full rounded-lg bg-gray-700 border-gray-600 text-white">
                    </div>

                    <div class="mb-4">
                        <label class="text-gray-300 block mb-2">
                            Olahraga
                        </label>

                        <input type="text"
                               name="olahraga"
                               value="{{ $room->olahraga }}"
                               class="w-full rounded-lg bg-gray-700 border-gray-600 text-white">
                    </div>

                    <div class="mb-4">
                        <label class="text-gray-300 block mb-2">
                            Lokasi
                        </label>

                        <input type="text"
                               name="lokasi"
                               value="{{ $room->lokasi }}"
                               class="w-full rounded-lg bg-gray-700 border-gray-600 text-white">
                    </div>

                    <div class="mb-4">
                        <label class="text-gray-300 block mb-2">
                            Waktu
                        </label>

                        <input type="datetime-local"
                               name="waktu"
                               value="{{ \Carbon\Carbon::parse($room->waktu)->format('Y-m-d\TH:i') }}"
                               class="w-full rounded-lg bg-gray-700 border-gray-600 text-white">
                    </div>

                    <div class="mb-6">
                        <label class="text-gray-300 block mb-2">
                            Slot
                        </label>

                        <input type="number"
                               name="slot"
                               value="{{ $room->slot }}"
                               class="w-full rounded-lg bg-gray-700 border-gray-600 text-white">
                    </div>

                    <div class="flex justify-between">

                        <a href="{{ route('rooms.index') }}"
                           class="text-gray-400 hover:text-white">
                            ← Kembali
                        </a>

                        <button
                            class="bg-indigo-600 hover:bg-indigo-500 text-white px-6 py-2 rounded-lg">
                            Update Room
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</x-app-layout>