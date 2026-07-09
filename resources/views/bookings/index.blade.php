<x-app-layout>

    <div class="min-h-screen bg-gray-900 py-10">

        <div class="max-w-7xl mx-auto px-6">

            <div class="flex justify-between items-center mb-8">

                <div>
                    <h1 class="text-3xl font-bold text-white">
                        Booking Saya
                    </h1>

                    <p class="text-gray-400 mt-2">
                        Lihat status booking dan upload bukti pembayaran.
                    </p>
                </div>

                <a href="{{ route('dashboard') }}"
                   class="bg-indigo-600 hover:bg-indigo-500 text-white px-4 py-2 rounded-lg">

                    Dashboard

                </a>

            </div>

            @if (session('success'))
                <div class="bg-green-600 text-white p-4 rounded-lg mb-6">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="bg-red-600 text-white p-4 rounded-lg mb-6">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-red-600 text-white p-4 rounded-lg mb-6">

                    <ul class="list-disc list-inside">

                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach

                    </ul>

                </div>
            @endif

            <div class="space-y-6">

                @forelse ($bookings as $booking)

                    <div class="bg-gray-800 rounded-xl shadow p-6">

                        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                            <div class="lg:col-span-2">

                                <div class="flex items-start justify-between gap-4 mb-5">

                                    <div>

                                        <h2 class="text-2xl font-bold text-white mb-2">
                                            {{ $booking->jadwal->lapangan->nama_lapangan ?? '-' }}
                                        </h2>

                                        <p class="text-gray-400">
                                            {{ $booking->jadwal->lapangan->lokasi ?? '-' }}
                                        </p>

                                    </div>

                                    <div>

                                        @if ($booking->status === 'pending' && ! $booking->bukti_pembayaran)

                                            <span class="bg-yellow-500 text-white px-3 py-1 rounded">
                                                Menunggu Pembayaran
                                            </span>

                                        @elseif ($booking->status === 'pending' && $booking->bukti_pembayaran)

                                            <span class="bg-blue-600 text-white px-3 py-1 rounded">
                                                Menunggu Verifikasi
                                            </span>

                                        @elseif ($booking->status === 'paid')

                                            <span class="bg-green-600 text-white px-3 py-1 rounded">
                                                Paid
                                            </span>

                                        @elseif ($booking->status === 'cancelled')

                                            <span class="bg-red-600 text-white px-3 py-1 rounded">
                                                Cancelled
                                            </span>

                                        @else

                                            <span class="bg-gray-600 text-white px-3 py-1 rounded">
                                                Completed
                                            </span>

                                        @endif

                                    </div>

                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-5">

                                    <div class="bg-gray-700 p-4 rounded-lg">

                                        <p class="text-gray-400 text-sm mb-1">
                                            Tanggal
                                        </p>

                                        <p class="text-white font-semibold">
                                            {{ \Carbon\Carbon::parse($booking->jadwal->tanggal)->format('d M Y') }}
                                        </p>

                                    </div>

                                    <div class="bg-gray-700 p-4 rounded-lg">

                                        <p class="text-gray-400 text-sm mb-1">
                                            Jam
                                        </p>

                                        <p class="text-white font-semibold">
                                            {{ substr($booking->jadwal->jam_mulai, 0, 5) }}
                                            -
                                            {{ substr($booking->jadwal->jam_selesai, 0, 5) }}
                                        </p>

                                    </div>

                                    <div class="bg-gray-700 p-4 rounded-lg">

                                        <p class="text-gray-400 text-sm mb-1">
                                            Total Bayar
                                        </p>

                                        <p class="text-yellow-400 font-bold">
                                            Rp {{ number_format($booking->total_bayar, 0, ',', '.') }}
                                        </p>

                                    </div>

                                </div>

                                @if ($booking->metode_pembayaran)

                                    <div class="bg-gray-700 p-4 rounded-lg mb-4">

                                        <p class="text-gray-400 text-sm mb-1">
                                            Metode Pembayaran
                                        </p>

                                        <p class="text-white font-semibold">
                                            {{ $booking->metode_pembayaran }}
                                        </p>

                                    </div>

                                @endif

                                @if ($booking->bukti_pembayaran)

                                    <div class="bg-gray-700 p-4 rounded-lg">

                                        <p class="text-gray-400 text-sm mb-2">
                                            Bukti Pembayaran
                                        </p>

                                        <a href="{{ asset('storage/' . $booking->bukti_pembayaran) }}"
                                           target="_blank"
                                           class="inline-block bg-indigo-600 hover:bg-indigo-500 text-white px-4 py-2 rounded-lg">

                                            Lihat Bukti Pembayaran

                                        </a>

                                        @if ($booking->tanggal_upload_bukti)

                                            <p class="text-gray-400 text-sm mt-3">
                                                Diupload pada:
                                                {{ $booking->tanggal_upload_bukti->format('d M Y H:i') }}
                                            </p>

                                        @endif

                                    </div>

                                @endif

                            </div>

                            <div class="bg-gray-700 rounded-xl p-5">

                                @if ($booking->status === 'pending')

                                    <h3 class="text-xl font-bold text-white mb-4">
                                        Upload Bukti Pembayaran
                                    </h3>

                                    <p class="text-gray-300 text-sm mb-4">
                                        Silakan upload bukti pembayaran. Owner akan melakukan verifikasi setelah bukti dikirim.
                                    </p>

                                    <form method="POST"
                                          action="{{ route('bookings.uploadPayment', $booking->id) }}"
                                          enctype="multipart/form-data">

                                        @csrf

                                        <div class="mb-4">

                                            <label class="block text-white mb-2">
                                                Metode Pembayaran
                                            </label>

                                            <select name="metode_pembayaran"
                                                    class="w-full rounded-lg bg-gray-800 border-gray-600 text-white">

                                                <option value="">
                                                    Pilih Metode Pembayaran
                                                </option>

                                                <option value="Transfer Bank"
                                                    {{ old('metode_pembayaran', $booking->metode_pembayaran) === 'Transfer Bank' ? 'selected' : '' }}>

                                                    Transfer Bank

                                                </option>

                                                <option value="QRIS"
                                                    {{ old('metode_pembayaran', $booking->metode_pembayaran) === 'QRIS' ? 'selected' : '' }}>

                                                    QRIS

                                                </option>

                                                <option value="E-Wallet"
                                                    {{ old('metode_pembayaran', $booking->metode_pembayaran) === 'E-Wallet' ? 'selected' : '' }}>

                                                    E-Wallet

                                                </option>

                                            </select>

                                        </div>

                                        <div class="mb-4">

                                            <label class="block text-white mb-2">
                                                Bukti Pembayaran
                                            </label>

                                            <input type="file"
                                                   name="bukti_pembayaran"
                                                   accept=".jpg,.jpeg,.png,.pdf"
                                                   class="w-full rounded-lg bg-gray-800 border border-gray-600 text-white p-2">

                                            <p class="text-gray-400 text-xs mt-2">
                                                Format: JPG, PNG, atau PDF. Maksimal 2 MB.
                                            </p>

                                        </div>

                                        <div class="mb-4">

                                            <label class="block text-white mb-2">
                                                Catatan Pembayaran
                                            </label>

                                            <textarea name="catatan_pembayaran"
                                                      rows="3"
                                                      class="w-full rounded-lg bg-gray-800 border-gray-600 text-white"
                                                      placeholder="Contoh: Transfer dari rekening atas nama Ahmad">{{ old('catatan_pembayaran', $booking->catatan_pembayaran) }}</textarea>

                                        </div>

                                        <button type="submit"
                                                class="w-full bg-green-600 hover:bg-green-500 text-white px-4 py-3 rounded-lg font-semibold">

                                            Upload Bukti Pembayaran

                                        </button>

                                    </form>

                                @elseif ($booking->status === 'paid')

                                    <div class="text-center">

                                        <div class="text-5xl mb-3">
                                            ✅
                                        </div>

                                        <h3 class="text-xl font-bold text-white mb-2">
                                            Pembayaran Disetujui
                                        </h3>

                                        <p class="text-gray-300">
                                            Booking Anda sudah dikonfirmasi.
                                        </p>

                                    </div>

                                @elseif ($booking->status === 'cancelled')

                                    <div class="text-center">

                                        <div class="text-5xl mb-3">
                                            ❌
                                        </div>

                                        <h3 class="text-xl font-bold text-white mb-2">
                                            Booking Dibatalkan
                                        </h3>

                                        <p class="text-gray-300">
                                            Booking ini telah dibatalkan atau ditolak.
                                        </p>

                                    </div>

                                @else

                                    <div class="text-center">

                                        <div class="text-5xl mb-3">
                                            🏁
                                        </div>

                                        <h3 class="text-xl font-bold text-white mb-2">
                                            Booking Selesai
                                        </h3>

                                        <p class="text-gray-300">
                                            Aktivitas booking telah selesai.
                                        </p>

                                    </div>

                                @endif

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="bg-gray-800 rounded-xl p-10 text-center">

                        <div class="text-6xl mb-4">
                            📋
                        </div>

                        <h2 class="text-2xl font-bold text-white mb-2">
                            Belum Ada Booking
                        </h2>

                        <p class="text-gray-400 mb-6">
                            Anda belum memiliki booking. Silakan pilih jadwal olahraga terlebih dahulu.
                        </p>

                        <a href="{{ route('jadwals.index') }}"
                           class="bg-indigo-600 hover:bg-indigo-500 text-white px-5 py-3 rounded-lg">

                            Cari Jadwal

                        </a>

                    </div>

                @endforelse

            </div>

        </div>

    </div>

</x-app-layout>