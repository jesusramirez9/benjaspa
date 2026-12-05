<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('receipts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('series', 10);
            $table->unsignedInteger('sequence');
            $table->string('number', 20)->unique();
            $table->string('concept');
            $table->decimal('amount', 8, 2);
            $table->enum('payment_method', ['yape', 'plin', 'cash', 'card', 'club']);
            $table->date('issued_at');
            $table->timestamps();

            $table->unique(['series', 'sequence']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('receipts');
    }
};
