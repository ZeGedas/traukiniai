<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Route;
use App\Models\Train;
use App\Models\Station;
use Carbon\Carbon;

class RouteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $routes = Route::with('train')->get();
        $trains = Train::all();
        $stations = Station::all();
        return view('routes.index', compact('routes', 'trains', 'stations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $trains = Train::all();
        $stations = Station::all();
        return view('routes.create', compact('trains','stations'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'train_id' => 'required|exists:trains,id',
            'departure_station_id' => 'required|exists:stations,id',
            'arrival_station_id' => 'required|exists:stations,id|different:departure_station_id',
            'departure_time' => 'required|date',
            'arrival_time' => 'required|date|after:departure_time',
            'price' => 'required|numeric|min:0',
            'recurrence' => 'required|in:none,daily,weekly',
        ]);

        // Pagrindinis reisas
        $route = Route::create([
            'train_id' => $request->train_id,
            'departure_station_id' => $request->departure_station_id,
            'arrival_station_id' => $request->arrival_station_id,
            'departure_time' => $request->departure_time,
            'arrival_time' => $request->arrival_time,
            'price' => $request->price,
            'recurrence' => $request->recurrence,
        ]);

        // Generuojame ateities reisus pagal recurrence
        if ($route->recurrence !== 'none') {
            $count = 10; // kiek ateities reisų generuoti
            $departure = Carbon::parse($route->departure_time);
            $arrival = Carbon::parse($route->arrival_time);

            for ($i = 1; $i <= $count; $i++) {
                if ($route->recurrence == 'daily') {
                    $departure->addDay();
                    $arrival->addDay();
                } elseif ($route->recurrence == 'weekly') {
                    $departure->addWeek();
                    $arrival->addWeek();
                }

                Route::create([
                    'train_id' => $route->train_id,
                    'departure_station_id' => $route->departure_station_id,
                    'arrival_station_id' => $route->arrival_station_id,
                    'departure_time' => $departure,
                    'arrival_time' => $arrival,
                    'price' => $route->price,
                    'recurrence' => 'none', // kopijos yra vienkartinės
                ]);
            }
        }

        return redirect('/routes')->with('success', 'Reisas sukurtas sėkmingai!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Route $route)
    {
        $trains = Train::all();
        $stations = Station::all();
        return view('routes.edit', compact('route', 'trains', 'stations'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Route $route)
    {
        $request->validate([
            'train_id' => 'required|exists:trains,id',
            'departure_station_id' => 'required|exists:stations,id',
            'arrival_station_id' => 'required|exists:stations,id|different:departure_station_id',
            'departure_time' => 'required|date',
            'arrival_time' => 'required|date|after:departure_time',
            'price' => 'required|numeric|min:0',
            'recurrence' => 'required|in:none,daily,weekly',
        ]);

        $route->update([
            'train_id' => $request->train_id,
            'departure_station_id' => $request->departure_station_id,
            'arrival_station_id' => $request->arrival_station_id,
            'departure_time' => $request->departure_time,
            'arrival_time' => $request->arrival_time,
            'price' => $request->price,
            'recurrence' => $request->recurrence,
        ]);

        // Tik nauji ateities reisai pagal recurrence
        if ($route->recurrence !== 'none') {
            $count = 10;
            $departure = Carbon::parse($route->departure_time);
            $arrival = Carbon::parse($route->arrival_time);

            for ($i = 1; $i <= $count; $i++) {
                if ($route->recurrence == 'daily') {
                    $departure->addDay();
                    $arrival->addDay();
                } elseif ($route->recurrence == 'weekly') {
                    $departure->addWeek();
                    $arrival->addWeek();
                }

                Route::create([
                    'train_id' => $route->train_id,
                    'departure_station_id' => $route->departure_station_id,
                    'arrival_station_id' => $route->arrival_station_id,
                    'departure_time' => $departure,
                    'arrival_time' => $arrival,
                    'price' => $route->price,
                    'recurrence' => 'none',
                ]);
            }
        }

        return redirect('/routes')->with('success','Reisas atnaujintas sėkmingai!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Route $route)
    {
        $route->delete();
        return redirect()->route('routes.index')->with('success', 'Reisas pašalintas sėkmingai!');
    }
}
