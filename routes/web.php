<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReadingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DeviceController;
use App\Http\Controllers\IncidentController;
use App\Http\Controllers\ForensicController;
use App\Http\Controllers\ReportController;

// 1. الصفحة الرئيسية (Overview)
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// 2. صفحة القراءات (Readings)
Route::get('/readings', [ReadingController::class, 'index'])->name('readings.index');

// 3. إدارة الأجهزة (Devices)
Route::get('/devices', [DeviceController::class, 'index'])->name('devices.index');
Route::get('/devices/create', [DeviceController::class, 'create'])->name('devices.create');
Route::post('/devices', [DeviceController::class, 'store'])->name('devices.store');
Route::get('/devices/{id}', [DeviceController::class, 'show'])->name('devices.show');

// 4. الحوادث (Incidents)
Route::get('/incidents', [IncidentController::class, 'index'])->name('incidents.index');
Route::get('/incidents/{id}', [IncidentController::class, 'show'])->name('incidents.show');

// 5. التحقيق الجنائي (Forensics)
Route::get('/forensic', [ForensicController::class, 'timeline'])->name('forensic.timeline');

// 6. التقارير (Reports)
Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

// 7. صفحة المحاكاة (Simulate)
Route::get('/simulate', function () {
    return view('simulate');
})->name('simulate');

// 8. مسارات استقبال البيانات (من الفورم ومن الـ ESP)
Route::post('/simulate', [ReadingController::class, 'store'])->name('simulate.store');
Route::post('/api/readings', [ReadingController::class, 'store'])->name('readings.store');

// 9. مسارات اتصال الجهاز (Heartbeat & Latest Connected)
Route::post('/api/device-connect', [DeviceController::class, 'connect'])->name('device.connect');
Route::get('/api/latest-connected', [DeviceController::class, 'latestConnected'])->name('device.latest');
