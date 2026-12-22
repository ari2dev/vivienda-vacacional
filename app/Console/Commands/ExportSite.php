<?php

namespace App\Console\Commands;

use App\Http\Controllers\HomeController;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\URL;

#[Signature('web:exportar {destino=web/sitio : Carpeta donde se guarda la web}')]
#[Description('Genera la web estática lista para publicar')]
class ExportSite extends Command
{
    private const PLACEHOLDER = 'https://web-estatica.invalid';

    public function handle(HomeController $homeController): int
    {
        if (! File::exists(public_path('build/manifest.json')) || File::exists(public_path('hot'))) {
            $this->error('Ejecuta antes "npm run build" y cierra "npm run dev".');

            return self::FAILURE;
        }

        URL::forceRootUrl(self::PLACEHOLDER);
        URL::forceScheme('https');
        $html = str_replace(self::PLACEHOLDER, '', $homeController->index()->render());

        $destination = base_path($this->argument('destino'));
        File::deleteDirectory($destination);
        File::ensureDirectoryExists($destination);
        File::put("{$destination}/index.html", $html);
        File::put("{$destination}/_headers", "/build/*\n  Cache-Control: public, max-age=31536000, immutable\n/images/*\n  Cache-Control: public, max-age=86400\n");
        File::copyDirectory(public_path('build'), "{$destination}/build");

        preg_match_all('#/(images/[\w./-]+|[\w-]+\.svg)#', $html, $files);

        foreach (array_unique($files[1]) as $file) {
            File::ensureDirectoryExists(dirname("{$destination}/{$file}"));
            File::copy(public_path($file), "{$destination}/{$file}");
        }

        $this->info('Web generada en '.$this->argument('destino').'.');

        return self::SUCCESS;
    }
}
