<?php
// database/migrations/xxxx_add_user_id_to_inscriptions_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('inscriptions', function (Blueprint $table) {
            // Ajouter la colonne user_id si elle n'existe pas
            if (!Schema::hasColumn('inscriptions', 'user_id')) {
                $table->foreignId('user_id')
                    ->nullable()
                    ->constrained('users')
                    ->onDelete('cascade');
            }
            
            // Ajouter la colonne date_inscription si elle n'existe pas
            if (!Schema::hasColumn('inscriptions', 'date_inscription')) {
                $table->timestamp('date_inscription')->nullable();
            }
        });
    }

    public function down()
    {
        Schema::table('inscriptions', function (Blueprint $table) {
            // Supprimer la colonne user_id
            if (Schema::hasColumn('inscriptions', 'user_id')) {
                $table->dropForeign(['user_id']);
                $table->dropColumn('user_id');
            }
            
            // Supprimer la colonne date_inscription
            if (Schema::hasColumn('inscriptions', 'date_inscription')) {
                $table->dropColumn('date_inscription');
            }
        });
    }
};