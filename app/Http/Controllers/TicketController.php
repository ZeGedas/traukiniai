<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use App\Models\Route;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\Station;

class TicketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $stations = Station::all(); // gauname visas stotis dropdown

        $query = Route::with(['train', 'departureStation', 'arrivalStation', 'tickets']);

        // Filtras pagal išvykimo stotį
        if ($request->filled('departure_station_id')) {
            $query->where('departure_station_id', $request->departure_station_id);
        }

        // Filtras pagal atvykimo stotį
        if ($request->filled('arrival_station_id')) {
            $query->where('arrival_station_id', $request->arrival_station_id);
        }

        // Filtras pagal dieną
        if ($request->filled('day')) {
            $query->whereDate('departure_time', $request->day);
        }

        $routes = $query->get();

        return view('dashboard.index', compact('routes', 'stations'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'route_id' => 'required|exists:routes,id',
            'seat_number' => 'required|integer|min:1',
        ]);

        $route = Route::findOrFail($request->route_id);

        // Patikriname, ar vieta laisva
        $takenSeats = $route->tickets->where('status', 'purchased')->pluck('seat_number')->toArray();
        if (in_array($request->seat_number, $takenSeats)) {
            return back()->withErrors(['seat_number' => 'Ši vieta jau užimta.']);
        }

        Ticket::create([
            'user_id' => Auth::id(),
            'route_id' => $route->id,
            'seat_number' => $request->seat_number,
            'status' => 'purchased',
        ]);

        return back()->with('success', 'Bilietas užsakytas sėkmingai!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ticket $ticket)
    {
        $this->authorize('delete', $ticket);

        $route = $ticket->route;
        if (Carbon::now()->diffInHours($route->departure_time, false) < 24) {
            return back()->withErrors(['error' => 'Bilieto atšaukti negalima likus mažiau nei 24 val. iki išvykimo']);
        }

        $ticket->update(['status' => 'cancelled']);
        return back()->with('success', 'Bilietas atšauktas sėkmingai!');
    }

    public function modal($id)
    {
        $route = Route::with(['train', 'tickets'])->findOrFail($id);
        return view('dashboard.modal', compact('route'));
    }
}
