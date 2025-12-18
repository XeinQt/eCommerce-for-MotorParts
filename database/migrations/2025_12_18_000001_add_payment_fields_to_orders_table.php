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
        Schema::table('orders', function (Blueprint $table) {
            $table->string('payment_method')->nullable()->after('notes'); // cod | ewallet | card
            $table->string('payment_provider')->nullable()->after('payment_method'); // e.g. GCash, Maya
            $table->string('payment_reference')->nullable()->after('payment_provider'); // e.g. wallet number or reference (non-sensitive)
            $table->string('card_last4', 4)->nullable()->after('payment_reference');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['payment_method', 'payment_provider', 'payment_reference', 'card_last4']);
        });
    }
};


