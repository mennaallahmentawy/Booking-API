<?php

namespace App\Http\Controllers\Booking;

use App\Http\Controllers\Controller;
use App\Http\Resources\BookingResource;
use App\Models\Booking;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['event', 'user'])->paginate(15);

        return response()->json([
            'success' => true,
            'bookings' => BookingResource::collection($bookings),
        ], 200);
    }
    public function show($id)
    {
        $userId = Auth::id();

        $booking = Booking::with('event')->where('id', $id)->where('user_id', $userId)->first();

        if (!$booking) {
            return response()->json([
                'success' => false,
                'message' => "Booking not found",
            ], 404);
        }

        return response()->json([
            'success' => true,
            'booking' => new BookingResource($booking),
        ], 200);
    }

    //book
    public function book(Request $request, $eventId)
    {
        $user = Auth::user();
        $event = Event::find($eventId);
        if (!$event) {
            return response()->json([
                'success' => false,
                'message' => "Event not found",
            ], 404);
        }

        $booking = Booking::where("user_id", $user->id)->where("event_id", $eventId)->exists();

        if ($booking) {
            return response()->json([
                'success' => false,
                'message' => "You already booked this event",
            ], 400);
        }

        if ($event->available_seats <= 0) {
            return response()->json([
                'success' => false,
                'message' => "No Available seats!!",
            ], 400);
        }

        // $booking = Booking::create([
        //     "user_id" => $user->id,
        //     "event_id" => $event->id,
        //     "status" =>$request->status ?? "confirmed",
        // ]);

        // $event->decrement('available_seats');

        //   ممكن اكتر من حد يحجز في نفس اللحظه ف اللي ها يحصل ان الحجز يبقي بالسالب
        //  و يكون في مشكله  (Concurrency problem)
        //  ف هنا ها احلها ب استخدام ال transaction
        DB::transaction(function () use ($user, $event, $request) {
            $event->refresh(); // تأكدي إن البيانات محدثة

            if ($event->available_seats <= 0) {
                throw new \Exception("No available seats");
            }

            Booking::create([
                "user_id" => $user->id,
                "event_id" => $event->id,
                "status" => $request->status ?? "confirmed",
            ]);

            $event->decrement('available_seats');
        });


        return response()->json([
            'success' => true,
            'message' => 'Booking created successfully',
        ], 201);
    }

    //mybooking
    public function myBooking()
    {
        $user = Auth::user();

        $booking = Booking::with('event')->where("user_id", $user->id)->paginate(10);

        return response()->json([
            'success' => true,
            'booking' => BookingResource::collection($booking),
        ], 200);
    }

    //cancel
    public function cancel(Request $request, $id)
    {
        $userId = Auth::id();
        $booking = Booking::with('event')->where('id', $id)->where('user_id', $userId)->first();
        if (!$booking) {
            return response()->json([
                'success' => false,
                'message' => "Booking not found",
            ], 404);
        }

        if ($booking->status === "canceled") {
            return response()->json([
                'success' => false,
                'message' => "Booking already cancelled",
            ], 400);
        }

        $eventDate = $booking->event->date;
        $daysUntilEvent = now()->diffInDays($eventDate, false);
        if ($daysUntilEvent < 7) {
            return response()->json([
                'success' => false,
                'message' => "Cannot cancel this booking the event starts in less than 7 days",
            ], 400);

        }

        if ($daysUntilEvent < 0) {
            return response()->json([
                'success' => false,
                'message' => "Cannot cancel this booking. The event has already ended.",
            ], 400);
        }

        $booking->update([
            'status' => "canceled"
        ]);
        $booking->event->increment('available_seats');

        return response()->json([
            'success' => true,
            'message' => "Booking cancelled successfully",
        ], 200);
    }
}
