
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('material_transactions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('material_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('user_id')
                ->constrained()
                ->restrictOnDelete();

            $table->string('transaction_number')->unique();

            $table->enum('transaction_type', [
                'stock_in',
                'stock_out',
            ]);

            $table->decimal('quantity', 12, 2);

            $table->decimal('previous_quantity', 12, 2);
            $table->decimal('new_quantity', 12, 2);

            $table->string('reason');

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['material_id', 'transaction_type']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('material_transactions');
    }
};
