<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nom')->unique(); // Station A, Station B, etc.
            $table->string('code')->unique(); // STA, STB, STC
            $table->text('adresse');
            $table->string('telephone')->nullable();
            $table->string('email')->nullable();
            $table->string('responsable_nom');
            $table->string('responsable_telephone');

            // Configuration
            $table->json('configuration')->nullable(); // Paramètres spécifiques
            $table->boolean('active')->default(true);
            $table->timestamp('date_ouverture')->nullable();

            // Géolocalisation
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stations');
    }
};
