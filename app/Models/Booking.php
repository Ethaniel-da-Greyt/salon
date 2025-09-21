<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $table = 'bookings';

    protected $fillable = [
        'bookingId',
        'userId',
        'firstname',
        'lastname',
        'types_of_services',
        'stylist',
        'date_of_appointment',
        'appointment_created',
        'status',
        'is_canceled',
        'is_deleted',
    ];
}
