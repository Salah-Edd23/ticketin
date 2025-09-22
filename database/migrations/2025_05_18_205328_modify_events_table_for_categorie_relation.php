<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            // Supprime l'ancien champ texte "categorie" s'il existe
            if (Schema::hasColumn('events', 'categorie')) {
                $table->dropColumn('categorie');
            }

            // Ajoute la colonne "categorie_id" liée à la table "categories"
            $table->foreignId('categorie_id')
                  ->nullable()
                  ->constrained('categories')
                  ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            // Supprime la relation
            $table->dropForeign(['categorie_id']);
            $table->dropColumn('categorie_id');

            // Remet la colonne texte "categorie"
            $table->string('categorie')->nullable();
        });
    }
};
