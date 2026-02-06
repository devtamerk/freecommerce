<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('district')->nullable()->after('city');
            $table->string('billing_type')->nullable()->after('district');
            $table->string('billing_name')->nullable()->after('billing_type');
            $table->string('billing_tax_id')->nullable()->after('billing_name');
            $table->string('billing_tax_office')->nullable()->after('billing_tax_id');
            $table->text('billing_address')->nullable()->after('billing_tax_office');
            $table->string('billing_city')->nullable()->after('billing_address');
            $table->string('billing_district')->nullable()->after('billing_city');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'district',
                'billing_type',
                'billing_name',
                'billing_tax_id',
                'billing_tax_office',
                'billing_address',
                'billing_city',
                'billing_district',
            ]);
        });
    }
};
