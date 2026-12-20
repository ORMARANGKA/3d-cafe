<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('stock_logs')) {
            Schema::drop('stock_logs');
        }

        if (Schema::hasTable('ingredients')) {
            Schema::drop('ingredients');
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('ingredients')) {
            Schema::create('ingredients', function (Blueprint $table) {
                $table->id();
                $table->string('code')->unique();
                $table->string('name');
                $table->string('unit');
                $table->decimal('current_stock', 12, 2)->default(0);
                $table->decimal('min_stock', 12, 2)->default(0);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('stock_logs')) {
            Schema::create('stock_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('ingredient_id')->constrained('ingredients')->cascadeOnDelete();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->string('type');
                $table->decimal('quantity', 12, 2);
                $table->decimal('stock_before', 12, 2);
                $table->decimal('stock_after', 12, 2);
                $table->text('note')->nullable();
                $table->timestamp('created_at')->useCurrent();
            });
        }
    }
};
