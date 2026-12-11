<?php

namespace App\Http\Controllers;

use App\Models\Reading;
use App\Models\Alert;
use App\Models\Device;
use Illuminate\Support\Facades\Http;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. إحصائيات أساسية
        $totalDevices = Device::count();
        $totalReadings = Reading::count();
        $totalIncidents = Alert::count();
        $averageTemperature = Reading::avg('temperature') ?? 0;

        // 2. حالة القراءات (Normal vs Anomaly)
        $normalReadings = Reading::where('status', 'Normal')->count();
        $anomalyReadings = Reading::where('status', 'Anomaly')->count();

        // 3. بيانات الرسم البياني
        $latestReadings = Reading::latest()->take(10)->get()->reverse();
        $labels = $latestReadings->map(fn($item) => $item->created_at->format('H:i'));
        $temps = $latestReadings->pluck('temperature');

        // 4. التنبؤ
        $last5Temps = Reading::latest()->take(5)->pluck('temperature')->toArray();
        $predictionData = ['predicted_temperature' => 0, 'risk_score' => 0, 'risk_level' => 'Low'];
        if (count($last5Temps) >= 3) {
            try {
                $response = Http::timeout(5)->post('http://127.0.0.1:8001/predict', ['last_temps' => $last5Temps]);
                if ($response->successful()) $predictionData = $response->json();
            } catch (\Exception $e) {}
        }

        // 5. آخر الحوادث
        $recentIncidents = Alert::latest()->take(5)->get();

        return view('dashboard.index', compact(
            'totalDevices', 'totalReadings', 'totalIncidents',
            'averageTemperature', 'normalReadings', 'anomalyReadings',
            'labels', 'temps', 'predictionData', 'recentIncidents'
        ));
    }
}
