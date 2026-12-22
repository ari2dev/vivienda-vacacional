<?php

namespace App\Services;

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Throwable;

class BookingCalendar
{
    private const NIGHTS_KEY = 'booking-nights';

    private const RECENT_KEY = 'booking-checked-recently';

    /**
     * Noches ocupadas en Booking a partir de hoy, o null si no se conocen.
     * Se consulta como mucho cada 15 minutos y, si Booking falla, se usan
     * las últimas fechas leídas.
     *
     * @return array<int, string>|null
     */
    public function bookedNights(): ?array
    {
        if (blank(config('services.booking.ical_url'))) {
            return null;
        }

        if (Cache::add(self::RECENT_KEY, true, now()->addMinutes(15))) {
            $this->refresh();
        }

        $nights = Cache::get(self::NIGHTS_KEY);

        return $nights === null
            ? null
            : array_values(array_filter($nights, fn (string $night) => $night >= today()->toDateString()));
    }

    private function refresh(): void
    {
        try {
            $response = Http::timeout(6)->connectTimeout(3)->get(config('services.booking.ical_url'))->throw();

            Cache::forever(self::NIGHTS_KEY, $this->parse($response->body()));
        } catch (Throwable $exception) {
            // El enlace iCal es privado: no se registra el mensaje porque puede incluirlo.
            logger()->warning('No se pudo leer el calendario de Booking.', ['error' => $exception::class]);
            Cache::put(self::RECENT_KEY, true, now()->addMinute());
        }
    }

    /**
     * @return array<int, string>
     */
    private function parse(string $calendar): array
    {
        if (! str_contains($calendar, 'BEGIN:VCALENDAR') || ! str_contains($calendar, 'END:VCALENDAR')) {
            throw new RuntimeException('La respuesta no es un calendario iCal.');
        }

        $calendar = preg_replace('/\r?\n[ \t]/', '', $calendar);
        preg_match_all('/BEGIN:VEVENT(.*?)END:VEVENT/s', $calendar, $events);
        $nights = [];

        foreach ($events[1] as $event) {
            if (preg_match('/^STATUS:CANCELLED/mi', $event)) {
                continue;
            }

            if (! preg_match('/^DTSTART[^:\r\n]*:(\d{8})/m', $event, $start)) {
                throw new RuntimeException('Hay un evento sin fecha de inicio.');
            }

            $night = CarbonImmutable::createFromFormat('!Ymd', $start[1]);
            $checkOut = preg_match('/^DTEND[^:\r\n]*:(\d{8})/m', $event, $end)
                ? CarbonImmutable::createFromFormat('!Ymd', $end[1])
                : $night;

            do {
                $nights[$night->toDateString()] = true;
                $night = $night->addDay();
            } while ($night < $checkOut);
        }

        return array_keys($nights);
    }
}
