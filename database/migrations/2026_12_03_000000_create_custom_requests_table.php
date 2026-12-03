<?php

use App\Enums\CustomRequestStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('custom_requests', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('nationality');
            $table->string('whatsapp', 30);
            $table->string('travel_date');
            $table->unsignedInteger('travelers');
            $table->string('budget');
            $table->text('comments')->nullable();
            $table->string('status')->default(CustomRequestStatus::NEW)->index();
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('custom_requests');
    }
};
