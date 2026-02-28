<?php
// Migration for creating materials table
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('materials', function (Blueprint $table) {
            $table->id(); // Internal material id (auto-incrementing)
            $table->foreignId('category_id')->constrained()->onDelete('cascade'); // Foreign key to categories
            $table->string('name'); // Material name (alphanumeric)
            $table->decimal('opening_balance', 10, 2); // Opening balance with 2 decimal places
            $table->decimal('current_balance', 10, 2)->default(0); // Current balance calculated field
            $table->timestamps(); // Created at and updated at timestamps
            $table->softDeletes(); // For soft delete functionality
        });
    }

    public function down()
    {
        Schema::dropIfExists('materials');
    }
};