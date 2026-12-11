<?php

namespace App\Http\Controllers;

use App\Models\Reading;
use App\Models\Alert;

class ReportController extends Controller
{
    public function index()
    {
        $totalReadings = Reading::count();
        $totalAnomalies = Alert::count();
        $normalReadings = Reading::where('status', 'Normal')->count();
        $anomalyReadings = Reading::where('status', 'Anomaly')->count();
        $anomalyRate = $totalReadings > 0 ? ($anomalyReadings / $totalReadings) * 100 : 0;
        $avgTemp = Reading::avg('temperature') ?? 0;
        $recentReadings = Reading::latest()->take(10)->get();

        return view('reports.index', compact(
            'totalReadings', 'totalAnomalies', 'normalReadings',
            'anomalyReadings', 'anomalyRate', 'avgTemp', 'recentReadings'
        ));
    }
}
