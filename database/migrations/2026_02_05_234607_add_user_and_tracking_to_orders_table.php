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
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('id')->constrained()->nullOnDelete();
            $table->string('shipping_carrier')->nullable()->after('payment_status');
            $table->string('tracking_code')->nullable()->after('shipping_carrier');
            $table->string('tracking_url')->nullable()->after('tracking_code');
            $table->timestamp('shipped_at')->nullable()->after('tracking_url');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
            $table->dropColumn(['shipping_carrier', 'tracking_code', 'tracking_url', 'shipped_at']);
        });
    }
};
