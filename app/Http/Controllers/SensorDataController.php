<?php

namespace App\Http\Controllers;

use App\Models\SensorData; // Pastikan ini di-import
use App\Models\SensorReading;
use Illuminate\Http\Request;

class SensorDataController extends Controller
{
    public function index()
    {
        // Ambil data terbaru untuk tampilan awal
        $latestData = SensorReading::latest()->first(); 

        return view('dashboard', [ // <-- Nama view baru
            'data' => $latestData
        ]);
    }
}