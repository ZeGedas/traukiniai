<?php

namespace App\Http\Controllers;

use App\Models\Route;
use App\Models\Train;
use App\Models\Station;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;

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
            'train_id' => 'required|exists:trains,id',
            'departure_station_id' => 'required|exists:stations,id',
            'arrival_station_id' => 'required|exists:stations,id|different:departure_station_id',
            'departure_time' => 'required|date_format:H:i',
            'arrival_time' => 'required|date_format:H:i',
            'price' => 'required|numeric|min:0',
        ], [
            'train_id.required' => 'Būtina pasirinkti traukinį',
            'train_id.exists' => 'Pasirinktas traukinys neegzistuoja',
            'departure_station_id.required' => 'Būtina pasirinkti išvykimo stotį',
            'departure_station_id.exists' => 'Pasirinkta išvykimo stotis neegzistuoja',
            'arrival_station_id.required' => 'Būtina pasirinkti atvykimo stotį',
            'arrival_station_id.exists' => 'Pasirinkta atvykimo stotis neegzistuoja',
            'arrival_station_id.different' => 'Atvykimo stotis negali būti tokia pati kaip išvykimo stotis',
            'departure_time.required' => 'Būtina nurodyti išvykimo laiką',
            'departure_time.date_format' => 'Išvykimo laikas turi būti formatu HH:MM',
            'arrival_time.required' => 'Būtina nurodyti atvykimo laiką',
            'arrival_time.date_format' => 'Atvykimo laikas turi būti formatu HH:MM',
            'price.required' => 'Būtina nurodyti kainą',
            'price.numeric' => 'Kaina turi būti skaičius',
            'price.min' => 'Kaina negali būti neigiama',
        ]);

        $departureTime = Carbon::createFromFormat('H:i', $request->departure_time);
        $arrivalTime = Carbon::createFromFormat('H:i', $request->arrival_time);
        
        if ($arrivalTime->lte($departureTime)) {
            throw ValidationException::withMessages([
                'arrival_time' => 'Atvykimo laikas turi būti vėlesnis nei išvykimo laikas',
            ]);
        }

        $schedule = Schedule::where('season', $season)->firstOrFail();
        $train = Train::findOrFail($request->train_id);

        $fakeDate = '1970-01-01';
        $depTime = $request->departure_time;
        $arrTime = $request->arrival_time;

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

        $template->update(['group_id' => $template->id]);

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
            ->with('success', 'Reisas sėkmingai sukurtas visam sezonui!');
    }


    public function edit($season, Route $route)
    {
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
            'train_id' => 'required|exists:trains,id',
            'departure_station_id' => 'required|exists:stations,id',
            'arrival_station_id' => 'required|exists:stations,id|different:departure_station_id',
            'departure_time' => 'required|date_format:H:i',
            'arrival_time' => 'required|date_format:H:i',
        ], [
            'train_id.required' => 'Būtina pasirinkti traukinį',
            'train_id.exists' => 'Pasirinktas traukinys neegzistuoja',
            'departure_station_id.required' => 'Būtina pasirinkti išvykimo stotį',
            'departure_station_id.exists' => 'Pasirinkta išvykimo stotis neegzistuoja',
            'arrival_station_id.required' => 'Būtina pasirinkti atvykimo stotį',
            'arrival_station_id.exists' => 'Pasirinkta atvykimo stotis neegzistuoja',
            'arrival_station_id.different' => 'Atvykimo stotis negali būti tokia pati kaip išvykimo stotis',
            'departure_time.required' => 'Būtina nurodyti išvykimo laiką',
            'departure_time.date_format' => 'Išvykimo laikas turi būti formatu HH:MM',
            'arrival_time.required' => 'Būtina nurodyti atvykimo laiką',
            'arrival_time.date_format' => 'Atvykimo laikas turi būti formatu HH:MM',
        ]);

        $departureTime = Carbon::createFromFormat('H:i', $request->departure_time);
        $arrivalTime = Carbon::createFromFormat('H:i', $request->arrival_time);
        
        if ($arrivalTime->lte($departureTime)) {
            throw ValidationException::withMessages([
                'arrival_time' => 'Atvykimo laikas turi būti vėlesnis nei išvykimo laikas',
            ]);
        }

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
            ->with('success', 'Visi sezono reisai sėkmingai atnaujinti!');
    }
}