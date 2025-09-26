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
        //
        Schema::create('galleryimage',function (Blueprint $table){
            $table->integer('id')->autoIncrement();
            $table->string('title');
            $table->text('image');
            $table->enum('status',['active','inactive'])->default('active');
            $table->timestamps(); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
        Schema::dropIfExists('galleryimage');

    }
};
