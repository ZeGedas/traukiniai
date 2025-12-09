<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-200">Redaguoti reisą</h2>
    </x-slot>

    <div class="py-6 max-w-xl mx-auto bg-white dark:bg-gray-800 p-6 rounded shadow">

        {{-- Error --}}
        @if($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>• {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Redagavimas --}}
        <form action="{{ route('worker.routes.update', ['season' => $season, 'route' => $route->id]) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label class="block text-gray-200">Traukinys</label>
                <select name="train_id" class="w-full p-2 border rounded dark:bg-gray-700 dark:text-gray-200">
                    @foreach($trains as $train)
                        <option value="{{ $train->id }}" {{ $route->train_id == $train->id ? 'selected' : '' }}>
                            #{{ $train->id }} ({{ $train->base_seat_count }} vietų)
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-gray-200">Išvykimo stotis</label>
                <select name="departure_station_id"
                    class="w-full p-2 border rounded dark:bg-gray-700 dark:text-gray-200">
                    @foreach($stations as $station)
                        <option value="{{ $station->id }}" {{ $route->departure_station_id == $station->id ? 'selected' : '' }}>
                            {{ $station->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-gray-200">Atvykimo stotis</label>
                <select name="arrival_station_id" class="w-full p-2 border rounded dark:bg-gray-700 dark:text-gray-200">
                    @foreach($stations as $station)
                        <option value="{{ $station->id }}" {{ $route->arrival_station_id == $station->id ? 'selected' : '' }}>
                            {{ $station->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            @php
                $dep = \Carbon\Carbon::parse($route->departure_time)->format('H:i');
                $arr = \Carbon\Carbon::parse($route->arrival_time)->format('H:i');
            @endphp

            <div class="mb-4">
                <label class="block text-gray-200">Išvykimo laikas</label>
                <input type="time" name="departure_time" value="{{ $dep }}"
                    class="w-full p-2 border rounded dark:bg-gray-700 dark:text-gray-200">
            </div>

            <div class="mb-4">
                <label class="block text-gray-200">Atvykimo laikas</label>
                <input type="time" name="arrival_time" value="{{ $arr }}"
                    class="w-full p-2 border rounded dark:bg-gray-700 dark:text-gray-200">
            </div>

            <button class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded shadow">
                Išsaugoti
            </button>

        </form>

    </div>
</x-app-layout>