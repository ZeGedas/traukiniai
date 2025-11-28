<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
    Schema::create('routes', function (Blueprint $table) {
        $table->id();
        $table->foreignId('train_id')->constrained('trains')->onDelete('cascade');
        $table->foreignId('departure_station_id')->constrained('stations')->onDelete('cascade');
        $table->foreignId('arrival_station_id')->constrained('stations')->onDelete('cascade');
        $table->datetime('departure_time');
        $table->datetime('arrival_time');
        $table->decimal('price', 8, 2);
        $table->enum('recurrence', ['none', 'daily', 'weekly'])->default('none');
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('routes');
    }
};
