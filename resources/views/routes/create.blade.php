<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white">Pridėti naują reisą</h2>
    </x-slot>

    <div class="py-12 max-w-4xl mx-auto">
        <form method="POST" action="{{ route('routes.store') }}">
            @csrf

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
                    <option value="{{ $station->id }}">{{ $station->name }}</option>
                @endforeach
            </select>

            <label class="text-white">Atvykimo stotis</label>
            <select name="arrival_station_id" class="border p-2 w-full mb-4">
                @foreach($stations as $station)
                    <option value="{{ $station->id }}">{{ $station->name }}</option>
                @endforeach
            </select>

            <label class="text-white">Išvykimo laikas</label>
            <input type="datetime-local" name="departure_time" class="border p-2 w-full mb-4">

            <label class="text-white">Atvykimo laikas</label>
            <input type="datetime-local" name="arrival_time" class="border p-2 w-full mb-4">

            <label class="text-white">Kaina</label>
            <input type="number" name="price" step="0.01" class="border p-2 w-full mb-4">

            <label class="text-white">Kartojimas</label>
            <select name="recurrence" class="border p-2 w-full mb-4">
                <option value="none">Ne</option>
                <option value="daily">Kasdien</option>
                <option value="weekly">Kas savaitę</option>
            </select>

            <button class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                Pridėti
            </button>
        </form>
    </div>
</x-app-layout>
