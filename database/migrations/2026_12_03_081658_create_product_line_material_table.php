
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_line_material', function (Blueprint $table) {
            $table->id();

            $table->foreignId('product_line_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('material_id')
                ->constrained()
                ->restrictOnDelete();

            // Quantity of this material required for one product unit.
            $table->decimal('quantity_required', 12, 2);

            $table->timestamps();

            $table->unique(
                ['product_line_id', 'material_id'],
                'product_line_material_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_line_material');
    }
};
