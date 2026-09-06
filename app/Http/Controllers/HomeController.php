<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $imagesPath = public_path('images');
        $galleryImages = [];

        if (File::exists($imagesPath)) {
            $files = File::files(storage_path('app/public/images'));
foreach ($files as $file) {
    $galleryImages[] = 'images/' . $file->getFilename();
}
        }

        // Convertimos a colección para que métodos como ->count() funcionen perfectamente en la vista
        $galleryImages = collect($galleryImages);

        return view('welcome', compact('galleryImages'));
    }
}
