<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    private const ICAL_URL = 'https://ical.booking.test/export';

    protected function setUp(): void
    {
        parent::setUp();

        config(['services.booking.ical_url' => self::ICAL_URL]);
        Http::preventStrayRequests();
        $this->travelTo('2027-05-01 10:00:00');
    }

    public function test_home_page_shows_news_and_only_photos_in_the_gallery(): void
    {
        config(['services.booking.ical_url' => null]);

        $this->get('/')->assertOk()
            ->assertSee(config('cabana.novedades.0.texto'))
            ->assertViewHas('galleryPhotos', fn ($photos) => $photos->isNotEmpty()
                && $photos->every(fn (array $photo) => ! str_ends_with($photo['file'], '.mp4')));
    }

    public function test_upcoming_booking_nights_are_shown_and_the_check_out_day_is_free(): void
    {
        Http::fake([self::ICAL_URL => Http::response($this->calendar(['20270410', '20270412'], ['20270511', '20270513']))]);

        $this->get('/')->assertViewHas('bookedNights', ['2027-05-11', '2027-05-12']);
    }

    public function test_booking_is_read_at_most_once_every_fifteen_minutes(): void
    {
        Http::fake([self::ICAL_URL => Http::response($this->calendar(['20270511', '20270513']))]);

        $this->get('/');
        $this->get('/');
        Http::assertSentCount(1);

        $this->travel(16)->minutes();
        $this->get('/');
        Http::assertSentCount(2);
    }

    public function test_last_known_nights_are_kept_when_booking_stops_answering_correctly(): void
    {
        Http::fake([self::ICAL_URL => Http::sequence()
            ->push($this->calendar(['20270511', '20270512']))
            ->push('', 500)
            ->push('<html>Login</html>')]);

        $this->get('/');
        $this->travel(16)->minutes();
        $this->get('/')->assertViewHas('bookedNights', ['2027-05-11']);
        $this->travel(2)->minutes();
        $this->get('/')->assertViewHas('bookedNights', ['2027-05-11']);
    }

    public function test_page_does_not_claim_dates_are_free_when_availability_is_unknown(): void
    {
        Http::fake([self::ICAL_URL => Http::response('', 500)]);

        $this->get('/')->assertOk()
            ->assertViewHas('bookedNights', null)
            ->assertSee('Ahora mismo no podemos mostrar los días ocupados');
    }

    public function test_whatsapp_button_only_appears_once_there_is_a_number(): void
    {
        config(['services.booking.ical_url' => null, 'cabana.contacto.whatsapp' => null]);
        $this->get('/')->assertDontSee('wa.me')->assertSee('mailto:'.config('cabana.contacto.email'));

        config(['cabana.contacto.whatsapp' => '+34 600 000 000']);
        $this->get('/')->assertSee('https://wa.me/34600000000');
    }

    /**
     * @param  array{0: string, 1: string}  ...$stays
     */
    private function calendar(array ...$stays): string
    {
        $events = array_map(fn (array $stay) => "BEGIN:VEVENT\r\nDTSTART;VALUE=DATE:{$stay[0]}\r\nDTEND;VALUE=DATE:{$stay[1]}\r\nSUMMARY:CLOSED - Not available\r\nEND:VEVENT\r\n", $stays);

        return "BEGIN:VCALENDAR\r\nVERSION:2.0\r\n".implode('', $events)."END:VCALENDAR\r\n";
    }
}
