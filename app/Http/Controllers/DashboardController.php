<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Route;
use App\Models\Station;
use App\Models\Schedule;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $season = $request->season ?? 'winter';

        $schedule = Schedule::where('season', $season)->first();

        if (!$schedule) {
            return view('dashboard.index', [
                'routes' => collect(),
                'stations' => Station::all(),
                'activeSchedule' => $season,
            ]);
        }

        // Gauname reisus
        $query = Route::with(['train', 'departureStation', 'arrivalStation', 'tickets'])
            ->where('schedule_id', $schedule->id)
            ->where('departure_time', '>=', now()); // RODYT TIK BŪSIMUS REISUS

        // Filtravimas pagal datą (jei nurodyta)
        if ($request->filled('date')) {
            $query->whereDate('departure_time', $request->date);
        }

        // Filtravimas pagal stotis
        if ($request->filled('departure_station_id')) {
            $query->where('departure_station_id', $request->departure_station_id);
        }

        if ($request->filled('arrival_station_id')) {
            $query->where('arrival_station_id', $request->arrival_station_id);
        }

        $routes = $query->orderBy('departure_time')->get();

        return view('dashboard.index', [
            'routes' => $routes,
            'stations' => Station::all(),
            'activeSchedule' => $season,
        ]);
    }

    public function modal($id)
    {
        $route = Route::with([
            'train',
            'tickets' => function ($q) {
                $q->where('status', 'purchased');
            },
            'departureStation',
            'arrivalStation'
        ])->findOrFail($id);

        return view('dashboard.modal', compact('route'));
    }
}