<?php

namespace App\Imports;

use App\Models\HistoricalRecord;
use PhpOffice\PhpSpreadsheet\IOFactory;

class HistoricalRecordsImport
{
    protected $userId;

    /**
     * Constructor: recibe el ID del usuario (hotel) que realiza la importación.
     */
    public function __construct($userId)
    {
        $this->userId = $userId;
    }

    /**
     * Importa los datos desde el archivo Excel a la tabla historical_records.
     *
     * @param string $filePath Ruta del archivo Excel
     */
    public function import($filePath)
    {
        // Cargar el archivo Excel
        $spreadsheet = IOFactory::load($filePath);
        $sheet = $spreadsheet->getActiveSheet();

        // Iterar sobre las filas (comenzamos desde la fila 2 para saltar la cabecera)
        foreach ($sheet->getRowIterator(2) as $row) {
            $cellIterator = $row->getCellIterator();
            $cellIterator->setIterateOnlyExistingCells(false);

            $rowData = [];
            foreach ($cellIterator as $cell) {
                $rowData[] = $cell->getValue();
            }

            /**
             * Estructura del Excel:
             * [0] => Fecha
             * [1] => Clima (1=soleado,2=nublado,3=lluvioso,4=caluroso)
             * [2] => Afluencia turística
             * [3] => N° Reservas
             * [4] => % Ocupación
             * [5] => Día festivo (1=festivo,0=no festivo)
             */

            // Crear registro en la base de datos
            HistoricalRecord::create([
                'user_id'              => $this->userId,
                'date'                 => $rowData[0],
                'clima'                => (int) $rowData[1],
                'afluencia_turistica'  => (int) $rowData[2],
                'num_reservas'         => (int) $rowData[3],
                'porcentaje_ocupacion' => (float) $rowData[4],
                'dia_festivo'          => (int) $rowData[5],
            ]);
        }
    }
}
