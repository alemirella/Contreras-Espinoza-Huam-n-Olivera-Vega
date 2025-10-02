<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HistoricalRecord;
use App\Models\Prediction;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PredictionController extends Controller
{
    /**
     * Mostrar tabla de registros históricos (HU-05)
     */
    public function index(Request $request)
    {
        $start = $request->get('start');
        $end = $request->get('end');

        $predictions = [];

        // Si no hay rango definido, tomar últimos 30 días por defecto
        if (!$start || !$end) {
            $end = now()->format('Y-m-d');
            $start = now()->subDays(30)->format('Y-m-d');
        }

        $records = HistoricalRecord::where('user_id', Auth::id())
            ->whereBetween('date', [$start, $end])
            ->get();

        if ($records->count() > 0) {
            // Total, promedio, max, min
            $total   = $records->sum('afluencia_turistica');
            $average = round($records->avg('afluencia_turistica'), 1);
            $max     = $records->max('afluencia_turistica');
            $min     = $records->min('afluencia_turistica');

            // Clima random si hay nulos
            $climas = $records->pluck('clima')->map(function($c){
                return match($c){
                    1 => 'Soleado',
                    2 => 'Nublado',
                    3 => 'Lluvioso',
                    4 => 'Caluroso',
                    default => ['Soleado','Nublado','Lluvioso','Caluroso'][rand(0,3)]
                };
            })->unique()->implode(', ');

            // Día festivo
            $diasFestivos = $records->pluck('dia_festivo')->contains(1) ? 'Sí' : 'No';

            $predictions[] = (object)[
                'period'      => \Carbon\Carbon::parse($start)->format('d/m/Y') . ' - ' . \Carbon\Carbon::parse($end)->format('d/m/Y'),
                'days_range'  => $records->count(),
                'total'       => $total,
                'average'     => $average,
                'max_value'   => $max,
                'min_value'   => $min,
                'clima'       => $climas,
                'dia_festivo' => $diasFestivos
            ];
        }

        return view('predictions.index', [
            'monthly' => $predictions,
            'start'   => $start,
            'end'     => $end
        ]);
    }


    /**
     * Formulario para predecir (HU-04)
     */
    public function create()
    {
        return view('predictions.create');
    }

    /**
     * Generar predicción aleatoria y redirigir al índice
     */
    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'days' => 'required|in:7,15,30',
        ]);

        $startDate = $request->date;
        $endDate   = date('Y-m-d', strtotime($startDate . ' + ' . ($request->days - 1) . ' days'));

        // Generar predicciones aleatorias (solo ejemplo)
        for ($i = 0; $i < $request->days; $i++) {
            $date = date('Y-m-d', strtotime($startDate . " + $i days"));
            Prediction::create([
                'user_id' => Auth::id(),
                'date' => $date,
                'predicted_count' => rand(50, 300),
                'model_version' => 'v1.0',
                'input_features' => null,
            ]);
        }

        return redirect()->route('predictions.index', [
            'start' => $startDate,
            'end'   => $endDate
        ])->with('success', '✅ Predicción generada correctamente.');
    }
}
