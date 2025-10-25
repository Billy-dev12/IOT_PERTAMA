<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SensorReading extends Model
{
    use HasFactory;

    // PASTIKAN NAMA TABEL SAMA DENGAN DI DATABASE ANDA
    protected $table = 'sensor_data'; 
    
    // Semua field yang dikirim ESP8266 harus ada di sini
    protected $fillable = [
        'temperature',
        'humidity',
        'distance',
        'soil_moisture_percent', // NAMA KUNCI ASLI DARI JSON
        'pump_status',
        'pump_mode',            // <--- DITAMBAHKAN
        'min_distance',         // <--- DITAMBAHKAN
    ];

    protected $casts = [
        'pump_status' => 'boolean', 
        'pump_mode' => 'integer',   // <--- DITAMBAHKAN
        'min_distance' => 'integer', // <--- DITAMBAHKAN
        'temperature' => 'float',
        'humidity' => 'integer',     // Biasanya integer, bukan float
        'distance' => 'integer',
        'soil_moisture_percent' => 'integer', // KUNCI DARI JSON YANG BENAR
    ];
}