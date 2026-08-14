<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('projects', function (Blueprint $table) {
        $table->id();

        $table->string('title');
        $table->string('company')->nullable();
        $table->string('role')->nullable();

        $table->longText('description');

        $table->string('image')->nullable();
        $table->string('image2')->nullable();

        $table->string('github')->nullable();

        $table->boolean('featured')->default(false);

        $table->timestamps();
    });
}
};
