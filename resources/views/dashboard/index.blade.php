<x-app-layout>
    <x-slot name="header">
        <div class="flex space-x-6">
            {{-- Ziemos tvarkarastis --}}
            <a href="{{ route('schedule', ['season' => 'winter']) }}" class="text-lg font-semibold 
            {{ $activeSchedule === 'winter' ? 'text-blue-500 underline' : 'text-gray-800 dark:text-gray-200' }}">
                Žiemos tvarkaraštis
            </a>

            {{-- Vasaros tvarkarastis --}}
            <a href="{{ route('schedule', ['season' => 'summer']) }}" class="text-lg font-semibold 
            {{ $activeSchedule === 'summer' ? 'text-blue-500 underline' : 'text-gray-800 dark:text-gray-200' }}">
                Vasaros tvarkaraštis
            </a>
        </div>
    </x-slot>

    <div class="py-12 max-w-7xl mx-auto sm:px-6 lg:px-8">
        {{-- Sekmes zinute --}}
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6 shadow">
                {{ session('success') }}
            </div>
        @endif

        {{-- Filtravimo forma --}}
        <div class="mb-6 bg-white dark:bg-gray-800 p-4 rounded shadow">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <input type="hidden" name="season" value="{{ $activeSchedule }}">
                {{-- Data --}}
                <div>
                    <label class="text-gray-700 dark:text-gray-300">Data (neprivaloma)</label>
                    <input type="date" name="date" value="{{ request('date') }}"
                        class="w-full mt-1 p-2 border rounded dark:bg-gray-700 dark:text-gray-200"
                        placeholder="YYYY-MM-DD">
                </div>

                {{-- Isvykimo stotis --}}
                <div>
                    <label class="text-gray-700 dark:text-gray-300">Išvykimo stotis</label>
                    <select name="departure_station_id"
                        class="w-full mt-1 p-2 border rounded dark:bg-gray-700 dark:text-gray-200">
                        <option value="">Visos</option>
                        @foreach($stations as $station)
                            <option value="{{ $station->id }}" {{ request('departure_station_id') == $station->id ? 'selected' : '' }}>
                                {{ $station->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Atvykimo stotis --}}
                <div>
                    <label class="text-gray-700 dark:text-gray-300">Atvykimo stotis</label>
                    <select name="arrival_station_id"
                        class="w-full mt-1 p-2 border rounded dark:bg-gray-700 dark:text-gray-200">
                        <option value="">Visos</option>
                        @foreach($stations as $station)
                            <option value="{{ $station->id }}" {{ request('arrival_station_id') == $station->id ? 'selected' : '' }}>
                                {{ $station->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Mygtukas --}}
                <div class="flex items-end">
                    <button class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded shadow w-full">
                        Ieškoti
                    </button>
                </div>
            </form>
        </div>

        @if($routes->isEmpty())
            <div class="text-center py-10">
                <p class="text-gray-600 dark:text-gray-300 text-lg">
                    Pasirinkta data nerasta reisų su pasirinktais filtrais.
                </p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($routes as $route)
                    <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6 cursor-pointer hover:ring-2 hover:ring-blue-400"
                        onclick="openRouteModal({{ $route->id }})">
                        <h3 class="text-xl font-semibold mb-2 text-white">
                            {{ $route->departureStation->name }} → {{ $route->arrivalStation->name }}
                        </h3>
                        <p class="text-gray-600 dark:text-gray-300 mb-1">
                            Išvykimas: {{ \Carbon\Carbon::parse($route->departure_time)->format('Y-m-d H:i') }}
                        </p>
                        <p class="text-gray-600 dark:text-gray-300 mb-1">
                            Atvykimas: {{ \Carbon\Carbon::parse($route->arrival_time)->format('Y-m-d H:i') }}
                        </p>
                        <p class="text-gray-600 dark:text-gray-300 mb-1">
                            Kaina: <span class="font-bold text-green-600">{{ $route->price }} €</span>
                        </p>
                        <p class="text-gray-600 dark:text-gray-300 mb-1">
                            Laisvų vietų: {{ $route->seat_count - $route->tickets()->where('status', 'purchased')->count() }}
                        </p>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Modalas pasirinktam reisui --}}
    <div id="routeModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">
        <div
            class="bg-white dark:bg-gray-800 rounded-lg shadow-lg max-w-2xl w-full p-6 relative max-h-[90vh] overflow-y-auto">
            <button class="absolute top-2 right-2 text-gray-500 hover:text-gray-800"
                onclick="closeRouteModal()">✕</button>

            <div id="modalContent">
            </div>
        </div>
    </div>

    <script>
        function openRouteModal(routeId) {
            const modal = document.getElementById('routeModal');
            modal.classList.remove('hidden');
            fetch(`/dashboard/modal/${routeId}`)
                .then(res => res.text())
                .then(html => {
                    document.getElementById('modalContent').innerHTML = html;
                });
        }

        function closeRouteModal() {
            document.getElementById('routeModal').classList.add('hidden');
        }
    </script>
</x-app-layout>