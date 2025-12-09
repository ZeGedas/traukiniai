<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-200">
            Sukurti naują reisą
        </h2>
    </x-slot>

    <div class="py-6 max-w-xl mx-auto bg-white dark:bg-gray-800 p-6 rounded shadow">

        @if($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>• {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('worker.routes.store', ['season' => $season]) }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block text-gray-200">Traukinys</label>
                <select name="train_id" class="w-full p-2 border rounded dark:bg-gray-700 dark:text-gray-200">
                    @foreach($trains as $train)
                        <option value="{{ $train->id }}">
                            #{{ $train->id }} ({{ $train->base_seat_count }} vietų)
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-gray-200">Išvykimo stotis</label>
                <select name="departure_station_id" class="w-full p-2 border rounded dark:bg-gray-700 dark:text-gray-200">
                    @foreach($stations as $station)
                        <option value="{{ $station->id }}">{{ $station->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-gray-200">Atvykimo stotis</label>
                <select name="arrival_station_id" class="w-full p-2 border rounded dark:bg-gray-700 dark:text-gray-200">
                    @foreach($stations as $station)
                        <option value="{{ $station->id }}">{{ $station->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-gray-200">Išvykimo laikas</label>
                <input type="time" name="departure_time"
                       class="w-full p-2 border rounded dark:bg-gray-700 dark:text-gray-200">
            </div>

            <div class="mb-4">
                <label class="block text-gray-200">Atvykimo laikas</label>
                <input type="time" name="arrival_time"
                       class="w-full p-2 border rounded dark:bg-gray-700 dark:text-gray-200">
            </div>

            <div class="mb-4">
                <label class="block text-gray-200">Kaina (€)</label>
                <input type="number" step="0.01" min="0" name="price"
                       class="w-full p-2 border rounded dark:bg-gray-700 dark:text-gray-200">
            </div>

            <button class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded shadow">
                Sukurti reisą
            </button>
        </form>

    </div>
</x-app-layout>
