
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            $table->string('payment_reference')->unique();

            $table->foreignId('invoice_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('received_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->decimal('amount', 14, 2);

            $table->enum('payment_method', [
                'cash',
                'bank_transfer',
                'mobile_money',
                'card',
                'other',
            ]);

            $table->string('transaction_reference')->nullable();

            $table->dateTime('payment_date');

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['invoice_id', 'payment_date']);
            $table->index('payment_method');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
