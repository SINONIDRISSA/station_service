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
        Schema::create('reglements', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->foreignUuid('user_id')->constrained('users')->cascadeOnDelete();

            $table->decimal('montantTotal', 12, 5);
            $table->decimal('montantDefinitif', 12, 5);
            $table->decimal('montantLivraison', 12, 5);

            $table->string('preuve')->nullable(); // justificatif, reçu, etc.
            $table->string('nature');             // ex : espèce, virement, etc.
            $table->string('remise')->nullable(); // % ou montant remis
            $table->string('actif')->default('oui');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reglements');
    }
};
