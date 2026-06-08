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
        Schema::create('matieres', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('code')->unique();
            $table->integer('credit');
            // Enseignant responsable
            $table->foreignId ('enseignant_id')
                ->nullable ()
                ->constrained ('enseignants')
                ->onDelete('set null');
            $table->foreignId ('filiere_id')
                ->nullable ()
                ->constrained ('filieres')
                ->onDelete('set null');
            $table->unsignedBigInteger('semestre_id')->nullable();
            $table->foreign('semestre_id')
                ->references('id')
                ->on('semestres')
                ->onDelete('restrict');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('matieres');
    }
};
