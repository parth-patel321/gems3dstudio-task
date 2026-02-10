<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('listings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->foreignId('city_id')->constrained()->cascadeOnDelete();
            $table->foreignId('suburb_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->string('pricing_model'); // hourly | fixed
            $table->decimal('price', 12, 2);
            $table->string('status')->default('draft');
            $table->text('rejection_reason')->nullable();
            $table->timestamps();

            // Search & filter indexes
            $table->index('status');
            $table->index(['status', 'created_at']);
            $table->index(['category_id', 'status']);
            $table->index(['city_id', 'status']);
            $table->index(['suburb_id', 'status']);
            $table->index('price');
            // Note: Add fulltext index on title/description for MySQL at scale (see README)
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('listings');
    }
};
