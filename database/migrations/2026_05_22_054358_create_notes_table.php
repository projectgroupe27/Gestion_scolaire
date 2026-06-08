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
        Schema::create('notes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('etudiant_id');
            
            $table->decimal('note', 5,2)->nullable();

            $table->foreignId('matiere_id')
                ->constrained('matieres')
                ->onDelete('cascade') ;

            $table->foreignId('semestre_id')
                ->nullable()
                ->constrained('semestres')
                ->onDelete('cascade');

            $table->string ('annee_academique') ;
            $table->enum('session', ['normale','rattrapage'])->default ('normale') ;

            $table->foreignId('saisi_par')
                ->nullable()
                ->constrained('users')
                ->onDelete('set null');
            $table->unsignedBigInteger('personnel_id')->nullable();
            $table->foreign('personnel_id')
                ->references('id')
                ->on('personnels')
                ->onDelete('set null'); // Si le personnel part, la note reste

            $table->string('appreciation')->nullable();
            $table->boolean('contestee')->default(false);
            $table->string( 'motif_contest')->nullable();
            $table->string('contestee_le')->nullable();
            $table->unique(['etudiant_id', 'matiere_id','semestre_id','annee_academique','session'] ,'unique_note');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notes');
    }
};
