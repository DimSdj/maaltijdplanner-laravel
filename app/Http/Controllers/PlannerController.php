<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;

class PlannerController extends Controller
{
    public function index(Request $request)
    {
        $start = Carbon::now()->startOfWeek(); // ma-zo
        $days = collect(range(0, 6))->map(fn($i) => $start->copy()->addDays($i));

        // Demo-slots volgens ontwerp
        $slots = ['Ontbijt', 'Lunch', 'Diner', 'Snack'];

        // TODO: vervang met echte data uit DB
        $planned = [];   // ['2025-10-02']['Lunch'] = ['name'=>'Kip salade','kcal'=>450];

        // Filters (zoek + tags) – nog dummy
        $q = $request->query('q');
        $activeTags = $request->query('tags', []); // array

        return view('planner.index', compact('days', 'slots', 'planned', 'q', 'activeTags'));
    }

    public function add(Request $request)
    {
        // TODO: validate & save
        return back()->with('status', 'Gerecht toegevoegd aan planner.');
    }

    public function remove(Request $request)
    {
        // TODO: validate & delete
        return back()->with('status', 'Gerecht verwijderd.');
    }
}
