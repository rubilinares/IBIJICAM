<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DthReading;
use App\Models\Analysis;
use App\Services\AiAnalysisService;
use Illuminate\Http\Request;

class AIAnalysisController extends Controller
{
    protected $ai;

    public function __construct(AiAnalysisService $ai)
    {
        $this->ai = $ai;
    }

    public function analyze(Request $request)
    {
        $limit = (int) $request->get('limit', 20);

        // LEER TEMPERATURA
        $temps = DthReading::where('sensor_id', 5)
            ->orderBy('hora_lectura','desc')
            ->limit($limit)
            ->get(['valor','hora_lectura']);

        // LEER HUMEDAD
        $hums = DthReading::where('sensor_id', 7)
            ->orderBy('hora_lectura','desc')
            ->limit($limit)
            ->get(['valor','hora_lectura']);

        // Construir prompt
        $prompt = $this->ai->buildPrompt($temps->toArray(), $hums->toArray(), 'DHT11', $limit);

        // Llamar a OpenAI
        $analysis = $this->ai->callChatModel($prompt);

        if (!$analysis) {
            return response()->json(['success'=>false,'message'=>'Error al generar análisis'], 500);
        }

        // Tomar las fechas reales convertidas a DATETIME
        $start = optional($temps->last())->hora_lectura;
        $end   = optional($temps->first())->hora_lectura;

        // Si vienen en formato HH:mm:ss → convertir a datetime
        if ($start && strlen($start) === 8) {
            $start = now()->toDateString() . ' ' . $start;
        }
        if ($end && strlen($end) === 8) {
            $end = now()->toDateString() . ' ' . $end;
        }

        // GUARDAR ANALISIS
        $record = Analysis::create([
            'sensor_id' => null,
            'type' => 'both',
            'start_time' => $start,
            'end_time' => $end,
            'summary' => $analysis,
            'created_by' => auth()->id() ?? null
        ]);

        return response()->json([
            'success' => true,
            'analysis' => $analysis,
            'analysis_id' => $record->id
        ]);
    }
}
