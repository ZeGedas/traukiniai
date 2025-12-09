<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex space-x-6">
                <a href="{{ route('admin.routes.index', ['season' => 'winter']) }}" class="text-lg font-semibold
                    {{ ($season ?? 'winter') === 'winter' ? 'text-blue-500 underline' : 'text-gray-300' }}">
                    Žiemos tvarkaraštis
                </a>

                <a href="{{ route('admin.routes.index', ['season' => 'summer']) }}" class="text-lg font-semibold
                    {{ ($season ?? 'winter') === 'summer' ? 'text-blue-500 underline' : 'text-gray-300' }}">
                    Vasaros tvarkaraštis
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if($routes->isEmpty())
            <p class="text-gray-300 text-lg">Šiame sezone kol kas nėra reisų.</p>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($routes as $route)
                    <div class="bg-white dark:bg-gray-800 p-6 rounded shadow">
                        <h3 class="text-xl mb-2 font-semibold text-gray-200">
                            {{ $route->departureStation->name }} → {{ $route->arrivalStation->name }}
                        </h3>

                        <p class="text-gray-300 mb-1">
                            Traukinsssys:
                            <span class="font-semibold">#{{ $route->train->id }}</span>
                        </p>
                        <p class="text-gray-300 mb-1">
                            Išvykimas:
                            <span class="font-semibold">
                                {{ \Carbon\Carbon::parse($route->departure_time)->format('H:i') }}
                            </span>
                        </p>

                        <p class="text-gray-300 mb-1">
                            Atvykimas:
                            <span class="font-semibold">
                                {{ \Carbon\Carbon::parse($route->arrival_time)->format('H:i') }}
                            </span>
                        </p>

                        <p class="text-gray-300 mb-1">
                            Kaina:
                            <span class="font-semibold">{{ $route->price }} €</span>
                        </p>

                        <p class="text-gray-300 mb-4">
                            Vietų skaičius:
                            <span class="font-semibold">{{ $route->seat_count }}</span>
                        </p>

                        <div class="mt-4">
                            <a href="{{ route('admin.routes.edit', ['season' => $season, 'route' => $route->id]) }}"
                                class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded shadow">
                                Redaguoti kainą / vietas
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-app-layout>