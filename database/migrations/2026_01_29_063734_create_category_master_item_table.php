<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('category_master_item', function (Blueprint $table) {
            $table->id();

            $table->foreignId('category_id')
                  ->constrained('categories')
                  ->cascadeOnDelete();

            $table->foreignId('master_item_id')
                  ->constrained('master_items')
                  ->cascadeOnDelete();

            $table->timestamps();

            $table->unique(['category_id', 'master_item_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('category_master_item');
    }
};
