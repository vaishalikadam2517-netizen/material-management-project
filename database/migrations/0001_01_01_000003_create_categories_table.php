<?php
// Migration for creating categories table
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id(); // Auto-incrementing primary key
            $table->string('name')->unique(); // Category name (Raw material, Finish goods, etc.)
            $table->timestamps(); // Created at and updated at timestamps
            $table->softDeletes(); // For soft delete functionality
        });
    }

    public function down()
    {
        Schema::dropIfExists('categories');
    }
};