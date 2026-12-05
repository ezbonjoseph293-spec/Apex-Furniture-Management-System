
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            $table->string('order_number')->unique();

            $table->foreignId('client_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('sales_manager_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->date('order_date');
            $table->date('required_delivery_date');

            $table->string('status')->default('pending')->index();

            $table->decimal('total_amount', 14, 2)->default(0);

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index('order_date');
            $table->index('required_delivery_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
