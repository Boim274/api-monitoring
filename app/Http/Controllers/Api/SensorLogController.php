<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use PhpMqtt\Client\MqttClient;
use PhpMqtt\Client\ConnectionSettings;
use PhpMqtt\Client\Exceptions\DataTransferException;
use App\Models\Device;
use App\Models\Sensor;
use App\Models\SensorLog;

class MqttSubscriber extends Command
{
    protected $signature = 'mqtt:subscribe';
    protected $description = 'Subscribe to MQTT topics and save devices, sensors, and logs safely';

    public function handle()
    {
        $server   = env('MQTT_HOST', 'localhost');
        $port     = env('MQTT_PORT', 1883);
        $username = env('MQTT_USERNAME', null);
        $password = env('MQTT_PASSWORD', null);

        $clientId = env('MQTT_CLIENT_ID', 'laravel_mqtt') . '_' . rand(100, 999);

        $this->info("Starting MQTT Subscriber to $server:$port with clientId=$clientId ...");

        $connectionSettings = (new ConnectionSettings)
            ->setKeepAliveInterval(60)
            ->setLastWillTopic('offline')
            ->setLastWillMessage('Laravel disconnected')
            ->setUseTls(false);

        if ($username && $password) {
            $connectionSettings->setUsername($username)->setPassword($password);
        }

        $mqtt = new MqttClient($server, $port, $clientId);

        try {
            $mqtt->connect($connectionSettings, true);
            $this->info("Connected to MQTT broker!");
        } catch (\Exception $e) {
            $this->error("Failed to connect: " . $e->getMessage());
            return;
        }

        // Subscribe semua device topic: device/+
        $mqtt->subscribe('device/+', function ($topic, $message) {

            $this->info("Received message on topic: $topic");
            $this->info("Payload: $message");

            $data = json_decode($message, true);
            if (!$data) {
                $this->warn("Invalid JSON payload, skipping...");
                return;
            }

            $deviceName = $data['device_id'] ?? null;
            if (!$deviceName) {
                $this->warn("No device_id in payload, skipping...");
                return;
            }

            // Device create/update
            $device = Device::firstOrCreate(
                ['device_name' => $deviceName],
                ['status' => 'running', 'mqtt_topic' => "device/{$deviceName}"]
            );
            $device->status = 'running';
            $device->save();

            $this->info("Device saved: {$device->device_name} (ID: {$device->id})");

            // Sensor & log
            foreach ($data['sensors'] ?? [] as $category => $value) {

                $unit = match($category) {
                    'vibration'  => 'mm/s',
                    'pressure'   => 'bar',
                    'temperature'=> '°C',
                    'humidity'   => '%',
                    default      => null,
                };

                $sensor = Sensor::firstOrCreate(
                    ['device_id' => $device->id, 'category' => $category],
                    [
                        'sensor_name' => $device->device_name . ' ' . ucfirst($category),
                        'unit'        => $unit,
                        'mqtt_topic'  => "{$device->mqtt_topic}/{$category}",
                        'status'      => 'running',
                        'is_active'   => true
                    ]
                );

                $sensor->status = 'running';
                $sensor->last_seen_at = now();
                $sensor->save();

                // Tentukan status sensor & log
                $logData = [
                    'sensor_id' => $sensor->id,
                    'type'      => $data['type'] ?? 'data',
                    'logged_at' => now(),
                    'x'         => null,
                    'y'         => null,
                    'z'         => null,
                    'value'     => null,
                ];

                // Vibration / 3-axis sensor
                if (is_array($value)) {
                    $logData['x'] = isset($value['x']) ? (float)$value['x'] : null;
                    $logData['y'] = isset($value['y']) ? (float)$value['y'] : null;
                    $logData['z'] = isset($value['z']) ? (float)$value['z'] : null;
                } else {
                    $logData['value'] = (float)$value;
                }

                // Hitung status otomatis
                $logData['status']   = $this->calculateStatus($logData);
                $logData['is_alarm'] = ($logData['status'] === 'alarm');

                try {
                    SensorLog::create($logData);
                    $this->info("Sensor & log saved: {$category}, status: {$logData['status']}");
                } catch (\Exception $e) {
                    $this->error("Failed to save SensorLog for {$category}: " . $e->getMessage());
                }
            }

        }, 0);

        $this->info("Entering MQTT loop...");
        try {
            $mqtt->loop(true);
        } catch (DataTransferException $e) {
            $this->error("MQTT Data Transfer Exception: " . $e->getMessage());
        } catch (\Exception $e) {
            $this->error("MQTT loop failed: " . $e->getMessage());
        }
    }

    // Hitung status sensor / log
    private function calculateStatus($log)
    {
        if (isset($log['value'])) {
            if ($log['value'] === null) return 'offline';
            if ($log['value'] > 90) return 'alarm';
            if ($log['value'] > 0) return 'running';
            return 'stopped';
        }

        // 3-axis
        if (isset($log['x']) || isset($log['y']) || isset($log['z'])) {
            $max = max(array_filter([
                $log['x'] ?? 0,
                $log['y'] ?? 0,
                $log['z'] ?? 0
            ]));
            if ($max > 0.8) return 'alarm';
            if ($max > 0) return 'running';
            return 'stopped';
        }

        return 'offline';
    }
}
