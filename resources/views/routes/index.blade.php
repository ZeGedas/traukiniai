<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Traukinių reisai</h2>
    </x-slot>

    <div class="py-12 max-w-7xl mx-auto sm:px-6 lg:px-8">

        {{-- Sėkmės žinutė --}}
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6 shadow">
                {{ session('success') }}
            </div>
        @endif

        {{-- Mygtukas pridėti naują reisą --}}
        @auth
        <div class="mb-6">
            <a href="{{ route('routes.create') }}" 
               class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded shadow">
                Pridėti naują reisą
            </a>
        </div>
        @endauth

        {{-- Traukinių reisų sąrašas --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

            @foreach($routes as $route)
                <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6 flex flex-col justify-between">
                    <div>
                        <h3 class="text-xl font-semibold mb-2">
                            Traukinys: #{{ $route->train->id }} <br>
                            {{ $route->departureStation->name }} → {{ $route->arrivalStation->name }}
                        </h3>


                        <p class="text-gray-600 dark:text-gray-300 mb-1">
                            Išvykimas: <span class="font-medium">{{ \Carbon\Carbon::parse($route->departure_time)->format('Y-m-d H:i') }}</span>
                        </p>
                        <p class="text-gray-600 dark:text-gray-300 mb-1">
                            Atvykimas: <span class="font-medium">{{ \Carbon\Carbon::parse($route->arrival_time)->format('Y-m-d H:i') }}</span>
                        </p>
                        <p class="text-gray-600 dark:text-gray-300 mb-1">
                            Kaina: <span class="font-medium">{{ number_format($route->price, 2) }} €</span>
                        </p>
                        <p class="text-gray-600 dark:text-gray-300 mb-1">
                            Traukinio vietų skaičius: <span class="font-medium">{{ $route->train->seat_count }}</span>
                        </p>
                    </div>

                    @auth
                    <div class="mt-4 flex flex-col space-y-2">
                        <a href="{{ route('routes.edit', $route->id) }}" 
                           class="bg-yellow-500 hover:bg-yellow-600 text-white font-semibold px-4 py-2 rounded shadow">
                            Redaguoti
                        </a>

                        <form action="{{ route('routes.destroy', $route->id) }}" method="POST" onsubmit="return confirm('Ar tikrai norite pašalinti reisą?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded shadow">
                                Pašalinti
                            </button>
                        </form>
                    </div>
                    @endauth
                </div>
            @endforeach
        </div>

    </div>
</x-app-layout>
