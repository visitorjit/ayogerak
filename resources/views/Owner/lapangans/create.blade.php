<x-app-layout>

<div class="min-h-screen bg-gray-900 py-10">

<div class="max-w-4xl mx-auto px-6">

    <div class="flex justify-between items-center mb-8">

        <div>

            <h1 class="text-3xl font-bold text-white">
                Tambah Lapangan
            </h1>

            <p class="text-gray-400 mt-2">
                Daftarkan lapangan olahraga yang akan dikelola melalui AyoGerak.
            </p>

        </div>

        <a href="{{ route('owner.lapangans') }}"
           class="bg-gray-700 hover:bg-gray-600 text-white px-5 py-2 rounded-lg">

            Kembali

        </a>

    </div>

    @if ($errors->any())
        <div class="bg-red-500/20 border border-red-500 text-red-300 rounded-lg p-4 mb-6">

            <ul class="list-disc list-inside">

                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach

            </ul>

        </div>
    @endif

    <div class="bg-gray-800 rounded-xl shadow-lg p-8">

        <form method="POST"
              action="{{ route('owner.lapangans.store') }}">

            @csrf

            <div class="space-y-6">

                <div>

                    <label class="block text-white mb-2">
                        Nama Lapangan
                    </label>

                    <input
                        type="text"
                        name="nama_lapangan"
                        value="{{ old('nama_lapangan') }}"
                        class="w-full rounded-lg bg-gray-700 border-gray-600 text-white">

                </div>

                <div>

                    <label class="block text-white mb-2">
                        Jenis Olahraga
                    </label>

                    <select
                        name="olahraga"
                        class="w-full rounded-lg bg-gray-700 border-gray-600 text-white">

                        <option value="">Pilih Olahraga</option>

                        <option value="Badminton">Badminton</option>
                        <option value="Futsal">Futsal</option>
                        <option value="Padel">Padel</option>
                        <option value="Basket">Basket</option>
                        <option value="Soccer">Soccer</option>

                    </select>

                </div>

                <div>

                    <label class="block text-white mb-2">
                        Lokasi
                    </label>

                    <input
                        type="text"
                        name="lokasi"
                        value="{{ old('lokasi') }}"
                        placeholder="Contoh: Bekasi Timur"
                        class="w-full rounded-lg bg-gray-700 border-gray-600 text-white">

                </div>

                <div>

                    <label class="block text-white mb-2">
                        Alamat Lengkap
                    </label>

                    <textarea
                        name="alamat"
                        rows="4"
                        class="w-full rounded-lg bg-gray-700 border-gray-600 text-white">{{ old('alamat') }}</textarea>

                </div>

                <div>

                    <label class="block text-white mb-2">
                        Link Google Maps
                    </label>

                    <input
                        type="text"
                        name="google_maps"
                        value="{{ old('google_maps') }}"
                        placeholder="https://maps.google.com/..."
                        class="w-full rounded-lg bg-gray-700 border-gray-600 text-white">

                    <p class="text-sm text-gray-400 mt-2">
                        Opsional. Digunakan agar pengguna dapat melihat lokasi lapangan secara langsung.
                    </p>

                </div>

                <div class="flex gap-3">

                    <button
                        type="submit"
                        class="bg-green-600 hover:bg-green-500 px-6 py-3 rounded-lg text-white font-semibold">

                        Simpan Lapangan

                    </button>

                    <a href="{{ route('owner.lapangans') }}"
                       class="bg-gray-600 hover:bg-gray-500 px-6 py-3 rounded-lg text-white">

                        Batal

                    </a>

                </div>

            </div>

        </form>

    </div>

</div>

</div>

</x-app-layout>
