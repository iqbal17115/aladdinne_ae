<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('addresses', function (Blueprint $table) {
            $table->foreignId('country_id')->nullable()->constrained('countries')->nullOnDelete();
            $table->string('phone_country_code', 10)->nullable();
            $table->string('street_name')->nullable();
            $table->string('building_name')->nullable();
            $table->string('city')->nullable();
            $table->string('district')->nullable();
            $table->string('landmark')->nullable();
            $table->text('delivery_instructions')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('addresses', function (Blueprint $table) {
            $table->dropConstrainedForeignId('country_id');
            $table->dropColumn([
                'phone_country_code',
                'street_name',
                'building_name',
                'city',
                'district',
                'landmark',
                'delivery_instructions',
            ]);
        });
    }
};
