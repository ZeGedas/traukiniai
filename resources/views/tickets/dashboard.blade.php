<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Mano Bilietai') }}
        </h2>
    </x-slot>

    <div class="py-12 max-w-7xl mx-auto sm:px-6 lg:px-8">

        {{-- Ar pavyko prisijungti --}}
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6 shadow">
                {{ session('success') }}
            </div>
        @endif

        {{-- Klaidos zinte --}}
        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6 shadow">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        {{-- Mano bilietai --}}
        @php
            $activeTickets = Auth::user()->tickets()->where('status', 'purchased')->get();
        @endphp

        @if($activeTickets->isEmpty())
            <p>Jūs dar neturite bilietų.</p>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($activeTickets as $ticket)
                    <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6 flex flex-col justify-between">
                        <div>
                            <h3 class="text-xl font-semibold mb-2">
                                Traukinys: #{{ $ticket->route->train->id }} <br>
                                {{ $ticket->route->departureStation->name }} → {{ $ticket->route->arrivalStation->name }}
                            </h3>

                            <p class="text-gray-600 dark:text-gray-300 mb-1">
                                Išvykimas: <span class="font-medium">{{ \Carbon\Carbon::parse($ticket->route->departure_time)->format('Y-m-d H:i') }}</span>
                            </p>
                            <p class="text-gray-600 dark:text-gray-300 mb-1">
                                Atvykimas: <span class="font-medium">{{ \Carbon\Carbon::parse($ticket->route->arrival_time)->format('Y-m-d H:i') }}</span>
                            </p>
                            <p class="text-gray-600 dark:text-gray-300 mb-1">
                                Kaina: <span class="font-medium">{{ number_format($ticket->route->price, 2) }} €</span>
                            </p>
                            <p class="text-gray-600 dark:text-gray-300 mb-1">
                                Traukinio vietų skaičius: <span class="font-medium">{{ $ticket->route->train->seat_count }}</span>
                            </p>
                            <p class="text-gray-600 dark:text-gray-300 mb-1">
                                Vieta: <span class="font-medium">{{ $ticket->seat_number }}</span>
                            </p>
                        </div>

                        <div class="mt-4 flex flex-col space-y-2">
                            <form action="{{ route('tickets.destroy', $ticket) }}" method="POST" onsubmit="return confirm('Ar tikrai norite atšaukti bilietą?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded shadow">
                                    Atšaukti bilietą
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

    </div>
</x-app-layout>
