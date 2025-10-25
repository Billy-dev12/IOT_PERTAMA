<?php

use App\Http\Controllers\SensorDataController;
use Illuminate\Http\Request;

Route::resource('/', SensorDataController::class,);