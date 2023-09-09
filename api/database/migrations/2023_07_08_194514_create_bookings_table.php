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
            // $table->integer('trip_id')->constrained();
             $table->string('country');
             $table->foreignId('trip_id')->constrained()->onDelete('cascade');

            $table->string('name');
            $table->string('phone');
            $table->string('email');
            $table->string('date');
            $table->string('time');
            $table->integer('travellerNumber');
            $table->integer('children');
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
