<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-200">
            Redaguoti kainą ir vietų skaičių
        </h2>
    </x-slot>

    <div class="py-6 max-w-lg mx-auto bg-white dark:bg-gray-800 p-6 rounded shadow">

        {{-- Route info --}}
        <div class="mb-6 p-4 bg-gray-700 rounded">
            <h3 class="text-lg font-semibold text-gray-200 mb-2">
                {{ $route->departureStation->name }} → {{ $route->arrivalStation->name }}
            </h3>
            <p class="text-gray-300">
                Išvykimas: {{ \Carbon\Carbon::parse($route->departure_time)->format('H:i') }}
            </p>
            <p class="text-gray-300">
                Atvykimas: {{ \Carbon\Carbon::parse($route->arrival_time)->format('H:i') }}
            </p>
            <p class="text-gray-300 mt-2">
                Traukinys: #{{ $route->train->id }} 
            </p>
        </div>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>• {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.routes.update', ['season' => $season, 'route' => $route->id]) }}" method="POST" novalidate>
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-gray-200">Kaina (€)</label>
                <input type="number" step="0.01" min="0" name="price" value="{{ $route->price }}"
                       class="w-full p-2 border rounded dark:bg-gray-700 dark:text-gray-200">
            </div>

            <div class="mb-6">
                <label class="block text-gray-200">Vietų skaičius</label>
                <input type="number" min="0" name="seat_count" value="{{ $route->seat_count }}"
                       class="w-full p-2 border rounded dark:bg-gray-700 dark:text-gray-200">
            </div>

            <div class="flex space-x-4">
                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded shadow">
                    Išsaugoti visiems reisams
                </button>
                
                <a href="{{ route('admin.routes.index', ['season' => $season]) }}"
                   class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded shadow">
                    Atšaukti
                </a>
            </div>
        </form>

    </div>
</x-app-layout>