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
        Schema::table('property_bookings', function (Blueprint $table) {
            $table->integer("no_of_adult")->nullable()->after('customer_detail');
            $table->integer("no_of_children")->nullable()->after('no_of_adult');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('property_bookings', function (Blueprint $table) {
            $table->dropColumn('no_of_adult');
            $table->dropColumn('no_of_children');
        });
    }
};
