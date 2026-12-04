<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('risk_weights', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('model', 50);
            $table->string('category', 100);
            $table->decimal('category_weight', 5, 4);
            $table->string('indicator', 100);
            $table->decimal('indicator_weight', 5, 4);
            $table->unsignedBigInteger('version')->default(1);
            $table->string('remarks')->nullable();
            $table->timestamps();
            $table->unique(['model', 'category', 'indicator', 'version'], 'risk_weights_unique');
            $table->index(['version', 'model', 'category']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('risk_weights');
    }
};
