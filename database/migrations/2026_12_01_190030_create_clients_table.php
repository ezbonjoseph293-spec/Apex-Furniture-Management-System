<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clients', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->unique()
                ->constrained()
                ->cascadeOnDelete();

            $table->string('client_number')->unique();

            $table->string('company_name')->nullable();

            $table->string('contact_person');

            $table->string('phone')->nullable();

            $table->string('alternative_phone')->nullable();

            $table->string('address')->nullable();

            $table->string('city')->nullable();

            $table->string('country')->default('Uganda');

            $table->string('client_type')->default('individual');

            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};