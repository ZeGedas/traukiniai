<?php

namespace App\Http\Controllers;

use App\Models\Route;
use App\Models\Train;
use App\Models\Station;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Carbon\Carbon;

class WorkerRouteController extends Controller
{
    public function index($season)
    {
        $schedule = Schedule::where('season', $season)->firstOrFail();

        $routes = Route::where('schedule_id', $schedule->id)
            ->where('group_id', \DB::raw('id')) // rodyti tik šablonus
            ->orderBy('departure_time')
            ->get();

        return view('worker.routes.index', compact('routes', 'season'));
    }


    public function create($season)
    {
        return view('worker.routes.create', [
            'stations' => Station::all(),
            'trains' => Train::all(),
            'season' => $season,
        ]);
    }


    public function store(Request $request, $season)
    {
        $request->validate([
            'train_id' => 'required',
            'departure_station_id' => 'required',
            'arrival_station_id' => 'required|different:departure_station_id',
            'departure_time' => 'required',
            'arrival_time' => 'required',
            'price' => 'required|numeric|min:0',
        ]);

        $schedule = Schedule::where('season', $season)->firstOrFail();

        $train = Train::findOrFail($request->train_id);

        $fakeDate = '1970-01-01';
        $depTime = $request->departure_time;
        $arrTime = $request->arrival_time;

        // CREATE TEMPLATE
        $template = Route::create([
            'train_id' => $request->train_id,
            'departure_station_id' => $request->departure_station_id,
            'arrival_station_id' => $request->arrival_station_id,
            'departure_time' => $fakeDate . ' ' . $depTime . ':00',
            'arrival_time' => $fakeDate . ' ' . $arrTime . ':00',
            'schedule_id' => $schedule->id,
            'price' => $request->price,
            'seat_count' => $train->base_seat_count,
            'group_id' => null,
        ]);

        // UPDATE template with its own group_id
        $template->update(['group_id' => $template->id]);

        // CREATE DAILY ROUTES
        $start = Carbon::parse($schedule->start_date);
        $end = Carbon::parse($schedule->end_date);

        while ($start->lte($end)) {

            Route::create([
                'train_id' => $request->train_id,
                'departure_station_id' => $request->departure_station_id,
                'arrival_station_id' => $request->arrival_station_id,
                'departure_time' => $start->format('Y-m-d') . ' ' . $depTime . ':00',
                'arrival_time' => $start->format('Y-m-d') . ' ' . $arrTime . ':00',
                'schedule_id' => $schedule->id,
                'price' => $request->price,
                'seat_count' => $train->base_seat_count,
                'group_id' => $template->id,
            ]);

            $start->addDay();
        }

        return redirect()->route('worker.routes.index', ['season' => $season])
            ->with('success', 'Reisas sukurtas visam sezonui!');
    }


    public function edit($season, Route $route)
    {
        // If this is a daily copy → open the template
        if ($route->group_id !== $route->id) {
            $route = Route::findOrFail($route->group_id);
        }

        return view('worker.routes.edit', [
            'route' => $route,
            'stations' => Station::all(),
            'trains' => Train::all(),
            'season' => $season,
        ]);
    }


    public function update(Request $request, $season, Route $route)
    {
        $request->validate([
            'train_id' => 'required',
            'departure_station_id' => 'required',
            'arrival_station_id' => 'required|different:departure_station_id',
            'departure_time' => 'required',
            'arrival_time' => 'required',
        ]);

        if ($route->group_id !== $route->id) {
            $template = Route::findOrFail($route->group_id);
        } else {
            $template = $route;
        }

        $groupId = $template->id;

        $allRoutes = Route::where('group_id', $groupId)->get();

        foreach ($allRoutes as $r) {
            if ($r->id === $template->id) {
                $date = '1970-01-01';
            } else {
                $date = Carbon::parse($r->departure_time)->format('Y-m-d');
            }

            $r->update([
                'train_id' => $request->train_id,
                'departure_station_id' => $request->departure_station_id,
                'arrival_station_id' => $request->arrival_station_id,
                'departure_time' => $date . ' ' . $request->departure_time . ':00',
                'arrival_time' => $date . ' ' . $request->arrival_time . ':00',
            ]);
        }

        return redirect()
            ->route('worker.routes.index', ['season' => $season])
            ->with('success', 'Visi sezono reisai atnaujinti!');
    }
}
