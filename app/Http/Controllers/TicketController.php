<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use App\Models\Route;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class TicketController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $tickets = $user->tickets()
            ->where('status', 'active')
            ->with(['route.train', 'route.departureStation', 'route.arrivalStation'])
            ->orderBy('route.departure_time', 'asc')
            ->get();

        return view('tickets.dashboard', compact('tickets'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'route_id' => 'required|exists:routes,id',
            'seat_number' => 'required|integer|min:1',
        ]);

        $route = Route::findOrFail($request->route_id);

        // Check seat availability
        $takenSeats = $route->tickets()
            ->where('status', 'active')
            ->pluck('seat_number')
            ->toArray();

        if (in_array($request->seat_number, $takenSeats)) {
            return back()->withErrors(['seat_number' => 'Vieta užimta.']);
        }

        Ticket::create([
            'user_id' => Auth::id(),
            'route_id' => $route->id,
            'seat_number' => $request->seat_number,
            'status' => 'purchased',
        ]);

        return back()->with('success', 'Bilietas sėkmingai užsakytas!');
    }

    public function destroy(Ticket $ticket)
    {
        $this->authorize('delete', $ticket);

        if ($ticket->status === 'cancelled') {
            return back()->withErrors(['error' => 'Bilietas jau atšauktas.']);
        }

        if (Carbon::now()->greaterThanOrEqualTo($ticket->route->departure_time)) {
            return back()->withErrors(['error' => 'Negalima atšaukti - reisas jau įvyko.']);
        }

        $ticket->update(['status' => 'cancelled']);

        return back()->with('success', 'Bilietas atšauktas.');
    }
}