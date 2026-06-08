<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contestations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('note_id')
                ->constrained('notes')
                ->onDelete('cascade');
            $table->unsignedBigInteger('etudiant_id');
            
            $table->text('motif');

            $table->enum('statut', [
                'en_attente',  // soumise par l'étudiant, pas encore traitée
                'transmise',   // transmise à l'enseignant par l'admin
                'acceptee',    // note révisée et acceptée
                'rejetee',     // rejetée par l'admin
            ])->default('en_attente');

            // Côté admin
            $table->text('commentaire_admin')->nullable();
            $table->foreignId('traite_par')
                ->nullable()
                ->constrained('users')
                ->onDelete('set null');
            $table->timestamp('traite_le')->nullable();
            $table->timestamp('transmis_le')->nullable();

            // Côté enseignant
            $table->text('commentaire_enseignant')->nullable();
            $table->decimal('nouvelle_note', 5, 2)->nullable();
            $table->timestamp('revise_le')->nullable();

            // Un étudiant ne peut contester qu'une seule fois par note
            $table->unique(['note_id', 'etudiant_id'], 'unique_contestation');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contestations');
    }
};