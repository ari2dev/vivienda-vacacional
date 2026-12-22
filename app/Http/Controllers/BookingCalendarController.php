<?php

namespace App\Http\Controllers;

use App\Services\BookingCalendar;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;

class BookingCalendarController extends Controller
{
    public function __construct(private BookingCalendar $bookingCalendar) {}

    public function export(string $token): Response
    {
        abort_unless(hash_equals($this->bookingCalendar->feedToken(), $token), 404);

        return response($this->bookingCalendar->export(), 200, ['Content-Type' => 'text/calendar; charset=utf-8']);
    }

    public function sync(): RedirectResponse
    {
        return back()->with('status', $this->bookingCalendar->sync()
            ? 'Calendario de Booking actualizado.'
            : 'No se ha podido leer el calendario de Booking. Revisa el enlace iCal.');
    }
}
