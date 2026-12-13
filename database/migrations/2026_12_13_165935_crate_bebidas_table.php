<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bebidas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('categoria');
            $table->decimal('precio', 6, 2);
            $table->integer('tamano_ml');
            $table->boolean('disponible')->default(true);
            $table->timestamps();
        });

        $ahora = now();
        DB::table('bebidas')->insert([
            ['nombre' => 'Café solo',        'categoria' => 'café',      'precio' => 1.30, 'tamano_ml' => 60,  'disponible' => true,  'created_at' => $ahora, 'updated_at' => $ahora],
            ['nombre' => 'Cortado',          'categoria' => 'café',      'precio' => 1.50, 'tamano_ml' => 100, 'disponible' => true,  'created_at' => $ahora, 'updated_at' => $ahora],
            ['nombre' => 'Café con leche',  'categoria' => 'café',      'precio' => 1.80, 'tamano_ml' => 200, 'disponible' => true,  'created_at' => $ahora, 'updated_at' => $ahora],
            ['nombre' => 'Té verde',        'categoria' => 'infusión',  'precio' => 2.00, 'tamano_ml' => 250, 'disponible' => true,  'created_at' => $ahora, 'updated_at' => $ahora],
            ['nombre' => 'Zumo de naranja',  'categoria' => 'zumo',      'precio' => 3.20, 'tamano_ml' => 300, 'disponible' => false, 'created_at' => $ahora, 'updated_at' => $ahora],
            ['nombre' => 'Batido de fresa',  'categoria' => 'batido',    'precio' => 3.80, 'tamano_ml' => 400, 'disponible' => true,  'created_at' => $ahora, 'updated_at' => $ahora],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('bebidas');
    }
};