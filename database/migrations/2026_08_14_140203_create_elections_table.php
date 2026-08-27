<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
{
    Schema::create('elections', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->text('description');
        $table->dateTime('start_time');
        $table->dateTime('end_time');

        
        $table->string('status')->default('upcoming');
        $table->timestamps();
    });
}


    public function down(): void
    {
        Schema::dropIfExists('elections');
    }
};
