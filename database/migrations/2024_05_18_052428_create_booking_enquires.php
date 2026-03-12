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
        Schema::create('booking_enquiries', function (Blueprint $table) {
            $table->id();
            $table->integer('location_id');
            $table->integer('property_id');
            $table->integer('no_of_guest');
            $table->integer('no_of_night');
            $table->string('name')->length('255')->nullable();
            $table->string('phone_no')->length('255')->nullable();
            $table->string('email')->length('255')->nullable();
            $table->string('enquiry_message')->length('500')->nullable();
            $table->double('total_amount', 10, 2)->nullable();
            $table->string('checkin_date')->length('255')->nullable();
            $table->string('checkout_date')->length('255')->nullable();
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
        Schema::dropIfExists('booking_enquiries');
    }
};
