<x-app-layout>
    <x-slot name="header">

        <div class="flex items-center justify-between">

            {{-- SEASON SWITCH --}}
            <div class="flex space-x-6">

                <a href="{{ route('worker.routes.index', ['season' => 'winter']) }}" class="text-lg font-semibold
                    {{ $season === 'winter' ? 'text-blue-500 underline' : 'text-gray-300' }}">
                    Žiemos tvarkaraštis
                </a>

                <a href="{{ route('worker.routes.index', ['season' => 'summer']) }}" class="text-lg font-semibold
                    {{ $season === 'summer' ? 'text-blue-500 underline' : 'text-gray-300' }}">
                    Vasaros tvarkaraštis
                </a>

            </div>

            {{-- NEW ROUTE BUTTON --}}
            <a href="{{ route('worker.routes.create', ['season' => $season]) }}"
                class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded shadow">
                + Naujas reisas
            </a>

        </div>

    </x-slot>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">

        {{-- SUCCESS MESSAGE --}}
        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if($routes->isEmpty())
            <p class="text-gray-300 text-lg">Šiame tvarkaraštyje kol kas nėra reisų.</p>
        @else

            {{-- ROUTE CARDS --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                @foreach($routes as $route)
                    <div class="bg-white dark:bg-gray-800 p-6 rounded shadow">

                        {{-- TITLE --}}
                        <h3 class="text-xl mb-2 font-semibold text-gray-200">
                            {{ $route->departureStation->name }} → {{ $route->arrivalStation->name }}
                        </h3>

                        {{-- TIMES --}}
                        <p class="text-gray-300">
                            Išvykimas:
                            <span class="font-semibold">
                                {{ \Carbon\Carbon::parse($route->departure_time)->format('H:i') }}
                            </span>
                        </p>

                        <p class="text-gray-300">
                            Atvykimas:
                            <span class="font-semibold">
                                {{ \Carbon\Carbon::parse($route->arrival_time)->format('H:i') }}
                            </span>
                        </p>

                        {{-- PRICE --}}
                        <p class="text-gray-300">
                            Kaina:
                            <span class="font-semibold">{{ $route->price }} €</span>
                        </p>

                        {{-- EDIT BUTTON --}}
                        <div class="mt-4">
                            <a href="{{ route('worker.routes.edit', ['season' => $season, 'route' => $route->id]) }}"
                                class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded shadow">
                                Redaguoti reisą
                            </a>
                        </div>
                    </div>
                @endforeach

            </div>

        @endif

    </div>

</x-app-layout>