<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('deliveries', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('driver_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('delivery_status', ['assigned', 'picked_up', 'on_the_way', 'delivered'])
                ->default('assigned')
                ->index();
            $table->unsignedInteger('eta_minutes')->nullable();
            $table->decimal('driver_lat', 10, 7)->nullable();
            $table->decimal('driver_lng', 10, 7)->nullable();
            $table->timestamps();

            $table->index(['driver_id', 'delivery_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deliveries');
    }
};
