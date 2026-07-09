<x-app-layout>

<div class="min-h-screen bg-gray-900 py-10">

    <div class="max-w-3xl mx-auto px-6">

        <div class="bg-gray-800 rounded-xl p-8 shadow">

            <h1 class="text-3xl font-bold text-white mb-6">
                Edit Lapangan
            </h1>

            <form method="POST"
                  action="{{ route('owner.lapangans.update', $lapangan->id) }}">

                @csrf
                @method('PUT')

                <div class="space-y-5">

                    <div>
                        <label class="block text-white mb-2">
                            Nama Lapangan
                        </label>

                        <input
                            type="text"
                            name="nama_lapangan"
                            value="{{ $lapangan->nama_lapangan }}"
                            class="w-full rounded-lg bg-gray-700 border-gray-600 text-white">
                    </div>

                    <div>
                        <label class="block text-white mb-2">
                            Jenis Olahraga
                        </label>

                        <input
                            type="text"
                            name="olahraga"
                            value="{{ $lapangan->olahraga }}"
                            class="w-full rounded-lg bg-gray-700 border-gray-600 text-white">
                    </div>

                    <div>
                        <label class="block text-white mb-2">
                            Lokasi
                        </label>

                        <input
                            type="text"
                            name="lokasi"
                            value="{{ $lapangan->lokasi }}"
                            class="w-full rounded-lg bg-gray-700 border-gray-600 text-white">
                    </div>

                    <div>
                        <label class="block text-white mb-2">
                            Alamat
                        </label>

                        <textarea
                            name="alamat"
                            rows="3"
                            class="w-full rounded-lg bg-gray-700 border-gray-600 text-white">{{ $lapangan->alamat }}</textarea>
                    </div>

                    <div>
                        <label class="block text-white mb-2">
                            Link Google Maps
                        </label>

                        <input
                            type="text"
                            name="google_maps"
                            value="{{ $lapangan->google_maps }}"
                            class="w-full rounded-lg bg-gray-700 border-gray-600 text-white">
                    </div>

                    <div class="flex gap-3">

                        <button
                            type="submit"
                            class="bg-yellow-600 hover:bg-yellow-500 px-6 py-3 rounded-lg text-white">

                            Update Lapangan

                        </button>

                        <a href="{{ route('owner.lapangans') }}"
                           class="bg-gray-600 hover:bg-gray-500 px-6 py-3 rounded-lg text-white">

                            Kembali

                        </a>

                    </div>

                </div>

            </form>

        </div>

    </div>

</div>

</x-app-layout>
