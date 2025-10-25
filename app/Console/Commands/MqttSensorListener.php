<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use PhpMqtt\Client\MqttClient;
use PhpMqtt\Client\ConnectionSettings;
use Illuminate\Support\Facades\DB;
use App\Events\SensorDataReceived; // Pastikan Event ini tersedia

class MqttSensorListener extends Command
{
    protected $signature = 'mqtt:listen';
    protected $description = 'Listen to MQTT topic from ESP8266';

    public function handle()
    {
        $server = 'broker.hivemq.com';
        $port = 1883;
        $clientId = 'LaravelListener001';
        $topic = 'sawah/iot/data/001'; // Topik Data Sensor dari ESP

        $connectionSettings = (new ConnectionSettings)
            ->setUsername(null)
            ->setPassword(null)
            ->setUseTls(false);

        $mqtt = new MqttClient($server, $port, $clientId);

        try {
            $mqtt->connect($connectionSettings, true);
            $this->info("Connected to MQTT broker ✅");
        } catch (\Exception $e) {
            $this->error("MQTT connect error: " . $e->getMessage());
            return;
        }

        $this->info("Listening to topic: {$topic}");

        $mqtt->subscribe($topic, function (string $topic, string $message) use ($mqtt) {
            $this->info("📩 Message received: {$message}");
            $data = json_decode($message, true);

            if (is_array($data)) {

                // --- UPDATE PENTING DI BAGIAN INI ---

                DB::table('sensor_data')->insert([
                    'temperature' => $data['temperature'] ?? null,
                    'humidity' => $data['humidity'] ?? null,
                    'distance' => $data['distance'] ?? null,
                    'soil_moisture_percent' => $data['soil_moisture_percent'] ?? null,
                    'pump_status' => $data['pump_status'] ?? 0,

                    // TAMBAHAN BARU DARI KODE ESP8266
                    'pump_mode' => $data['pump_mode'] ?? 0,
                    'min_distance' => $data['min_distance'] ?? 15,

                    'created_at' => now(),
                ]);
                $this->info("Data saved successfully to DB. ✅");

                // --- END UPDATE ---

                event(new SensorDataReceived($data));
            } else {
                $this->warn("Received invalid JSON or missing data.");
            }
        });

        $mqtt->loop(true); // listen terus, blocking
    }
}