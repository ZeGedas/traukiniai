<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white">Redaguoti reisą</h2>
    </x-slot>

    <div class="py-12 max-w-4xl mx-auto">
        <form method="POST" action="{{ route('routes.update', $route->id) }}">
            @csrf
            @method('PUT')

            <label class="text-white">Traukinys</label>
            <select name="train_id" class="border p-2 w-full mb-4">
                @foreach($trains as $train)
                    <option value="{{ $train->id }}">
                        Traukinys #{{ $train->id }}
                    </option>
                @endforeach
            </select>

            <label class="text-white">Išvykimo stotis</label>
            <select name="departure_station_id" class="border p-2 w-full mb-4">
                @foreach($stations as $station)
                    <option value="{{ $station->id }}"
                        @if($station->id == $route->departure_station_id) selected @endif>
                        {{ $station->name }}
                    </option>
                @endforeach
            </select>

            <label class="text-white">Atvykimo stotis</label>
            <select name="arrival_station_id" class="border p-2 w-full mb-4">
                @foreach($stations as $station)
                    <option value="{{ $station->id }}"
                        @if($station->id == $route->arrival_station_id) selected @endif>
                        {{ $station->name }}
                    </option>
                @endforeach
            </select>

            <label class="text-white">Išvykimo laikas</label>
            <input type="datetime-local" name="departure_time"
                   value="{{ str_replace(' ', 'T', $route->departure_time) }}"
                   class="border p-2 w-full mb-4">

            <label class="text-white">Atvykimo laikas</label>
            <input type="datetime-local" name="arrival_time"
                   value="{{ str_replace(' ', 'T', $route->arrival_time) }}"
                   class="border p-2 w-full mb-4">

            <label class="text-white">Kaina</label>
            <input type="number" name="price" step="0.01"
                   value="{{ $route->price }}"
                   class="border p-2 w-full mb-4">

            <label class="text-white">Kartojimas</label>
            <select name="recurrence" class="border p-2 w-full mb-4">
                <option value="none" @if($route->recurrence == 'none') selected @endif>Ne</option>
                <option value="daily" @if($route->recurrence == 'daily') selected @endif>Kasdien</option>
                <option value="weekly" @if($route->recurrence == 'weekly') selected @endif>Kas savaitę</option>
            </select>

            <button class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                Išsaugoti
            </button>
        </form>
    </div>
</x-app-layout>
