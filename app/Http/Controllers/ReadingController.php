<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reading;
use App\Models\Alert;
use Illuminate\Support\Facades\Http;

class ReadingController extends Controller
{
    public function index()
    {
        $readings = Reading::latest()->get();
        return view('readings.index', compact('readings'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'temperature' => 'required|numeric',
            'power_value' => 'required|numeric',
        ]);

        $reading = Reading::create([
            'device_id' => 'ESP-001',
            'temperature' => $validated['temperature'],
            'power_value' => $validated['power_value'],
            'status' => 'Pending',
        ]);

        try {
            $response = Http::timeout(5)->post('http://127.0.0.1:8001/analyze', [
                'temperature' => $validated['temperature'],
                'power_value' => $validated['power_value'],
            ]);

            if ($response->successful()) {
                $aiResult = $response->json();
                $reading->update([
                    'status' => $aiResult['status'],
                    'anomaly_probability' => $aiResult['anomaly_probability'],
                ]);

                if ($aiResult['status'] === 'Anomaly') {
                    Alert::create([
                        'reading_id' => $reading->id,
                        'device_id' => 'ESP-001',
                        'message' => 'Abnormal reading! Temp: ' . $validated['temperature'] . ', Power: ' . $validated['power_value'],
                        'severity' => 'high',
                    ]);
                }
            } else {
                $reading->update(['status' => 'AI Error']);
            }
        } catch (\Exception $e) {
            $reading->update(['status' => 'AI Offline']);
        }

        return redirect()->route('readings.index')->with('success', 'Reading processed successfully!');
    }
}
