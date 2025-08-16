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
        Schema::create('cuve_pompe', function (Blueprint $table) {
            $table->id();
            $table->uuid('cuve_id');
            $table->uuid('pompe_id');
            $table->timestamps();

            $table->foreign('cuve_id')->references('id')->on('cuves')->onDelete('cascade');
            $table->foreign('pompe_id')->references('id')->on('pompes')->onDelete('cascade');
            
            $table->unique(['cuve_id', 'pompe_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cuve_pompe');
    }
};
