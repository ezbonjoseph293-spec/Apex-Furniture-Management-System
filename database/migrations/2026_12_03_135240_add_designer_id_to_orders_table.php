
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('designer_id')
                ->nullable()
                ->after('sales_manager_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->index('designer_id');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex(['designer_id']);
            $table->dropConstrainedForeignId('designer_id');
        });
    }
};
