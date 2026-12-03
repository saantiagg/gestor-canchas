<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::create('reservas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cancha_id')
            
                ->constrained('canchas')
                ->restrictOnDelete();
                
        $table->string('cliente', 150);
            $table->string('telefono', 20);
            $table->date('fecha');
            $table->time('hora');
            $table->decimal('valor', 12, 2);
            $table->enum('estado', ['pendiente', 'confirmada', 'cancelada'])->default('pendiente');
            $table->timestamps();        
            
        });
    }

    
    public function down(): void
    {
        Schema::dropIfExists('reservas');
    }
};
