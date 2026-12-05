
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_material_allocations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('material_id')
                ->constrained()
                ->restrictOnDelete();

            $table->decimal('quantity_allocated', 12, 2);

            $table->decimal('quantity_consumed', 12, 2)
                ->default(0);

            $table->enum('status', [
                'reserved',
                'partially_consumed',
                'consumed',
                'released',
            ])->default('reserved');

            $table->foreignId('allocated_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamp('released_at')->nullable();

            $table->timestamps();

            $table->unique(
                ['order_id', 'material_id'],
                'order_material_unique'
            );

            $table->index(['material_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_material_allocations');
    }
};
