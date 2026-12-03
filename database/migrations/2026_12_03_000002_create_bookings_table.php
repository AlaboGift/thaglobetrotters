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
            $table->string('reference')->unique();
            $table->foreignId('package_id')->index();
            // Copied from the package, so later edits do not change past bookings.
            $table->string('package_name');
            $table->date('start_date');
            $table->date('end_date');
            $table->string('name');
            $table->string('email');
            $table->string('phone', 30);
            $table->unsignedInteger('travelers');
            $table->decimal('unit_price', 20, 2);
            $table->decimal('amount', 20, 2);
            $table->string('currency', 3);
            $table->string('status')->default('PENDING')->index();
            $table->timestamp('paid_at')->nullable();
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
