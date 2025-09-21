<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookingRequest;
use App\Models\Booking;
use Illuminate\Http\Request;
use function PHPUnit\Framework\throwException;

class BookingController extends Controller
{
    public function book(BookingRequest $request)
    {
        try {
            $request->validated();
            $model = new Booking();
            $booking = $model->where('date_of_appointment', $request->date_of_appointment)->count();

            if ($booking == 10) {
                return response()->json(['status' => 400, 'error' => 'Date is already full']);
            }

            $bookingId = $this->bookingId();

            $data = [
                'bookingId' => $bookingId,
                'userId' => $request->userId,
                'firstname' => $request->firstname,
                'lastname' => $request->lastname,
                'types_of_services' => $request->types_of_services,
                'stylist' => $request->stylist,
                'date_of_appointment' => $request->date_of_appointment,
            ];

            $book = $model->create($data);

            if (!$book) {
                return response()->json(['status' => 400, 'error' => 'Failed to Book']);

            }
            return response()->json(['status' => 200, 'message' => 'Booked Successfully']);
        } catch (\Exception $e) {
            return response()->json(['error'=>$e->getMessage()]);
        }
    }

    public function bookingId(): string
    {

        $lastBooking = Booking::orderBy('id', 'desc')->first();

        $nextId = $lastBooking ? $lastBooking->id + 1 : 1;

        return 'BK-' . str_pad($nextId, 3, '0', STR_PAD_LEFT);
    }

}
