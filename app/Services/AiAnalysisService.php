<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AiAnalysisService
{
    protected $apiUrl;
    protected $model;
    protected $key;

    public function __construct()
    {
        $this->apiUrl = config('services.openai.url');
        $this->model = config('services.openai.model');
        $this->key = config('services.openai.key');
    }

    /**
     * Llama a la API de OpenAI con el prompt ya construido.
     * Devuelve array (parsed JSON) o null en error.
     */
    public function callChatModel(string $prompt)
    {
        try {
            $payload = [
                'model' => $this->model,
                'messages' => [
                    ['role' => 'system', 'content' => 'Eres una IA experta en monitoreo de invernaderos. Responde conciso y en JSON.'],
                    ['role' => 'user', 'content' => $prompt],
                ],
                'temperature' => 0.2,
                'max_tokens' => 600,
            ];

            $resp = Http::withToken($this->key)
                        ->post($this->apiUrl, $payload);

            if ($resp->successful()) {
                $data = $resp->json();

                // extraer texto de la respuesta (depende del formato)
                $text = $data['choices'][0]['message']['content'] ?? null;
                if (!$text) return null;

                // intentar parsear JSON devuelto por el modelo
                $json = json_decode($text, true);
                if (json_last_error() === JSON_ERROR_NONE) {
                    return $json;
                }

                // Si no es un JSON válido, intentamos extraer un bloque JSON dentro del texto
                if (preg_match('/\{.*\}/s', $text, $m)) {
                    $maybe = json_decode($m[0], true);
                    if (json_last_error() === JSON_ERROR_NONE) return $maybe;
                }

                // fallback: devolver texto crudo
                return ['raw' => $text];
            } else {
                Log::error('OpenAI error', ['status' => $resp->status(), 'body' => $resp->body()]);
                return null;
            }
        } catch (\Exception $e) {
            Log::error('AiAnalysisService exception: '.$e->getMessage());
            return null;
        }
    }

    /**
     * Construye prompt a partir de lecturas (temperaturas y humedades).
     */
    public function buildPrompt(array $temps, array $hums, string $sensorLabel = 'DHT11', int $limit = 20)
    {
        // Normalizar y armar resumen estadístico simple
        $computeStats = function(array $rows, $keyName = 'valor') {
            $values = array_map(function($r) use ($keyName) {
                return (float) ($r[$keyName] ?? $r->valor ?? 0);
            }, $rows);
            if (count($values) === 0) return null;
            sort($values);
            $count = count($values);
            $sum = array_sum($values);
            $mean = $sum / $count;
            $min = $values[0];
            $max = $values[$count-1];
            // desv estandar simple
            $variance = array_sum(array_map(fn($v)=>($v-$mean)*($v-$mean), $values)) / $count;
            $std = sqrt($variance);
            return compact('count','mean','min','max','std','values');
        };

        $tstats = $computeStats($temps);
        $hstats = $computeStats($hums);

        $samplesT = array_map(function($r){
            return ['t' => (string)($r->hora_lectura ?? $r['hora_lectura'] ?? ''), 'v' => (float)($r->valor ?? $r['temperature'] ?? 0)];
        }, $temps);

        $samplesH = array_map(function($r){
            return ['t' => (string)($r->hora_lectura ?? $r['hora_lectura'] ?? ''), 'v' => (float)($r->valor ?? $r['humidity'] ?? 0)];
        }, $hums);

        $prompt = "Tengo lecturas del sensor {$sensorLabel}. 
Analiza las lecturas y responde SOLO en JSON con el formato:
{
  \"temp\": {\"riesgo\":\"bajo|medio|alto|critico\", \"mensaje\":\"...\", \"estado\":\"OK|Atención|Acción inmediata\", \"recomendacion\":\"...\"},
  \"hum\": {\"riesgo\":\"bajo|medio|alto|critico\", \"mensaje\":\"...\",\"estado\":\"OK|Atención|Acción inmediata\",\"recomendacion\":\"...\"}
}

Provee explicaciones cortas basadas en estadísticas y tendencias.

Lecturas de temperatura (últimas {$limit} muestras):\n
STATS_TEMP: " . json_encode($tstats) . "\n
MUESTRAS_TEMP: " . json_encode($samplesT) . "\n\n

Lecturas de humedad (últimas {$limit} muestras):\n
STATS_HUM: " . json_encode($hstats) . "\n
MUESTRAS_HUM: " . json_encode($samplesH) . "\n\n

Reglas importantes:
- Si temperatura < 12°C -> riesgo alto para cultivos sensibles a frío.
- Si humedad < 30% -> riesgo de estrés hídrico.
- Si hay caída rápida (> 5% entre muestras consecutivas) mencionar posible falla de sensor o pérdida de agua/ventilación.
- Señala una recomendación accionable (ej. 'prender calefacción 2h', 'activar riego por 10 min').

Responde conciso. Sólo el JSON.";
        return $prompt;
    }
}
