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
            $table->string('tripName');
            $table->integer('minDays');
            $table->string('tripIncludes');
            $table->string('tripExcludes');
            $table->string('soloPrice');
            $table->string('country');
            $table->string('name');
            $table->string('phone');
            $table->string('email');
            $table->string('date');
            $table->string('time');
            $table->integer('travellerNumber');
            $table->integer('children');
            $table->integer('minPrice');
            // $table->integer('totalChildrenPrice');
            // $table->integer('totalAmount');
            // $table->integer('grandTotalAmount');
            $table->enum('bookingStatus', ['Pending', 'Confirmed', 'Completed']) -> default('Pending');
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
