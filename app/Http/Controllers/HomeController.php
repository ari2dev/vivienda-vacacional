<?php

namespace App\Http\Controllers;

use App\Services\BookingCalendar;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(private BookingCalendar $bookingCalendar) {}

    public function index(): View
    {
        return view('welcome', [
            'bookedNights' => $this->bookingCalendar->bookedNights(),
            'galleryPhotos' => $this->galleryPhotos(),
        ]);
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
