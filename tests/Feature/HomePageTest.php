<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\File;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    public function test_home_page_shows_news_and_only_photos_in_the_gallery(): void
    {
        $this->get('/')->assertOk()
            ->assertSee(config('cabana.novedades.0.texto'))
            ->assertViewHas('galleryPhotos', fn ($photos) => $photos->isNotEmpty()
                && $photos->every(fn (array $photo) => ! str_ends_with($photo['file'], '.mp4')));
    }

    public function test_whatsapp_button_only_appears_once_there_is_a_number(): void
    {
        config(['cabana.contacto.whatsapp' => null]);
        $this->get('/')->assertDontSee('wa.me')->assertSee('mailto:'.config('cabana.contacto.email'));

        config(['cabana.contacto.whatsapp' => '+34 600 000 000']);
        $this->get('/')->assertSee('https://wa.me/34600000000');
    }

    public function test_static_site_has_no_server_urls_and_includes_every_file_it_uses(): void
    {
        $destination = 'storage/framework/testing/web';

        $this->artisan('web:exportar', ['destino' => $destination])->assertSuccessful();

        $html = File::get(base_path("{$destination}/index.html"));
        $this->assertStringNotContainsString('localhost', $html);
        $this->assertStringNotContainsString('web-estatica.invalid', $html);
        $this->assertFileExists(base_path("{$destination}/images/web/recorrido.mp4"));

        preg_match_all('#(?:src|href)="/([^"\#]+)"#', $html, $files);
        $this->assertNotEmpty($files[1]);
        foreach ($files[1] as $file) {
            $this->assertFileExists(base_path("{$destination}/{$file}"));
        }

        File::deleteDirectory(base_path($destination));
    }
}
