<x-app-layout>

<div class="min-h-screen bg-gray-900 py-10">

    <div class="max-w-7xl mx-auto px-6">

        <h1 class="text-3xl font-bold text-white mb-8">
            Pengajuan Mitra
        </h1>

        <div class="bg-gray-800 rounded-xl overflow-hidden">

            <table class="w-full">

                <thead class="bg-gray-700 text-white">

                    <tr>

                        <th class="p-4 text-left">Pemilik</th>
                        <th class="p-4 text-left">Lapangan</th>
                        <th class="p-4 text-left">Olahraga</th>
                        <th class="p-4 text-left">Status</th>
                        <th class="p-4 text-left">Aksi</th>

                    </tr>

                </thead>

                <tbody>

                    @foreach($pengajuans as $pengajuan)

                    <tr class="border-b border-gray-700">

                        <td class="p-4 text-white">
                            {{ $pengajuan->nama_pemilik }}
                        </td>

                        <td class="p-4 text-gray-300">
                            {{ $pengajuan->nama_lapangan }}
                        </td>

                        <td class="p-4 text-gray-300">
                            {{ $pengajuan->olahraga }}
                        </td>

                        <td class="p-4">

                            @if($pengajuan->status == 'pending')

                                <span class="text-yellow-400">
                                    Pending
                                </span>

                            @elseif($pengajuan->status == 'approved')

                                <span class="text-green-400">
                                    Approved
                                </span>

                            @else

                                <span class="text-red-400">
                                    Rejected
                                </span>

                            @endif

                        </td>

                        <td class="p-4 flex gap-2">

                            @if($pengajuan->status == 'pending')

                            <form method="POST"
                                  action="{{ route('admin.mitra.approve',$pengajuan->id) }}">

                                @csrf
                                @method('PUT')

                                <button class="bg-green-600 px-3 py-2 rounded text-white">
                                    Approve
                                </button>

                            </form>

                            <form method="POST"
                                  action="{{ route('admin.mitra.reject',$pengajuan->id) }}">

                                @csrf
                                @method('PUT')

                                <button class="bg-red-600 px-3 py-2 rounded text-white">
                                    Reject
                                </button>

                            </form>

                            @endif

                        </td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>

</x-app-layout>