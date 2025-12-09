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
        $schedule = Schedule::where('season', $season)->firstOrFail();
        
        $routes = Route::where('schedule_id', $schedule->id)
            ->whereColumn('group_id', 'id') // tik šablonai
            ->with(['train', 'departureStation', 'arrivalStation', 'schedule'])
            ->orderBy('departure_time')
            ->get();

        return view('admin.routes.index', compact('routes', 'season'));
    }

    public function edit($season, Route $route)
    {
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
        ], [
            'price.required' => 'Kaina yra privalomas laukas',
            'price.numeric' => 'Kaina turi būti skaitinė reikšmė',
            'price.min' => 'Kaina negali būti neigiama',
            'seat_count.integer' => 'Vietų skaičius turi būti sveikasis skaičius',
            'seat_count.min' => 'Vietų skaičius turi būti bent 1',
        ]);

        if ($route->group_id !== $route->id) {
            $template = Route::findOrFail($route->group_id);
        } else {
            $template = $route;
        }

        $groupId = $template->id;

        $affectedRows = Route::where('group_id', $groupId)
            ->update([
                'price' => $request->price,
                'seat_count' => $request->seat_count,
            ]);

        return redirect()->route('admin.routes.index', ['season' => $season])
            ->with('success', 'Sėkmingai atnaujinti ' . $affectedRows . ' reisai!');
    }
}