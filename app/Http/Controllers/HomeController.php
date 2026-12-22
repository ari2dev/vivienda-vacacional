<?php

namespace App\Http\Controllers;

use App\Models\CalendarBlock;
use App\Models\Reservation;
use App\Services\BookingCalendar;
use Carbon\CarbonPeriod;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(private BookingCalendar $bookingCalendar) {}

    public function index(): View
    {
        return view('welcome', [
            'bookedDates' => $this->bookedDates(),
            'galleryPhotos' => $this->galleryPhotos(),
        ]);
    }

    /**
     * Noches ocupadas a partir de hoy. El día de salida queda libre.
     *
     * @return Collection<int, string>
     */
    private function bookedDates(): Collection
    {
        if (! Schema::hasTable('reservations') || ! Schema::hasTable('calendar_blocks')) {
            return collect();
        }

        $this->bookingCalendar->syncIfOlderThan(900);

        $reservations = Reservation::query()
            ->whereNotNull('check_in')
            ->whereDate('check_out', '>', today())
            ->get()
            ->map(fn (Reservation $reservation) => [$reservation->check_in, $reservation->check_out]);

        $blocks = CalendarBlock::query()
            ->whereDate('ends_on', '>', today())
            ->get()
            ->map(fn (CalendarBlock $block) => [$block->starts_on, $block->ends_on]);

        return $reservations->concat($blocks)
            ->flatMap(fn (array $stay) => collect(CarbonPeriod::create($stay[0], $stay[1]->copy()->subDay()))
                ->map(fn ($date) => $date->format('Y-m-d')))
            ->unique()
            ->values();
    }

    /**
     * Las fotos viven en public/images, dentro del repositorio, para que
     * sobrevivan a los deploys en Render sin depender de storage:link.
     *
     * @return Collection<int, array{file: string, category: string, caption: string}>
     */
    private function galleryPhotos(): Collection
    {
        if (! File::isDirectory(public_path('images'))) {
            return collect();
        }

        $details = config('cabana.galeria');
        $order = array_flip(array_keys($details));

        return collect(File::files(public_path('images')))
            ->filter(fn ($file) => in_array(strtolower($file->getExtension()), ['jpg', 'jpeg', 'png', 'webp', 'avif'], true))
            ->map(fn ($file) => $file->getFilename())
            ->sortBy(fn (string $file) => [$order[$file] ?? PHP_INT_MAX, $file])
            ->map(fn (string $file) => [
                'file' => $file,
                'category' => $details[$file][0] ?? 'Otras',
                'caption' => $details[$file][1] ?? 'La Cabaña',
            ])
            ->values();
    }
}
