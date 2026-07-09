<x-app-layout>

    <div class="min-h-screen bg-gray-900 py-10">

        <div class="max-w-3xl mx-auto px-6">

            <div class="mb-8">

                <h1 class="text-4xl font-bold text-white">
                    Edit Lapangan
                </h1>

                <p class="text-gray-400 mt-2">
                    Ubah informasi lapangan olahraga.
                </p>

            </div>

            @if ($errors->any())

                <div class="bg-red-600 text-white p-4 rounded-xl mb-6">

                    <ul class="list-disc list-inside">

                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach

                    </ul>

                </div>

            @endif

            <div class="bg-gray-800 rounded-2xl shadow p-8">

                <form action="{{ route('admin.lapangans.update', $lapangan->id) }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    {{-- Nama Lapangan --}}
                    <div class="mb-5">

                        <label class="block text-white mb-2">
                            Nama Lapangan
                        </label>

                        <input
                            type="text"
                            name="nama_lapangan"
                            value="{{ old('nama_lapangan', $lapangan->nama_lapangan) }}"
                            class="w-full rounded-lg bg-gray-700 border-gray-600 text-white"
                            required>

                    </div>

                    {{-- Olahraga --}}
                    <div class="mb-5">

                        <label class="block text-white mb-2">
                            Jenis Olahraga
                        </label>

                        <select
                            name="olahraga"
                            class="w-full rounded-lg bg-gray-700 border-gray-600 text-white"
                            required>

                            <option value="Badminton"
                                {{ $lapangan->olahraga == 'Badminton' ? 'selected' : '' }}>
                                Badminton
                            </option>

                            <option value="Futsal"
                                {{ $lapangan->olahraga == 'Futsal' ? 'selected' : '' }}>
                                Futsal
                            </option>

                            <option value="Sepak Bola"
                                {{ $lapangan->olahraga == 'Sepak Bola' ? 'selected' : '' }}>
                                Sepak Bola
                            </option>

                            <option value="Basket"
                                {{ $lapangan->olahraga == 'Basket' ? 'selected' : '' }}>
                                Basket
                            </option>

                            <option value="Voli"
                                {{ $lapangan->olahraga == 'Voli' ? 'selected' : '' }}>
                                Voli
                            </option>

                            <option value="Tenis"
                                {{ $lapangan->olahraga == 'Tenis' ? 'selected' : '' }}>
                                Tenis
                            </option>

                        </select>

                    </div>

                    {{-- Lokasi --}}
                    <div class="mb-5">

                        <label class="block text-white mb-2">
                            Lokasi
                        </label>

                        <input
                            type="text"
                            name="lokasi"
                            value="{{ old('lokasi', $lapangan->lokasi) }}"
                            class="w-full rounded-lg bg-gray-700 border-gray-600 text-white"
                            required>

                    </div>

                    {{-- Alamat --}}
                    <div class="mb-5">

                        <label class="block text-white mb-2">
                            Alamat Lengkap
                        </label>

                        <textarea
                            name="alamat"
                            rows="3"
                            class="w-full rounded-lg bg-gray-700 border-gray-600 text-white">{{ old('alamat', $lapangan->alamat) }}</textarea>

                    </div>

                    {{-- Google Maps --}}
                    <div class="mb-6">

                        <label class="block text-white mb-2">
                            Link Google Maps
                        </label>

                        <input
                            type="text"
                            name="google_maps"
                            value="{{ old('google_maps', $lapangan->google_maps) }}"
                            class="w-full rounded-lg bg-gray-700 border-gray-600 text-white">

                    </div>

                    <div class="flex justify-end gap-3">

                        <a href="{{ route('admin.lapangans') }}"
                           class="bg-gray-600 hover:bg-gray-500 text-white px-5 py-3 rounded-xl">

                            Batal

                        </a>

                        <button
                            type="submit"
                            class="bg-yellow-500 hover:bg-yellow-400 text-white px-5 py-3 rounded-xl">

                            Update Lapangan

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</x-app-layout>