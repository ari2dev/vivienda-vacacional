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
            $files = File::files($imagesPath);
            foreach ($files as $file) {
                $galleryImages[] = 'images/' . $file->getFilename();
            }
        }

        $galleryImages = collect($galleryImages);

        return view('welcome', compact('galleryImages'));
    }
}
