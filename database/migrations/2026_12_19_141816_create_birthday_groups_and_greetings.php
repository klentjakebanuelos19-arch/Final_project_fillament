<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('birthday_groups', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::table('birthdays', function (Blueprint $table) {
            $table->foreignId('birthday_group_id')->nullable()->constrained()->nullOnDelete();
        });

        Schema::create('greetings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('birthday_id')->constrained()->cascadeOnDelete();
            $table->text('message');
            $table->boolean('sent')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('greetings');
        Schema::table('birthdays', function (Blueprint $table) {
            $table->dropConstrainedForeignId('birthday_group_id');
        });
        Schema::dropIfExists('birthday_groups');
    }
};
