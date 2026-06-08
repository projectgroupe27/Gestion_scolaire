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
        Schema::table('inscriptions', function (Blueprint $table) {
            // Supprimer l'ancienne colonne texte
            $table->dropColumn('entite');

            // Ajouter la clé étrangère
            $table->foreignId('entite_id')
                ->nullable()
                ->after('filiere_id')
                ->constrained('entites')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('inscriptions', function (Blueprint $table) {
            $table->dropForeign(['entite_id']);
            $table->dropColumn('entite_id');
            $table->string('entite')->nullable();
        });
    }
};
