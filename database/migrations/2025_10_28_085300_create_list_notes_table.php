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
        Schema::create('list_notes', function (Blueprint $table) {
            $table->increments('list_id'); // Primary key
            $table->string('title');
            $table->unsignedInteger('user_id');      // Foreign key to users
            $table->unsignedInteger('category_id');  // Foreign key to categories
            $table->boolean('is_deleted')->default(false);
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('user_id')
                ->references('user_id')
                ->on('users')
                ->onDelete('cascade');

            $table->foreign('category_id')
                ->references('category_id')
                ->on('categories')
                ->onDelete('cascade');
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('list_notes');
    }
};
