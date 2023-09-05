<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('trip_id');
            $table->foreign('trip_id')->references('id')->on('trips')->onDelete('cascade');
            // $table->string('tripName');

            // $table->foreignId('id')->nullable();
            // $table->foreignId('minDays')->constrained();
            // $table->foreignId('tripIncludes')->constrained()->onDelete('cascade');
            // $table->foreignId('tripExcludes')->constrained()->onDelete('cascade');
            // $table->foreignId('soloPrice')->constrained()->onDelete('cascade');
            $table->string('country');
            $table->string('name');
            $table->string('phone');
            $table->string('email');
            $table->string('date');
            $table->string('time');
            $table->integer('travellerNumber');
            $table->integer('children');
            // $table->foreignId('minPrice')->constrained()->onDelete('cascade');
            $table->enum('bookingStatus', ['Pending', 'Confirmed', 'Completed', 'Canceled']) -> default('Pending');
            $table->enum('paymentMode', ['Cash on Arrival', 'Card Payment'])->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('bookings');
    }
};
