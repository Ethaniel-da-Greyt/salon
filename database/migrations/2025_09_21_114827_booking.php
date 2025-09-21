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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('bookingId')->unique(); // Unique booking code
            $table->string('userId')->nullable(); // For registered users
            $table->string('firstname');
            $table->string('lastname');

            // Services (could also normalize into a separate table if multiple per booking)
            $table->enum('types_of_services', [
                'Haircut',
                'Hair Color',
                'Rebond',
                'Balayage',
                'Nail Service',
                'Foot Spa',
                'Eyelash Extension',
                'Micro Blading',
                'Micro Shading'
            ]);

            $table->string('stylist')->nullable();
            $table->dateTime('date_of_appointment');
            $table->timestamp('appointment_created')->useCurrent();

            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->boolean('is_canceled')->default(false);
            $table->boolean('is_deleted')->default(false);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
