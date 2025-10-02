<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('historical_records', function (Blueprint $table) {
            $table->id();

            // Relación con el hotel (usuario)
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->onDelete('cascade');

            // Campos solicitados
            $table->date('date');                               // Fecha
            $table->tinyInteger('clima');                       // 1=soleado,2=nublado,3=lluvioso,4=caluroso
            $table->integer('afluencia_turistica');             // Número de visitantes
            $table->integer('num_reservas');                    // Número de reservas
            $table->decimal('porcentaje_ocupacion', 5, 2);      // %
            $table->boolean('dia_festivo')->default(0);         // 1=festivo,0=no festivo

            // Meta adicional opcional
            $table->json('meta')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('historical_records');
    }
};
