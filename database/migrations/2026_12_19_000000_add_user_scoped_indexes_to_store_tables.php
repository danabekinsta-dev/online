<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('carts', function (Blueprint $table): void {
            $table->index(['user_id', 'product_id'], 'carts_user_product_idx');
        });

        Schema::table('saves', function (Blueprint $table): void {
            $table->unsignedBigInteger('user_id')->nullable()->after('id');
            $table->unique(['user_id', 'product_id'], 'saves_user_product_unique');
        });

        Schema::table('orders', function (Blueprint $table): void {
            $table->unsignedBigInteger('user_id')->nullable()->after('id');
            $table->index('user_id', 'orders_user_id_idx');
        });
    }

    public function down(): void
    {
        Schema::table('carts', function (Blueprint $table): void {
            $table->dropIndex('carts_user_product_idx');
        });

        Schema::table('saves', function (Blueprint $table): void {
            $table->dropUnique('saves_user_product_unique');
            $table->dropColumn('user_id');
        });

        Schema::table('orders', function (Blueprint $table): void {
            $table->dropIndex('orders_user_id_idx');
            $table->dropColumn('user_id');
        });
    }
};
