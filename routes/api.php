<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\PumpController; 

Route::get('/sensor-data/latest', function() {
    $data = DB::table('sensor_data')
        // Ganti orderBy dengan mencari ID terbesar (paling baru)
        ->latest('id') // Atau ->orderBy('id', 'desc')
        ->first();

    return response()->json($data);
});


// Route untuk mengubah mode pompa (Auto/Manual)
Route::post('/pump/set-mode', [PumpController::class, 'setMode']);

// Route untuk kontrol ON/OFF pompa (hanya berlaku di mode Manual)
Route::post('/pump/set-manual', [PumpController::class, 'setManual']);
Route::post('/pump/set-distance', [PumpController::class, 'setDistance']);
