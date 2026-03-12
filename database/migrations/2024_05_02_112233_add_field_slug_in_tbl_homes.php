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
        Schema::table('tbl_homes', function (Blueprint $table) {
            $table->string("slug")->length('255')->nullable()->after('home_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tbl_homes', function (Blueprint $table) {
            $table->dropColumn('slug');
        });
    }
};
