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
        Schema::create('personnages', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('dates')->nullable();
            $table->string('role')->nullable();
            $table->text('biographie')->nullable();
            $table->string('image_path')->nullable();
            $table->foreignId('pere_id')->nullable()->constrained('personnages')->nullOnDelete();
            $table->foreignId('mere_id')->nullable()->constrained('personnages')->nullOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personnages');
    }
};
