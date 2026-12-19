<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Reviews now come from visitors (not logged-in users) and wait for an admin to approve them.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            $table->foreignId('package_id')->nullable()->change();
            $table->foreignId('user_id')->nullable()->change();
            $table->unsignedTinyInteger('rating')->change();
            $table->string('status')->default('PENDING')->change();
            $table->string('name')->nullable()->after('user_id');
            $table->string('email')->nullable()->after('name');
            $table->string('location')->nullable()->after('email');
            $table->boolean('verified')->default(false)->after('review');
            $table->index(['package_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            $table->dropIndex(['package_id', 'status']);
            $table->dropColumn(['name', 'email', 'location', 'verified']);
            $table->decimal('rating', 5, 2)->change();
            $table->string('status')->default('INACTIVE')->change();
        });
    }
};
