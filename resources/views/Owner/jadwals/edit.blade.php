<x-app-layout>

<div class="min-h-screen bg-gray-900 py-10">

    <div class="max-w-3xl mx-auto">

        <div class="bg-gray-800 p-8 rounded-xl shadow">

            <div class="flex justify-between items-center mb-6">

                <h1 class="text-2xl font-bold text-white">
                    Edit Jadwal
                </h1>

                <a href="{{ route('owner.jadwals') }}"
                   class="bg-indigo-600 hover:bg-indigo-500 text-white px-4 py-2 rounded-lg">
                    Kembali
                </a>

            </div>

            @if ($errors->any())
                <div class="bg-red-500 text-white p-4 rounded-lg mb-6">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form
                action="{{ route('owner.jadwals.update', $jadwal->id) }}"
                method="POST">

                @csrf
                @method('PUT')

                <div class="mb-4">

                    <label class="block text-white mb-2">
                        Lapangan
                    </label>

                    <input
                        type="text"
                        value="{{ $jadwal->lapangan->nama_lapangan }}"
                        class="w-full rounded bg-gray-700 text-white"
                        readonly>

                </div>

                <div class="mb-4">

                    <label class="block text-white mb-2">
                        Tanggal
                    </label>

                    <input
                        type="date"
                        name="tanggal"
                        value="{{ $jadwal->tanggal }}"
                        class="w-full rounded">

                </div>

                <div class="mb-4">

                    <label class="block text-white mb-2">
                        Jam Mulai
                    </label>

                    <input
                        type="time"
                        name="jam_mulai"
                        value="{{ $jadwal->jam_mulai }}"
                        class="w-full rounded">

                </div>

                <div class="mb-4">

                    <label class="block text-white mb-2">
                        Jam Selesai
                    </label>

                    <input
                        type="time"
                        name="jam_selesai"
                        value="{{ $jadwal->jam_selesai }}"
                        class="w-full rounded">

                </div>

                <div class="mb-4">

                    <label class="block text-white mb-2">
                        Kuota
                    </label>

                    <input
                        type="number"
                        name="kuota"
                        value="{{ $jadwal->kuota }}"
                        class="w-full rounded">

                </div>

                <div class="mb-6">

                    <label class="block text-white mb-2">
                        Harga per Orang
                    </label>

                    <input
                        type="number"
                        name="harga_per_orang"
                        value="{{ $jadwal->harga_per_orang }}"
                        class="w-full rounded">

                </div>

                <button
                    type="submit"
                    class="bg-yellow-600 hover:bg-yellow-500 text-white px-6 py-3 rounded">

                    Update Jadwal

                </button>

            </form>

        </div>

    </div>

</div>

</x-app-layout>
