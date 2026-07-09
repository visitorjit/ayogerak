<x-app-layout>

<div class="min-h-screen bg-gray-900 py-10">

    <div class="max-w-3xl mx-auto">

        <div class="bg-gray-800 p-8 rounded-xl shadow">

            <h1 class="text-2xl font-bold text-white mb-6">
                Tambah Jadwal
            </h1>

            <form
                action="{{ route('owner.jadwals.store') }}"
                method="POST">

                @csrf

                <div class="mb-4">

                    <label class="block text-white mb-2">
                        Lapangan
                    </label>

                    <select
                        name="lapangan_id"
                        class="w-full rounded">

                        @foreach($lapangans as $lapangan)

                            <option value="{{ $lapangan->id }}">
                                {{ $lapangan->nama_lapangan }}
                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="mb-4">

                    <label class="block text-white mb-2">
                        Tanggal
                    </label>

                    <input
                        type="date"
                        name="tanggal"
                        class="w-full rounded">

                </div>

                <div class="mb-4">

                    <label class="block text-white mb-2">
                        Jam Mulai
                    </label>

                    <input
                        type="time"
                        name="jam_mulai"
                        class="w-full rounded">

                </div>

                <div class="mb-4">

                    <label class="block text-white mb-2">
                        Jam Selesai
                    </label>

                    <input
                        type="time"
                        name="jam_selesai"
                        class="w-full rounded">

                </div>

                <div class="mb-4">

                    <label class="block text-white mb-2">
                        Kuota
                    </label>

                    <input
                        type="number"
                        name="kuota"
                        class="w-full rounded">

                </div>

                <div class="mb-6">

                    <label class="block text-white mb-2">
                        Harga per Orang
                    </label>

                    <input
                        type="number"
                        name="harga_per_orang"
                        class="w-full rounded">

                </div>

                <button
                    type="submit"
                    class="bg-green-600 hover:bg-green-500 text-white px-6 py-3 rounded">

                    Simpan Jadwal

                </button>

            </form>

        </div>

    </div>

</div>

</x-app-layout>