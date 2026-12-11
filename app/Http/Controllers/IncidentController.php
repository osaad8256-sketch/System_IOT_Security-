<?php

namespace App\Http\Controllers;

use App\Models\Alert;

class IncidentController extends Controller
{
    public function index()
    {
        $incidents = Alert::latest()->paginate(10);
        return view('incidents.index', compact('incidents'));
    }

    public function show($id)
    {
        $incident = Alert::findOrFail($id);
        return view('incidents.show', compact('incident'));
    }
}
