<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('service_requests', function (Blueprint $table) {
            $table->id();
            $table->string('service_type'); // application, formation, digitalisation, design
            $table->string('nom');
            $table->string('email');
            $table->string('telephone');
            $table->string('entreprise')->nullable();
            $table->json('details'); // Stocke tous les détails spécifiques au service
            $table->string('statut')->default('en_attente');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('service_requests');
    }
};