<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration{
    /**
     * Run the migrations.
     */
    public function up(): void{
        Schema::create('discount_coupons', function (Blueprint $table) {
            $table->id();
            $table->string('title')->length('255')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->tinyinteger('is_offer_valid_only_for_first_time')->default(0);
            $table->enum('user_type', ['single', 'multiple'])->default('multiple');
            $table->integer('use_limit')->nullable();
            $table->enum('discount_type', ['percentage', 'flat'])->nullable();
            $table->integer('discount')->nullable();
            $table->enum('generated_coupon_code_by', ['self', 'auto'])->default('auto');
            $table->integer('coupon_valid_on_min_no_of_nights')->nullable();
            $table->float('coupon_valid_on_min_total_booking_amount')->nullable();
            $table->date('stay_date_from')->nullable();
            $table->date('stay_date_to')->nullable();
            $table->integer('property_type_id')->nullable();
            $table->integer('property_id')->nullable();
            $table->text('term_and_conditions')->nullable();
            $table->tinyinteger('status')->default(1);
            $table->softDeletes();
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'));
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void{
        Schema::dropIfExists('discount_coupons');
    }
};
