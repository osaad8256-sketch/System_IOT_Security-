<?php

namespace App\Http\Controllers;

use App\Models\Device;
use Illuminate\Http\Request;

class DeviceController extends Controller
{
    public function index()
    {
        $devices = Device::latest()->get();
        return view('devices.index', compact('devices'));
    }

    public function create()
    {
        return view('devices.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'device_code' => 'required|unique:devices',
            'name' => 'required|string',
            'status' => 'required|in:Online,Offline',
        ]);

        $validated['last_seen_at'] = now();
        Device::create($validated);

        return redirect()->route('devices.index')->with('success', 'Device added successfully!');
    }

    public function show($id)
    {
        $device = Device::findOrFail($id);
        return view('devices.show', compact('device'));
    }

    public function connect(Request $request)
    {
        $deviceCode = $request->input('device_code', 'ESP-001');

        $device = Device::where('device_code', $deviceCode)->first();
        if ($device) {
            $device->last_seen_at = now();
            $device->status = 'Online';
            $device->save();
        } else {
            Device::create([
                'device_code' => $deviceCode,
                'name' => 'ESP8266',
                'status' => 'Online',
                'last_seen_at' => now(),
            ]);
        }

        return response()->json(['message' => 'Device connected successfully']);
    }

    public function latestConnected()
    {
        $latestDevice = Device::where('status', 'Online')
                            ->latest('last_seen_at')
                            ->first();
        return response()->json($latestDevice);
    }
}
