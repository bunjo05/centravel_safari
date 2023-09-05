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
        Schema::create('trips', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('tripName');
            $table->string('slug')->unique();
            $table->string('location');
            $table->string('rating', 5, 2);
            $table->string('site');
            $table->string('suitable');
            $table->string('type');
            $table->integer('minDays');
            $table->string('minAge');
            $table->string('maxAge');
            $table->string('minPrice');
            $table->string('couplePrice');
            $table->string('soloPrice');
            $table->string('species');
            $table->string('tripAdvise');
            $table->string('tripIncludes');
            $table->string('tripExcludes');
            $table->string('itinerary');
            $table->string('tripOverview');
            $table->text('description');
            $table->string('shortDescription');
            $table->string('tripImage');
            $table->string('tripImage2');
            $table->string('tripImage3');
            $table->string('trending');
            $table->timestamps();
        });
    }

    

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trips');
    }
};
