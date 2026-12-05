
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('materials', function (Blueprint $table) {
            $table->id();

            $table->string('material_code')->unique();
            $table->string('name');
            $table->string('category');
            $table->string('unit_of_measurement');

            $table->decimal('quantity_in_stock', 12, 2)->default(0);
            $table->decimal('minimum_stock_level', 12, 2)->default(0);

            $table->decimal('unit_cost', 12, 2)->default(0);

            $table->text('description')->nullable();
            $table->string('supplier_name')->nullable();
            $table->string('supplier_contact')->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index('name');
            $table->index('category');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materials');
    }
};
