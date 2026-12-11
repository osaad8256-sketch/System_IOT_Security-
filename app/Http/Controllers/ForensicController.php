<?php

namespace App\Http\Controllers;

use App\Models\Reading;
use App\Models\Alert;

class ForensicController extends Controller
{
    public function timeline()
    {
        $readings = Reading::latest()->take(20)->get()->map(function($item) {
            $item->type = 'reading';
            return $item;
        });

        $alerts = Alert::latest()->take(20)->get()->map(function($item) {
            $item->type = 'alert';
            return $item;
        });

        $timeline = $readings->concat($alerts)->sortByDesc('created_at');

        return view('forensic.timeline', compact('timeline'));
    }
}
