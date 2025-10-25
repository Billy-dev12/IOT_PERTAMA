<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PhpMqtt\Client\Facades\MQTT;

class PumpController extends Controller
{
    // Topik kontrol harus sesuai dengan kode ESP8266
    protected $topicMode = 'sawah/iot/cmd/mode';     // AUTO atau MANUAL
    protected $topicManual = 'sawah/iot/cmd/pump';   // ON atau OFF
    protected $topicJarak = 'sawah/iot/cmd/jarak';   // <--- TOPIC BARU UNTUK JARAK
    
    // 1. Mengubah Mode (AUTO atau MANUAL)
    public function setMode(Request $request)
    {
        $mode = strtoupper($request->input('mode')); 
        
        if (!in_array($mode, ['AUTO', 'MANUAL'])) {
            return response()->json(['message' => 'Invalid mode specified.'], 400);
        }

        try {
            // Kirim pesan MQTT ke broker
            MQTT::publish($this->topicMode, $mode);
            
            return response()->json([
                'message' => "Mode pompa berhasil diubah ke {$mode} via MQTT.",
                'mode' => $mode
            ]);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to publish MQTT message: ' . $e->getMessage()], 500);
        }
    }

    // 2. Kontrol ON/OFF (Hanya saat mode MANUAL)
    public function setManual(Request $request)
    {
        $status = strtoupper($request->input('status')); 

        if (!in_array($status, ['ON', 'OFF'])) {
            return response()->json(['message' => 'Invalid status specified.'], 400);
        }
        
        try {
            // Kirim pesan MQTT ke broker
            MQTT::publish($this->topicManual, $status);
            
            return response()->json([
                'message' => "Pompa diatur ke {$status} (Manual Command) via MQTT.",
                'status' => $status
            ]);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to publish MQTT message: ' . $e->getMessage()], 500);
        }
    }
    
    // 3. Mengubah Batas Jarak Minimum (Custom CM) <--- FUNGSI BARU
    public function setDistance(Request $request)
    {
        // Ambil nilai jarak sebagai string, sesuai kebutuhan payload MQTT
        $distance = $request->input('distance');
        
        // Validasi: Pastikan nilai adalah angka dan dalam batas aman (misalnya 1-50 cm)
        if (!is_numeric($distance) || $distance < 1 || $distance > 50) {
             return response()->json(['message' => 'Masukkan nilai jarak yang valid (1 - 50 cm).'], 400);
        }

        try {
            // Kirim pesan MQTT ke topik jarak
            MQTT::publish($this->topicJarak, (string)$distance);
            
            return response()->json([
                'message' => "Batas jarak minimum diatur ke {$distance} cm.",
                'min_distance' => (int)$distance
            ]);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to publish MQTT message: ' . $e->getMessage()], 500);
        }
    }
}