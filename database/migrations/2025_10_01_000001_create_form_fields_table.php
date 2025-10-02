<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('form_fields', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('form_id');
            $table->string('label');
            $table->string('name');
            $table->string('type'); // text, email, select, checkbox, radio, date, textarea
            $table->boolean('required')->default(false);
            $table->integer('position')->default(0);
            $table->json('options')->nullable(); // for select/radio/checkbox
            $table->json('validation')->nullable();
            $table->timestamps();

            $table->foreign('form_id')->references('id')->on('forms')->onDelete('cascade');
            $table->unique(['form_id','name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('form_fields');
    }
};
