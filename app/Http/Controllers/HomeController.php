<?php

namespace App\Http\Controllers;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('welcome', [
            'galleryPhotos' => $this->galleryPhotos(),
        ]);
    }

    /**
     * Fotos de public/images, en el orden definido en config/cabana.php.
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
