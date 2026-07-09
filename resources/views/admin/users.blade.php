<x-app-layout>

    <div class="min-h-screen bg-gray-900 py-10">

        <div class="max-w-6xl mx-auto px-6">

            <!-- HEADER -->
            <div class="flex justify-between items-center mb-8">

                <h1 class="text-3xl font-bold text-white">
                    Kelola User
                </h1>

                <a href="{{ route('admin.dashboard') }}"
                   class="bg-indigo-600 hover:bg-indigo-500 text-white px-4 py-2 rounded-lg shadow transition">
                    Dashboard Admin
                </a>

            </div>

            <!-- ALERT -->
            @if(session('success'))
                <div class="bg-green-500 text-white p-4 rounded-lg mb-5 shadow">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-500 text-white p-4 rounded-lg mb-5 shadow">
                    {{ session('error') }}
                </div>
            @endif

            <!-- TABLE -->
            <div class="bg-gray-800 rounded-xl overflow-hidden shadow">

                <table class="w-full">

                    <thead class="bg-gray-700 text-white">

                        <tr>
                            <th class="p-4 text-left">ID</th>
                            <th class="p-4 text-left">Nama</th>
                            <th class="p-4 text-left">Email</th>
                            <th class="p-4 text-left">Role</th>
                            <th class="p-4 text-left">Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($users as $user)

                            <tr class="border-b border-gray-700 hover:bg-gray-750 transition">

                                <!-- ID -->
                                <td class="p-4 text-gray-300">
                                    {{ $user->id }}
                                </td>

                                <!-- NAMA -->
                                <td class="p-4 text-white font-medium">
                                    {{ $user->name }}
                                </td>

                                <!-- EMAIL -->
                                <td class="p-4 text-gray-300">
                                    {{ $user->email }}
                                </td>

                                <!-- ROLE -->
                                <td class="p-4">

                                    @if($user->role === 'admin')

                                        <span class="bg-red-500 text-white px-3 py-1 rounded-full text-xs font-semibold">
                                            Admin
                                        </span>

                                    @elseif($user->role === 'owner')

                                        <span class="bg-yellow-500 text-white px-3 py-1 rounded-full text-xs font-semibold">
                                            Owner
                                        </span>

                                    @else

                                        <span class="bg-green-500 text-white px-3 py-1 rounded-full text-xs font-semibold">
                                            User
                                        </span>

                                    @endif

                                </td>

                                <!-- AKSI -->
                                <td class="p-4">

                                    @if($user->id === auth()->id())

    <span class="bg-gray-600 text-white px-3 py-2 rounded text-xs">
        Admin Utama
    </span>

@elseif($user->role === 'user')

    <div class="flex gap-2">

        <form action="{{ route('admin.makeAdmin', $user->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <button
                type="submit"
                class="bg-green-600 hover:bg-green-500 text-white px-3 py-2 rounded text-xs">
                Jadikan Admin
            </button>

        </form>

        <form action="{{ route('admin.makeOwner', $user->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <button
                type="submit"
                class="bg-yellow-600 hover:bg-yellow-500 text-white px-3 py-2 rounded text-xs">
                Jadikan Owner
            </button>

        </form>

    </div>

@elseif($user->role === 'owner')

    <form action="{{ route('admin.removeOwner', $user->id) }}"
          method="POST"
          onsubmit="return confirm('Turunkan owner menjadi user?')">

        @csrf
        @method('PUT')

        <button
            type="submit"
            class="bg-orange-600 hover:bg-orange-500 text-white px-3 py-2 rounded text-xs">
            Turunkan Owner
        </button>

    </form>

@elseif($user->role === 'admin')

    <form action="{{ route('admin.removeAdmin', $user->id) }}"
          method="POST"
          onsubmit="return confirm('Turunkan admin menjadi user?')">

        @csrf
        @method('PUT')

        <button
            type="submit"
            class="bg-red-600 hover:bg-red-500 text-white px-3 py-2 rounded text-xs">
            Turunkan Admin
        </button>

    </form>

@endif

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="5" class="p-6 text-center text-gray-400">
                                    Belum ada data user.
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</x-app-layout>