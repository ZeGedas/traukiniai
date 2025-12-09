<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Route;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminRouteController extends Controller
{
    public function index($season = 'winter')
    {
        // Gauti tvarkaraštį pagal sezoną
        $schedule = Schedule::where('season', $season)->firstOrFail();
        
        // Rodyti tik pagrindinius reisus (šablonus) tam sezonui
        $routes = Route::where('schedule_id', $schedule->id)
            ->whereColumn('group_id', 'id') // tik šablonai
            ->with(['train', 'departureStation', 'arrivalStation', 'schedule'])
            ->orderBy('departure_time')
            ->get();

        return view('admin.routes.index', compact('routes', 'season'));
    }

    public function edit($season, Route $route)
    {
        // Jei tai yra kasdienis reisas, pereiti prie šablono
        if ($route->group_id !== $route->id) {
            $route = Route::findOrFail($route->group_id);
        }

        return view('admin.routes.edit', compact('route', 'season'));
    }

    public function update(Request $request, $season, Route $route)
    {
        $request->validate([
            'price' => 'required|numeric|min:0',
            'seat_count' => 'required|integer|min:1',
        ]);

        // Gauti tikrąjį šabloną (jei perduotas kasdienis reisas)
        if ($route->group_id !== $route->id) {
            $template = Route::findOrFail($route->group_id);
        } else {
            $template = $route;
        }

        $groupId = $template->id;

        // Atnaujinti VISUS reisus su šiuo group_id (ir kainą, ir vietų skaičių)
        $affectedRows = Route::where('group_id', $groupId)
            ->update([
                'price' => $request->price,
                'seat_count' => $request->seat_count, // Atnaujinti seat_count routes lentelėje
            ]);

        return redirect()->route('admin.routes.index', ['season' => $season])
            ->with('success', 'Atnaujinta ' . $affectedRows . ' reisų!');
    }
}