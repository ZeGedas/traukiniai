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

        {{-- Klaidos zinute --}}
        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6 shadow">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        {{-- Mano bilietai --}}
        @php
            $allTickets = Auth::user()->tickets()
                ->where('status', 'purchased')
                ->with(['route.train', 'route.departureStation', 'route.arrivalStation'])
                ->get();

            $now = \Carbon\Carbon::now();

            // Bilietai kurių reisas dar neprasidėjo
            $upcoming = $allTickets->filter(function ($ticket) use ($now) {
                return \Carbon\Carbon::parse($ticket->route->departure_time)->isFuture();
            });

            // Bilietai kurių reisas jau įvyko
            $past = $allTickets->filter(function ($ticket) use ($now) {
                return \Carbon\Carbon::parse($ticket->route->departure_time)->isPast();
            });
        @endphp


        {{-- ========== ATEINANTYS REISAI ========== --}}
        <h2 class="text-2xl font-semibold mb-4 text-white">Ateinantys reisai</h2>

        @if($upcoming->isEmpty())
            <p class="text-gray-400 mb-6">Nėra ateinančių bilietų.</p>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
                @foreach($upcoming as $ticket)
                    <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">

                        <h3 class="text-xl font-semibold mb-2 text-white">
                            Traukinys #{{ $ticket->route->train->id }} <br>
                            {{ $ticket->route->departureStation->name }} → {{ $ticket->route->arrivalStation->name }}
                        </h3>

                        <p class="text-gray-300">Išvykimas:
                            {{ \Carbon\Carbon::parse($ticket->route->departure_time)->format('Y-m-d H:i') }}</p>
                        <p class="text-gray-300">Atvykimas:
                            {{ \Carbon\Carbon::parse($ticket->route->arrival_time)->format('Y-m-d H:i') }}</p>
                        <p class="text-gray-300">Vieta: {{ $ticket->seat_number }}</p>

                        {{-- Atšaukimo mygtukas --}}
                        <form action="{{ route('tickets.destroy', $ticket) }}" method="POST" class="mt-4"
                            onsubmit="return confirm('Ar tikrai norite atšaukti bilietą?');">
                            @csrf
                            @method('DELETE')

                            <button class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">
                                Atšaukti bilietą
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        @endif


        {{-- ========== ĮVYKĘ REISAI ========== --}}
        <h2 class="text-2xl font-semibold mb-4 text-white">Įvykę reisai</h2>

        @if($past->isEmpty())
            <p class="text-gray-400">Nėra įvykusių bilietų.</p>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($past as $ticket)
                    <div class="bg-gray-200 dark:bg-gray-700 shadow rounded-lg p-6 opacity-80">

                        <h3 class="text-xl font-semibold mb-2 text-white">
                            Traukinys #{{ $ticket->route->train->id }} <br>
                            {{ $ticket->route->departureStation->name }} → {{ $ticket->route->arrivalStation->name }}
                        </h3>

                        <p class="text-gray-600 dark:text-gray-300">Išvykimas:
                            {{ \Carbon\Carbon::parse($ticket->route->departure_time)->format('Y-m-d H:i') }}</p>
                        <p class="text-gray-600 dark:text-gray-300">Atvykimas:
                            {{ \Carbon\Carbon::parse($ticket->route->arrival_time)->format('Y-m-d H:i') }}</p>
                        <p class="text-gray-600 dark:text-gray-300">Vieta: {{ $ticket->seat_number }}</p>

                        {{-- MYGTUKO NĖRA --}}
                        <p class="text-sm text-gray-500 mt-2 italic">Šis reisas jau įvyko.</p>

                    </div>
                @endforeach
            </div>
        @endif


    </div>
</x-app-layout>