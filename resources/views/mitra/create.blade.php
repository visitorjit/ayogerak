<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengajuan Mitra - AyoGerak</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-950 text-white">

    <div class="min-h-screen flex items-center justify-center px-6 py-12">

        <div class="w-full max-w-3xl bg-gray-900 border border-gray-800 rounded-2xl p-8 shadow-xl">

            <div class="mb-8 text-center">

                <h1 class="text-4xl font-bold mb-3">
                    🤝 Pengajuan Mitra AyoGerak
                </h1>

                <p class="text-gray-400">
                    Bergabunglah sebagai mitra lapangan olahraga dan jangkau lebih banyak pelanggan melalui platform AyoGerak.
                </p>

            </div>

            <form action="{{ route('mitra.store') }}" method="POST">

                @csrf

                <div class="grid md:grid-cols-2 gap-6">

                    <div>
                        <label class="block mb-2 text-sm">
                            Nama Pemilik
                        </label>

                        <input type="text"
                               name="nama_pemilik"
                               required
                               class="w-full rounded-lg bg-gray-800 border-gray-700 text-white">
                    </div>

                    <div>
                        <label class="block mb-2 text-sm">
                            Email
                        </label>

                        <input type="email"
                               name="email"
                               required
                               class="w-full rounded-lg bg-gray-800 border-gray-700 text-white">
                    </div>

                    <div>
                        <label class="block mb-2 text-sm">
                            Nomor Telepon
                        </label>

                        <input type="text"
                               name="telepon"
                               required
                               class="w-full rounded-lg bg-gray-800 border-gray-700 text-white">
                    </div>

                    <div>
                        <label class="block mb-2 text-sm">
                            Jenis Olahraga
                        </label>

                        <select name="olahraga"
                                class="w-full rounded-lg bg-gray-800 border-gray-700 text-white">

                            <option>--choose--</option>    
                            <option>Badminton</option>
                            <option>Futsal</option>
                            <option>Padel</option>
                            <option>Basket</option>
                            <option>Soccer</option>

                        </select>
                    </div>

                </div>

                <div class="mt-6">
                    <label class="block mb-2 text-sm">
                        Nama Lapangan
                    </label>

                    <input type="text"
                           name="nama_lapangan"
                           required
                           class="w-full rounded-lg bg-gray-800 border-gray-700 text-white">
                </div>

                <div class="mt-6">
                    <label class="block mb-2 text-sm">
                        Alamat
                    </label>

                    <textarea name="alamat"
                              rows="3"
                              class="w-full rounded-lg bg-gray-800 border-gray-700 text-white"></textarea>
                </div>

                <div class="mt-6">
                    <label class="block mb-2 text-sm">
                        Deskripsi Lapangan
                    </label>

                    <textarea name="deskripsi"
                              rows="4"
                              class="w-full rounded-lg bg-gray-800 border-gray-700 text-white"></textarea>
                </div>

                <div class="mt-8 flex gap-4">

                    <button type="submit"
                            class="bg-indigo-600 hover:bg-indigo-500 px-6 py-3 rounded-lg font-semibold">

                        Kirim Pengajuan

                    </button>

                    <a href="/"
                       class="bg-gray-700 hover:bg-gray-600 px-6 py-3 rounded-lg">

                        Kembali

                    </a>

                </div>

            </form>

        </div>

    </div>

</body>
</html>
