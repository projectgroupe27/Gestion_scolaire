<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('parametres', function (Blueprint $table) {
            $table->id();
            $table->string('cle')->unique();   // ex: 'annee_academique', 'nom_etablissement'
            $table->text('valeur')->nullable(); // valeur stockée
            $table->string('groupe')->default('general'); // pour regrouper : general, academic, contestation
            $table->string('label')->nullable(); // libellé lisible
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parametres');
    }
};