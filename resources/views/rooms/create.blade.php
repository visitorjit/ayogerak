<x-app-layout>

    <div class="min-h-screen flex items-center justify-center bg-gray-900">

        <div class="w-full max-w-lg bg-gray-800 p-8 rounded-xl shadow-lg">

            <h2 class="text-2xl font-bold text-white mb-6 text-center">
                Buat Room AyoGerak
            </h2>

            <form action="{{ route('rooms.store') }}" method="POST">
                @csrf

                <!-- Nama Room -->
                <div class="mb-4">
                    <label class="block text-gray-300 mb-1">Nama Room</label>
                    <input type="text" name="nama_room"
                        class="w-full px-3 py-2 rounded bg-gray-700 text-white border border-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        placeholder="Contoh: Badminton Bekasi">
                </div>

                <!-- Olahraga -->
                <div class="mb-4">
                    <label class="block text-gray-300 mb-1">Olahraga</label>
                    <input type="text" name="olahraga"
                        class="w-full px-3 py-2 rounded bg-gray-700 text-white border border-gray-600"
                        placeholder="Badminton / Futsal / dll">
                </div>

                <!-- Lokasi -->
                <div class="mb-4">
                    <label class="block text-gray-300 mb-1">Lokasi</label>
                    <input type="text" name="lokasi"
                        class="w-full px-3 py-2 rounded bg-gray-700 text-white border border-gray-600"
                        placeholder="Bekasi">
                </div>

                <!-- Waktu -->
                <div class="mb-4">
                    <label class="block text-gray-300 mb-1">Waktu</label>
                    <input type="datetime-local" name="waktu"
                        class="w-full px-3 py-2 rounded bg-gray-700 text-white border border-gray-600">
                </div>

                <!-- Slot -->
                <div class="mb-6">
                    <label class="block text-gray-300 mb-1">Slot</label>
                    <input type="number" name="slot"
                        class="w-full px-3 py-2 rounded bg-gray-700 text-white border border-gray-600"
                        placeholder="6">
                </div>

                <!-- Button -->
                <div class="flex justify-between">
                    <a href="{{ route('rooms.index') }}"
                        class="text-gray-400 hover:text-white">
                        ← Kembali
                    </a>

                    <button type="submit"
                        class="bg-indigo-600 hover:bg-indigo-500 text-white px-4 py-2 rounded">
                        Simpan
                    </button>
                </div>

            </form>

        </div>

    </div>

</x-app-layout>