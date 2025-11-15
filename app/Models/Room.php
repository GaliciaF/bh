<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('room_number')->unique();
            $table->enum('type', ['Bedspacer', 'Private']); // Only these two choices
            $table->integer('capacity')->default(8); // Default capacity 8
            $table->decimal('rate', 8, 2);
            $table->string('status')->default('Available'); // Available or Occupied
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
