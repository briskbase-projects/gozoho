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
        Schema::table('subaccounts', function (Blueprint $table) {
            $table->string('companyId')->nullable()->after('name');
            $table->string('address')->nullable()->after('companyId');
            $table->string('city')->nullable()->after('address');
            $table->string('state')->nullable()->after('city');
            $table->string('country')->nullable()->after('state');
            $table->string('postalCode')->nullable()->after('country');
            $table->string('firstName')->nullable()->after('postalCode');
            $table->string('lastName')->nullable()->after('firstName');
            $table->string('email')->nullable()->after('lastName');
            $table->string('phone')->nullable()->after('email');
            $table->string('domain')->nullable()->after('phone');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('subaccounts', function (Blueprint $table) {
            $table->dropColumn([
                'companyId',
                'address',
                'city',
                'state',
                'country',
                'postalCode',
                'firstName',
                'lastName',
                'email',
                'phone',
                'domain',
            ]);
        });
    }
};
