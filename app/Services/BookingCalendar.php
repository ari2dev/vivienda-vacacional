<?php

namespace App\Services;

use App\Models\CalendarBlock;
use App\Models\Reservation;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Throwable;

class BookingCalendar
{
    private const SOURCE = 'booking';

    public function isConfigured(): bool
    {
        return filled(config('services.booking.ical_url'));
    }

    /**
     * Render no tiene tareas programadas en el plan gratuito, así que la
     * sincronización se lanza con las visitas, como mucho una vez por periodo.
     */
    public function syncIfOlderThan(int $seconds): void
    {
        if ($this->isConfigured() && Cache::add("booking-sync-{$seconds}", true, $seconds)) {
            $this->sync();
        }
    }

    /**
     * Si Booking falla se conservan las últimas fechas conocidas.
     */
    public function sync(): bool
    {
        if (! $this->isConfigured()) {
            return false;
        }

        try {
            $response = Http::timeout(6)->connectTimeout(3)->get(config('services.booking.ical_url'))->throw();
            $blocks = $this->parse($response->body());

            DB::transaction(function () use ($blocks): void {
                CalendarBlock::where('source', self::SOURCE)->delete();

                foreach ($blocks as [$startsOn, $endsOn]) {
                    CalendarBlock::create(['source' => self::SOURCE, 'starts_on' => $startsOn, 'ends_on' => $endsOn]);
                }
            });
        } catch (Throwable $exception) {
            // El enlace iCal es privado: no se registra el mensaje porque puede incluirlo.
            logger()->warning('No se pudo sincronizar con Booking.', ['error' => $exception::class]);
            Cache::forever('booking-sync-failed', true);

            return false;
        }

        Cache::forget('booking-sync-failed');
        Cache::forever('booking-synced-at', now()->toIso8601String());

        return true;
    }

    /**
     * @return array{configured: bool, failed: bool, syncedAt: ?CarbonImmutable}
     */
    public function status(): array
    {
        $syncedAt = Cache::get('booking-synced-at');

        return [
            'configured' => $this->isConfigured(),
            'failed' => (bool) Cache::get('booking-sync-failed', false),
            'syncedAt' => $syncedAt ? CarbonImmutable::parse($syncedAt) : null,
        ];
    }

    public function isBlocked(string $checkIn, string $checkOut): bool
    {
        return CalendarBlock::whereDate('starts_on', '<', $checkOut)
            ->whereDate('ends_on', '>', $checkIn)
            ->exists();
    }

    public function feedToken(): string
    {
        return substr(hash_hmac('sha256', 'booking-calendar-feed', config('app.key')), 0, 40);
    }

    /**
     * Calendario que lee Booking: solo reservas confirmadas y sin datos personales.
     */
    public function export(): string
    {
        $host = parse_url(config('app.url'), PHP_URL_HOST) ?: 'la-cabana';
        $lines = ['BEGIN:VCALENDAR', 'VERSION:2.0', 'PRODID:-//La Cabana//Reservas//ES', 'CALSCALE:GREGORIAN'];

        $reservations = Reservation::query()
            ->whereNotNull('confirmed_at')
            ->whereNotNull('check_in')
            ->where('source', '!=', self::SOURCE)
            ->whereDate('check_out', '>', today())
            ->orderBy('check_in')
            ->get();

        foreach ($reservations as $reservation) {
            array_push(
                $lines,
                'BEGIN:VEVENT',
                "UID:reserva-{$reservation->id}@{$host}",
                'DTSTAMP:'.$reservation->updated_at->utc()->format('Ymd\THis\Z'),
                'DTSTART;VALUE=DATE:'.$reservation->check_in->format('Ymd'),
                'DTEND;VALUE=DATE:'.$reservation->check_out->format('Ymd'),
                'SUMMARY:Reservado',
                'END:VEVENT',
            );
        }

        $lines[] = 'END:VCALENDAR';

        return implode("\r\n", $lines)."\r\n";
    }

    /**
     * @return array<int, array{0: string, 1: string}>
     */
    private function parse(string $calendar): array
    {
        if (! str_contains($calendar, 'BEGIN:VCALENDAR') || ! str_contains($calendar, 'END:VCALENDAR')) {
            throw new RuntimeException('La respuesta no es un calendario iCal.');
        }

        $calendar = preg_replace('/\r?\n[ \t]/', '', $calendar);
        preg_match_all('/BEGIN:VEVENT(.*?)END:VEVENT/s', $calendar, $events);
        $blocks = [];

        foreach ($events[1] as $event) {
            if (preg_match('/^STATUS:CANCELLED/mi', $event)) {
                continue;
            }

            if (! preg_match('/^DTSTART[^:\r\n]*:(\d{8})/m', $event, $start)) {
                throw new RuntimeException('Hay un evento sin fecha de inicio.');
            }

            $startsOn = CarbonImmutable::createFromFormat('!Ymd', $start[1]);
            $endsOn = preg_match('/^DTEND[^:\r\n]*:(\d{8})/m', $event, $end)
                ? CarbonImmutable::createFromFormat('!Ymd', $end[1])
                : $startsOn->addDay();

            $blocks[] = [$startsOn->toDateString(), $endsOn->max($startsOn->addDay())->toDateString()];
        }

        return $blocks;
    }
}
