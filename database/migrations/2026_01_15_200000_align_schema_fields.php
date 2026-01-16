<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('username')->nullable()->unique()->after('name');
            $table->string('phone')->nullable()->after('email');
            $table->string('address')->nullable()->after('phone');
        });

        Schema::table('restaurants', function (Blueprint $table): void {
            $table->string('address')->nullable()->after('name');
            $table->string('phone')->nullable()->after('address');
            $table->string('cuisine_type')->nullable()->after('phone');
        });

        Schema::table('menus', function (Blueprint $table): void {
            $table->string('availability_status')->default('available')->after('is_available');
        });

        Schema::table('payments', function (Blueprint $table): void {
            $table->string('transaction_id')->nullable()->after('payment_status');
        });

        Schema::table('deliveries', function (Blueprint $table): void {
            $table->dateTime('estimated_time')->nullable()->after('eta_minutes');
            $table->dateTime('actual_time')->nullable()->after('estimated_time');
        });

        Schema::table('drivers', function (Blueprint $table): void {
            $table->string('vehicle_type')->nullable()->after('phone');
            $table->string('availability_status')->default('available')->after('vehicle_type');
        });

        $driverName = Schema::getConnection()->getDriverName();

        if ($driverName === 'mysql') {
            DB::statement("ALTER TABLE orders MODIFY status ENUM('pending','confirmed','delivered','canceled') NOT NULL DEFAULT 'pending'");
            DB::statement("ALTER TABLE deliveries MODIFY delivery_status ENUM('assigned','on_the_way','delivered') NOT NULL DEFAULT 'assigned'");
        }

        DB::table('menus')->update([
            'availability_status' => DB::raw("CASE WHEN is_available = 1 THEN 'available' ELSE 'unavailable' END"),
        ]);

        DB::table('drivers')->update([
            'availability_status' => DB::raw("CASE WHEN is_available = 1 THEN 'available' ELSE 'unavailable' END"),
        ]);
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn(['username', 'phone', 'address']);
        });

        Schema::table('restaurants', function (Blueprint $table): void {
            $table->dropColumn(['address', 'phone', 'cuisine_type']);
        });

        Schema::table('menus', function (Blueprint $table): void {
            $table->dropColumn(['availability_status']);
        });

        Schema::table('payments', function (Blueprint $table): void {
            $table->dropColumn(['transaction_id']);
        });

        Schema::table('deliveries', function (Blueprint $table): void {
            $table->dropColumn(['estimated_time', 'actual_time']);
        });

        Schema::table('drivers', function (Blueprint $table): void {
            $table->dropColumn(['vehicle_type', 'availability_status']);
        });

        $driverName = Schema::getConnection()->getDriverName();

        if ($driverName === 'mysql') {
            DB::statement("ALTER TABLE orders MODIFY status ENUM('pending','confirmed','on_the_way','delivered','cancelled') NOT NULL DEFAULT 'pending'");
            DB::statement("ALTER TABLE deliveries MODIFY delivery_status ENUM('assigned','picked_up','on_the_way','delivered') NOT NULL DEFAULT 'assigned'");
        }
    }
};
