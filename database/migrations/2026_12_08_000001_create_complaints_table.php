<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Libro de Reclamaciones virtual (Código de Protección y Defensa del Consumidor, Ley 29571).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('complaints', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->nullable()->unique();

            // 1. Identificación del consumidor.
            $table->string('name');
            $table->string('document_type', 10);
            $table->string('document_number', 15);
            $table->string('address');
            $table->string('phone', 20)->nullable();
            $table->string('email');
            $table->boolean('is_minor')->default(false);
            $table->string('guardian_name')->nullable();

            // 2. Identificación del bien contratado.
            $table->enum('item_type', ['service', 'product']);
            $table->decimal('amount', 10, 2)->nullable();
            $table->string('item_description');

            // 3. Detalle de la reclamación y pedido del consumidor.
            $table->enum('type', ['claim', 'complaint']);
            $table->text('detail');
            $table->text('request');

            // 4. Observaciones y acciones adoptadas por el proveedor.
            $table->enum('status', ['pending', 'answered'])->default('pending')->index();
            $table->text('response')->nullable();
            $table->timestamp('responded_at')->nullable();
            $table->foreignId('responded_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('complaints');
    }
};
