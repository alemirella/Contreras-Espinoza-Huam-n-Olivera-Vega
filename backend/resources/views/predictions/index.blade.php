@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-12">
    <div class="bg-white shadow-2xl rounded-2xl overflow-hidden border border-[#c9c5c4]">
        
        {{-- Header --}}
        <div class="bg-gradient-to-r from-[#7a86a1] to-[#5c677f] text-white text-center py-6">
            <h2 class="text-3xl font-bold flex items-center justify-center gap-2">
                📊 Predicciones / Datos Históricos
            </h2>
        </div>

        <div class="p-8">
            {{-- Botón Volver --}}
            <div class="mb-4">
                <button onclick="history.back()" class="bg-[#7a86a1] hover:bg-[#5c677f] text-white px-4 py-2 rounded-lg font-medium transition">
                    ← Volver
                </button>
            </div>

            {{-- Mensajes --}}
            @if(session('success'))
                <div class="mb-6 flex items-center justify-between bg-[#e8f7ec] border border-[#b2dfdb] text-[#2e7d32] px-6 py-4 rounded-lg text-base">
                    <span>✅ {{ session('success') }}</span>
                    <button type="button" class="text-[#2e7d32] hover:text-[#1b5e20] text-lg font-bold" onclick="this.parentElement.remove()">✖</button>
                </div>
            @endif

            @if(isset($start) && isset($end))
                <div class="mb-6 bg-[#f5f2f1] text-[#5c677f] px-6 py-4 rounded-lg shadow-sm">
                    📅 <strong>Rango de fechas:</strong> {{ $start }} - {{ $end }}
                </div>
            @endif

            {{-- Tabla --}}
            <div class="overflow-x-auto">
                <table class="min-w-full border border-[#c9c5c4] divide-y divide-[#c9c5c4] text-lg">
                    <thead class="bg-[#7a86a1] text-white">
                        <tr>
                            <th class="px-6 py-4 text-left font-semibold">Fecha</th>
                            <th class="px-6 py-4 text-left font-semibold">Clima</th>
                            <th class="px-6 py-4 text-left font-semibold">Afluencia Turística</th>
                            <th class="px-6 py-4 text-left font-semibold">N° Reservas</th>
                            <th class="px-6 py-4 text-left font-semibold">% Ocupación</th>
                            <th class="px-6 py-4 text-left font-semibold">Día Festivo</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#c9c5c4]">
                        @php
                            // Datos de prueba si no hay registros
                            $data = !empty($monthly) ? $monthly : [];
                            if(empty($data)) {
                                $data = [];
                                for($i=1; $i<=7; $i++){
                                    $data[] = (object)[
                                        'date' => now()->subDays(7-$i),
                                        'clima' => rand(1,4),
                                        'afluencia_turistica' => rand(50,200),
                                        'num_reservas' => rand(10,50),
                                        'porcentaje_ocupacion' => rand(20,100),
                                        'dia_festivo' => rand(0,1)
                                    ];
                                }
                            }
                        @endphp

                        @foreach($data as $record)
                            <tr class="hover:bg-[#f5f2f1] transition">
                                <td class="px-6 py-4 text-gray-700 font-medium">{{ \Carbon\Carbon::parse($record->date)->format('d/m/Y') }}</td>
                                <td class="px-6 py-4 text-gray-700 font-medium">
                                    @switch($record->clima)
                                        @case(1) Soleado @break
                                        @case(2) Nublado @break
                                        @case(3) Lluvioso @break
                                        @case(4) Caluroso @break
                                        @default Desconocido
                                    @endswitch
                                </td>
                                <td class="px-6 py-4 text-gray-700 font-medium">{{ $record->afluencia_turistica }}</td>
                                <td class="px-6 py-4 text-gray-700 font-medium">{{ $record->num_reservas }}</td>
                                <td class="px-6 py-4 text-gray-700 font-medium">{{ $record->porcentaje_ocupacion }}%</td>
                                <td class="px-6 py-4 text-gray-700 font-medium">{{ $record->dia_festivo ? 'Sí' : 'No' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
