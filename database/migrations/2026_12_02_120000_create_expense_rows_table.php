<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expense_rows', function (Blueprint $table) {
            $table->id();
            $table->string('payee');
            $table->decimal('amount', 12, 2)->default(0);
            $table->string('category');
            $table->boolean('cash')->default(false);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expense_rows');
    }
};
