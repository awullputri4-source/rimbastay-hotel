<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code', 30)->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('cabin_id')->constrained()->cascadeOnDelete();
            $table->foreignId('voucher_id')->nullable()->constrained()->nullOnDelete();
            $table->date('check_in');
            $table->date('check_out');
            $table->unsignedSmallInteger('total_nights');
            $table->unsignedTinyInteger('guests_count')->default(2);
            $table->unsignedBigInteger('cabin_subtotal');
            $table->unsignedBigInteger('addons_subtotal')->default(0);
            $table->unsignedBigInteger('discount_amount')->default(0);
            $table->unsignedBigInteger('total_price');
            $table->text('special_request')->nullable();
            $table->string('payment_proof')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->enum('status', [
                'pending_payment',
                'waiting_verification',
                'confirmed',
                'checked_in',
                'checked_out',
                'cancelled',
            ])->default('pending_payment');
            $table->text('admin_notes')->nullable();
            $table->timestamps();

            $table->index(['cabin_id', 'status', 'check_in', 'check_out'], 'bookings_availability_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
