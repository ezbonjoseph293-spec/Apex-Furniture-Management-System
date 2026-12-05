
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('production_schedules', function (Blueprint $table) {
            $table->foreignId('craftsman_id')
                ->nullable()
                ->after('scheduled_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->index(['craftsman_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::table('production_schedules', function (Blueprint $table) {
            $table->dropIndex(['craftsman_id', 'status']);
            $table->dropConstrainedForeignId('craftsman_id');
        });
    }
};
