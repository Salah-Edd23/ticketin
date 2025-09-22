<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('billets', function (Blueprint $table) {
            $table->id();
             $table->foreignId('event_id')->constrained()->onDelete('cascade');
        $table->string('type_billet'); // Ex: standard, vip, premium
        $table->decimal('prix', 8, 2);
        $table->integer('places_disponibles');
        $table->string('statut')->default('disponible'); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('billets');
    }
};
