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
        Schema::create('certificats', function (Blueprint $table) {
            $table->id();
            $table->string('numero_certificat')->unique();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // Type de certificat
            $table->enum('type_certificat', ['cours', 'formation', 'competence', 'participation']);
            $table->unsignedBigInteger('source_id')->nullable();
            $table->string('source_type')->nullable(); // 'cours' ou 'formation' ou autre
            
            // Détails
            $table->string('titre');
            $table->text('description')->nullable();
            $table->json('competences')->nullable();
            
            // Validation
            $table->boolean('est_valide')->default(true);
            $table->timestamp('date_obtention')->useCurrent();
            $table->timestamp('date_expiration')->nullable();
            
            // Fichier
            $table->string('fichier_url')->nullable();
            $table->string('qr_code_url')->nullable();
            
            $table->timestamps();
            
            // Index
            $table->index('user_id');
            $table->index('type_certificat');
            $table->index(['source_id', 'source_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('certificats');
    }
};