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
        Schema::create('inscriptions', function (Blueprint $table) {
            $table->id();
            $table->string('annee_academique');
            $table->enum('statut', ['en_attente','valide', 'rejete'])->default('en_attente');
            $table->date('date_inscription');
            // Niveau dans la filiere ( L1 , L2 , L3 , M1 , M2 ...)
            $table->string('niveau')->nullable();
            $table->string('entite')->nullable();
            $table->unsignedBigInteger('etudiant_id');
            //$table->foreign('etudiant_id')
                //->references('id')
                //->on('etudiants')
                //->onDelete('cascade');
            $table->unsignedBigInteger('filiere_id');
            $table->foreign('filiere_id')
                ->references('id')
                ->on('filieres')
                ->onDelete('cascade');
            $table->unsignedBigInteger('personnel_id')->nullable();
            $table->foreign('personnel_id')
                ->references('id')
                ->on('personnels')
                ->onDelete('set null'); 
            $table->unique (['etudiant_id','filiere_id','annee_academique'] , 'uniqueinscription');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inscriptions');
    }
};
