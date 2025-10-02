<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HistoricalRecord;
use Illuminate\Support\Facades\Auth;
use PhpOffice\PhpSpreadsheet\IOFactory;

class HistoricalRecordController extends Controller
{
    /**
     * Mostrar formulario de creación.
     */
    public function create()
    {
        return view('historical_records.create');
    }

    /**
     * Guardar registro histórico manual.
     */
    public function store(Request $request)
    {
        // Validaciones
        $request->validate([
            'date' => 'required|date',
            'clima' => 'required|integer|in:1,2,3,4',
            'afluencia_turistica' => 'required|integer|min:0',
            'num_reservas' => 'required|integer|min:0',
            'porcentaje_ocupacion' => 'required|numeric|min:0|max:100',
            'dia_festivo' => 'required|boolean',
            'meta' => 'nullable|string',
        ]);

        // Procesar meta (puede ser texto o JSON)
        $metaInput = $request->input('meta');
        if ($metaInput) {
            $decoded = json_decode($metaInput, true);
            $meta = (json_last_error() === JSON_ERROR_NONE && is_array($decoded))
                    ? $decoded
                    : ['notes' => $metaInput];
        } else {
            $meta = null;
        }

        // Crear registro
        HistoricalRecord::create([
            'user_id'              => Auth::id(),
            'date'                 => $request->date,
            'clima'                => $request->clima,
            'afluencia_turistica'  => $request->afluencia_turistica,
            'num_reservas'         => $request->num_reservas,
            'porcentaje_ocupacion' => $request->porcentaje_ocupacion,
            'dia_festivo'          => $request->dia_festivo,
            'meta'                 => $meta,
        ]);

        return redirect()->route('dashboard')->with('success', '✅ Registro manual guardado correctamente.');
    }

    /**
     * Importar registros históricos desde un archivo Excel/CSV.
     */
    public function importExcel(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv',
        ]);

        $file = $request->file('file');
        $spreadsheet = IOFactory::load($file->getPathname());
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray(null, true, true, true);

        // Detectar si es formato antiguo o nuevo
        $header = $rows[1]; // primera fila
        $isOldFormat = false;

        if (isset($header['B']) && stripos($header['B'], 'Demanda') !== false) {
            $isOldFormat = true;
        }

        $imported = 0;

        foreach ($rows as $index => $row) {
            if ($index === 1) continue; // saltar cabecera

            if ($isOldFormat) {
                // === Formato antiguo: A=Fecha, B=Demanda, C=Meta ===
                $date    = $row['A'] ?? null;
                $demanda = $row['B'] ?? null;
                $meta    = $row['C'] ?? null;

                if ($date && $demanda !== null) {
                    HistoricalRecord::create([
                        'user_id'              => Auth::id(),
                        'date'                 => $date,
                        'afluencia_turistica'  => (int) $demanda,
                        'meta'                 => $meta ? ['meta' => $meta] : null,
                    ]);
                    $imported++;
                }
            } else {
                // === Formato nuevo: A=Fecha, B=Clima, C=Afluencia, D=Reservas, E=%Ocupación, F=DíaFestivo ===
                $date        = $row['A'] ?? null;
                $clima       = $row['B'] ?? null;
                $afluencia   = $row['C'] ?? null;
                $reservas    = $row['D'] ?? null;
                $ocupacion   = $row['E'] ?? null;
                $festivo     = $row['F'] ?? 0;

                if ($date && $afluencia !== null && $reservas !== null) {
                    HistoricalRecord::create([
                        'user_id'              => Auth::id(),
                        'date'                 => $date,
                        'clima'                => (int) $clima,
                        'afluencia_turistica'  => (int) $afluencia,
                        'num_reservas'         => (int) $reservas,
                        'porcentaje_ocupacion' => (float) $ocupacion,
                        'dia_festivo'          => (bool) $festivo,
                    ]);
                    $imported++;
                }
            }
        }

        return redirect()->route('dashboard')
            ->with('success', "✅ Se importaron {$imported} registros correctamente.");
    }
}
