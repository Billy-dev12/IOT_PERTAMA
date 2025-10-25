<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSensorDataTable extends Migration
{
    public function up()
    {
Schema::create('sensor_data', function (Blueprint $table) {
    $table->id();
    
    // Data Sensor
    $table->float('temperature')->nullable();
    $table->integer('humidity')->nullable();
    $table->integer('distance')->nullable();
    $table->integer('soil_moisture_percent')->nullable();
    
    // Data Kontrol Pompa yang Hilang
    // Tambahkan pump_mode (0=Auto, 1=Manual)
    $table->unsignedTinyInteger('pump_mode')->default(0); 
    // Tambahkan min_distance (Batas Jarak Pompa)
    $table->integer('min_distance')->default(15); 
    
    // Data Status Pompa
    $table->boolean('pump_status')->default(0); 
    
    // Timestamps
    $table->timestamps();
});
    }

    public function down()
    {
        Schema::dropIfExists('sensor_data');
    }
}
