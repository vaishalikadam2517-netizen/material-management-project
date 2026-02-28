<?php
// Migration for creating inward-outward transactions table
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('inward_outwards', function (Blueprint $table) {
            $table->id(); // Internal inward id (auto-incrementing)
            $table->foreignId('material_id')->constrained()->onDelete('cascade'); // Foreign key to materials
            $table->date('transaction_date'); // Date of transaction
            $table->decimal('quantity', 10, 2); // Quantity (can be negative for outward)
            $table->timestamps(); // Created at and updated at timestamps
        });
    }

    public function down()
    {
        Schema::dropIfExists('inward_outwards');
    }
};