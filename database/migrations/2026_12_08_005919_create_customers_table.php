<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id(); // bigint, PK, Auto increment
            $table->string('name', 255); // varchar(255)
            $table->string('email', 255)->unique(); // varchar(255), Unique
            $table->string('phone_number', 20); // varchar(20)
            $table->text('address')->nullable(); // text, Nullable
            $table->timestamps(); // created_at & updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};