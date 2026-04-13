<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('company_registration_number')->nullable()->after('trading_name');
            $table->string('vat_number')->nullable()->after('company_registration_number');
            $table->string('company_type')->nullable()->after('vat_number');
            $table->string('industry_type')->nullable()->after('company_type');
            $table->text('registered_office_address')->nullable()->after('industry_type');
            $table->text('trading_address')->nullable()->after('registered_office_address');
            $table->text('delivery_address')->nullable()->after('trading_address');
            $table->string('postcode', 30)->nullable()->after('delivery_address');
            $table->string('country')->nullable()->after('postcode');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'company_registration_number',
                'vat_number',
                'company_type',
                'industry_type',
                'registered_office_address',
                'trading_address',
                'delivery_address',
                'postcode',
                'country',
            ]);
        });
    }
};
