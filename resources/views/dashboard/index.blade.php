<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Traukinių tvarkaraštis
        </h2>
    </x-slot>

    <div class="py-12 max-w-7xl mx-auto sm:px-6 lg:px-8">

        {{-- Sekmes zinute --}}
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6 shadow">
                {{ session('success') }}
            </div>
        @endif

        {{-- Filtravimo forma --}}
        <div class="p-4 bg-white shadow rounded mb-6">
            <form method="GET" class="flex space-x-2 items-end">

                <div>
                    <label>Išvykimo stotis</label>
                    <select name="departure_station_id" class="border p-1 rounded">
                        <option value="">Visos</option>
                        @foreach($stations as $station)
                            <option value="{{ $station->id }}" {{ request('departure_station_id') == $station->id ? 'selected' : '' }}>
                                {{ $station->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label>Atvykimo stotis</label>
                    <select name="arrival_station_id" class="border p-1 rounded">
                        <option value="">Visos</option>
                        @foreach($stations as $station)
                            <option value="{{ $station->id }}" {{ request('arrival_station_id') == $station->id ? 'selected' : '' }}>
                                {{ $station->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label>Data</label>
                    <input type="date" name="day" value="{{ request('day') }}" class="border p-1 rounded">
                </div>

                <div>
                    <button type="submit"
                        class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Ieškoti</button>
                </div>

            </form>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($routes as $route)
                <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6 cursor-pointer hover:ring-2 hover:ring-blue-400"
                    onclick="openRouteModal({{ $route->id }})">
                    <h3 class="text-xl font-semibold mb-2">
                        Traukinys: #{{ $route->train->id }} <br>
                        {{ $route->departureStation->name }} → {{ $route->arrivalStation->name }}
                    </h3>
                    <p class="text-gray-600 dark:text-gray-300 mb-1">
                        Išvykimas: {{ \Carbon\Carbon::parse($route->departure_time)->format('Y-m-d H:i') }}
                    </p>
                    <p class="text-gray-600 dark:text-gray-300 mb-1">
                        Atvykimas: {{ \Carbon\Carbon::parse($route->arrival_time)->format('Y-m-d H:i') }}
                    </p>
                    <p class="text-gray-600 dark:text-gray-300 mb-1">
                        Traukinio vietų skaičius: {{ $route->train->seat_count }}
                    </p>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Modalas pasirinktam reisui --}}
    <div id="routeModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg max-w-2xl w-full p-6 relative">
            <button class="absolute top-2 right-2 text-gray-500 hover:text-gray-800"
                onclick="closeRouteModal()">✕</button>

            <div id="modalContent">
                {{-- Turinys bus užkrautas JS pagal pasirinktą route_id --}}
            </div>
        </div>
    </div>

    <script>
        function openRouteModal(routeId) {
            // atidarome modalą
            const modal = document.getElementById('routeModal');
            modal.classList.remove('hidden');
            // užkrauname reiso informaciją per fetch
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