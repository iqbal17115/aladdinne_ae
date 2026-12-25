<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->unsignedBigInteger('order_country_id')->nullable()->after('order_address_line');
            $table->string('order_phone_country_code', 10)->nullable()->after('order_country_id');
            $table->text('order_street_name')->nullable()->after('order_phone_country_code');
            $table->string('order_building_name')->nullable()->after('order_street_name');
            $table->string('order_city')->nullable()->after('order_building_name');
            $table->string('order_district')->nullable()->after('order_city');
            $table->string('order_landmark')->nullable()->after('order_district');
            $table->text('order_delivery_instructions')->nullable()->after('order_landmark');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'order_country_id',
                'order_phone_country_code',
                'order_street_name',
                'order_building_name',
                'order_city',
                'order_district',
                'order_landmark',
                'order_delivery_instructions',
            ]);
        });
    }
};
