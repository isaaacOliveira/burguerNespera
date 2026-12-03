<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('payment_method')->nullable()->after('status');
            $table->string('proof_image')->nullable()->after('payment_method');
            $table->string('delivery_address')->nullable()->after('proof_image');
            $table->decimal('delivery_fee', 10, 2)->default(0)->after('delivery_address');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['payment_method', 'proof_image', 'delivery_address', 'delivery_fee']);
        });
    }
};
