<div>
    <h2 class="text-2xl font-bold mb-4 text-white">
        {{ $route->departureStation->name }} → {{ $route->arrivalStation->name }}
    </h2>

    <p class="mb-1 text-gray-200">Data: {{ \Carbon\Carbon::parse($route->departure_time)->format('Y-m-d') }}</p>
    <p class="mb-1 text-gray-200">Išvykimas: {{ \Carbon\Carbon::parse($route->departure_time)->format('H:i') }}</p>
    <p class="mb-1 text-gray-200">Atvykimas: {{ \Carbon\Carbon::parse($route->arrival_time)->format('H:i') }}</p>
    <p class="mb-1 text-gray-200">Kaina: <span class="font-bold text-green-600">{{ $route->price }} €</span></p>
    <p class="mb-4 text-gray-200">Bendras vietų skaičius: {{ $route->seat_count }}</p>

    @php
        $takenSeats = $route->tickets->pluck('seat_number')->toArray();
        $availableSeats = $route->seat_count - count($takenSeats);
    @endphp

    <p class="mb-1 text-gray-200">Laisvų bilietų likutis: {{ $availableSeats }}</p>

    {{-- Vietų sąrašas --}}
    <div class="grid grid-cols-10 gap-2 mt-2 mb-4">
        @for($i = 1; $i <= $route->seat_count; $i++)
            <div class="text-center p-2 rounded border {{ in_array($i, $takenSeats) ? 'bg-red-500 text-white' : 'bg-green-200' }}">
                {{ $i }}
            </div>
        @endfor
    </div>

    {{-- Užsakymo forma --}}
    @auth
        @if(auth()->user()->role === 'user' && $availableSeats > 0)
            <form action="{{ route('tickets.store') }}" method="POST" class="flex space-x-2 mt-2">
                @csrf
                <input type="hidden" name="route_id" value="{{ $route->id }}">
                <select name="seat_number" class="border rounded px-2 py-1">
                    <option value="">-- Pasirinkite vietą --</option>
                    @for($i = 1; $i <= $route->seat_count; $i++)
                        @if(!in_array($i, $takenSeats))
                            <option value="{{ $i }}">Vieta {{ $i }}</option>
                        @endif
                    @endfor
                </select>
                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                    Užsisakyti bilietą
                </button>
            </form>
        @elseif($availableSeats == 0)
            <p class="text-red-500">Visos vietos užimtos</p>
        @endif
    @endauth
</div>