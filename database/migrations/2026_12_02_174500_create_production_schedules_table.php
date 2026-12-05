
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('production_schedules', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('scheduled_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->dateTime('scheduled_start');
            $table->dateTime('scheduled_end');

            $table->string('status')->default('scheduled')->index();

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['scheduled_start', 'scheduled_end']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('production_schedules');
    }
};
