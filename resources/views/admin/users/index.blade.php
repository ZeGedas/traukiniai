<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Vartotojų valdymas
        </h2>
    </x-slot>

    <div class="py-12 max-w-7xl mx-auto sm:px-6 lg:px-8">

        {{-- Sėkmės žinutė --}}
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6 shadow">
                {{ session('success') }}
            </div>
        @endif

        {{-- Paieška ir filtravimas --}}
        <div class="mb-6 bg-white dark:bg-gray-800 p-4 rounded shadow">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">

                {{-- Paieška --}}
                <div>
                    <label class="text-gray-700 dark:text-gray-300">Paieška</label>
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Vardas, pavardė, email"
                        class="w-full mt-1 p-2 border rounded dark:bg-gray-700 dark:text-gray-200">
                </div>

                {{-- Rolė --}}
                <div>
                    <label class="text-gray-700 dark:text-gray-300">Rolė</label>
                    <select name="role" class="w-full mt-1 p-2 border rounded dark:bg-gray-700 dark:text-gray-200">
                        <option value="">Visos</option>
                        <option value="user" {{ request('role') === 'user' ? 'selected' : '' }}>User</option>
                        <option value="worker" {{ request('role') === 'worker' ? 'selected' : '' }}>Worker</option>
                        <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                </div>

                {{-- Aktyvumas --}}
                <div>
                    <label class="text-gray-700 dark:text-gray-300">Statusas</label>
                    <select name="active" class="w-full mt-1 p-2 border rounded dark:bg-gray-700 dark:text-gray-200">
                        <option value="">Visi</option>
                        <option value="1" {{ request('active') === '1' ? 'selected' : '' }}>Aktyvūs</option>
                        <option value="0" {{ request('active') === '0' ? 'selected' : '' }}>Užblokuoti</option>
                    </select>
                </div>

                {{-- Mygtukas --}}
                <div class="flex items-end">
                    <button class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded shadow w-full">
                        Filtruoti
                    </button>
                </div>
            </form>
        </div>


        {{-- Vartotojų lentelė --}}
        <div class="bg-white dark:bg-gray-800 shadow rounded-lg overflow-hidden">

            <table class="w-full text-left">
                <thead class="bg-gray-100 dark:bg-gray-700 border-b border-gray-300 dark:border-gray-600">
                    <tr>
                        <th class="px-4 py-3 font-semibold text-gray-700 dark:text-gray-200">Vardas</th>
                        <th class="px-4 py-3 font-semibold text-gray-700 dark:text-gray-200">Email</th>
                        <th class="px-4 py-3 font-semibold text-gray-700 dark:text-gray-200">Rolė</th>
                        <th class="px-4 py-3 font-semibold text-gray-700 dark:text-gray-200">Statusas</th>
                        <th class="px-4 py-3 font-semibold text-gray-700 dark:text-gray-200">Veiksmai</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @foreach($users as $user)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="px-4 py-3 text-gray-800 dark:text-gray-200">
                                {{ $user->first_name }} {{ $user->last_name }}
                            </td>

                            <td class="px-4 py-3 text-gray-800 dark:text-gray-200">
                                {{ $user->email }}
                            </td>

                            <td class="px-4 py-3 text-gray-800 dark:text-gray-200">
                                <form method="POST" action="{{ route('admin.users.role', $user) }}"
                                    class="flex items-center space-x-2">
                                    @csrf

                                    <select name="role" class="border rounded p-1 dark:bg-gray-700 dark:text-gray-200">
                                        <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>User</option>
                                        <option value="worker" {{ $user->role === 'worker' ? 'selected' : '' }}>Worker
                                        </option>
                                        <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                                    </select>

                                    <button class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded shadow">
                                        Keisti
                                    </button>
                                </form>
                            </td>

                            <td class="px-4 py-3 text-gray-800 dark:text-gray-200">
                                @if($user->active)
                                    <span class="text-green-500 font-semibold">Aktyvus</span>
                                @else
                                    <span class="text-red-500 font-semibold">Užblokuotas</span>
                                @endif
                            </td>

                            <td class="px-4 py-3 flex space-x-3">
                                <form method="POST" action="{{ route('admin.users.active', $user) }}">
                                    @csrf
                                    <button class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded shadow">
                                        {{ $user->active ? 'Blokuoti' : 'Atblokuoti' }}
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                    onsubmit="return confirm('Ar tikrai norite ištrinti vartotoją?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded shadow">
                                        Trinti
                                    </button>
                                </form>
                            </td>

                        </tr>
                    @endforeach
                </tbody>

            </table>

            <div class="mt-6">
                {{ $users->links() }}
            </div>

        </div>

    </div>

</x-app-layout>