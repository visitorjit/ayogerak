<x-app-layout>

    <div class="min-h-screen bg-gray-900 py-10">

        <div class="max-w-3xl mx-auto px-6">

            <!-- Header -->
            <div class="mb-8">

                <h1 class="text-4xl font-bold text-white">
                    Tambah Lapangan
                </h1>

                <p class="text-gray-400 mt-2">
                    Tambahkan data lapangan olahraga baru.
                </p>

            </div>

            <!-- Error Validation -->
            @if ($errors->any())

                <div class="bg-red-600 text-white p-4 rounded-xl mb-6">

                    <ul class="list-disc list-inside">

                        @foreach ($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            @endif

            <!-- Form -->
            <div class="bg-gray-800 rounded-2xl shadow p-8">

                <form action="{{ route('admin.lapangans.store') }}"
                      method="POST">

                    @csrf

                    <!-- Nama Lapangan -->
                    <div class="mb-5">

                        <label class="block text-white mb-2">
                            Nama Lapangan
                        </label>

                        <input
                            type="text"
                            name="nama_lapangan"
                            value="{{ old('nama_lapangan') }}"
                            class="w-full rounded-lg bg-gray-700 border-gray-600 text-white"
                            required>

                    </div>

                    <!-- Olahraga -->
                    <div class="mb-5">

                        <label class="block text-white mb-2">
                            Jenis Olahraga
                        </label>

                        <select
                            name="olahraga"
                            class="w-full rounded-lg bg-gray-700 border-gray-600 text-white"
                            required>

                            <option value="">Pilih Olahraga</option>

                            <option value="Badminton">Badminton</option>
                            <option value="Futsal">Futsal</option>
                            <option value="Sepak Bola">Sepak Bola</option>
                            <option value="Basket">Basket</option>
                            <option value="Voli">Voli</option>
                            <option value="Tenis">Tenis</option>

                        </select>

                    </div>

                    <!-- Lokasi -->
                    <div class="mb-5">

                        <label class="block text-white mb-2">
                            Lokasi
                        </label>

                        <input
                            type="text"
                            name="lokasi"
                            value="{{ old('lokasi') }}"
                            class="w-full rounded-lg bg-gray-700 border-gray-600 text-white"
                            required>

                    </div>

                    <!-- Alamat -->
                    <div class="mb-5">

                        <label class="block text-white mb-2">
                            Alamat Lengkap
                        </label>

                        <textarea
                            name="alamat"
                            rows="3"
                            class="w-full rounded-lg bg-gray-700 border-gray-600 text-white">{{ old('alamat') }}</textarea>

                    </div>

                    <!-- Google Maps -->
                    <div class="mb-6">

                        <label class="block text-white mb-2">
                            Link Google Maps
                        </label>

                        <input
                            type="text"
                            name="google_maps"
                            value="{{ old('google_maps') }}"
                            class="w-full rounded-lg bg-gray-700 border-gray-600 text-white">

                    </div>

                    <!-- Button -->
                    <div class="flex justify-end gap-3">

                        <a href="{{ route('admin.lapangans') }}"
                           class="bg-gray-600 hover:bg-gray-500 text-white px-5 py-3 rounded-xl">
                            Batal
                        </a>

                        <button
                            type="submit"
                            class="bg-green-600 hover:bg-green-500 text-white px-5 py-3 rounded-xl">

                            Simpan Lapangan

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</x-app-layout>
