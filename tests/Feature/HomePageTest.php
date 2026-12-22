<?php

namespace Tests\Feature;

use App\Models\Reservation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Mail;
use RuntimeException;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_shows_news_tour_and_only_photos_in_the_gallery(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee(config('cabana.novedades.0.texto'))
            ->assertSee('images/web/recorrido.mp4')
            ->assertViewHas('galleryPhotos', fn ($photos) => $photos->isNotEmpty()
                && $photos->every(fn (array $photo) => ! str_ends_with($photo['file'], '.mp4')));
    }

    public function test_calendar_only_receives_upcoming_nights_and_frees_the_check_out_day(): void
    {
        $this->travelTo('2027-03-10');
        $this->reserve('2027-02-01', '2027-02-05');
        $this->reserve('2027-03-20', '2027-03-22');

        $this->get('/')->assertViewHas('bookedDates', fn ($dates) => $dates->all() === ['2027-03-20', '2027-03-21']);
    }

    public function test_request_for_free_dates_is_stored_and_returns_to_the_booking_section(): void
    {
        $this->travelTo('2027-03-10');
        $this->reserve('2027-03-20', '2027-03-22');

        $this->from('/')->post('/request-reservation', $this->requestData('2027-03-22', '2027-03-24'))
            ->assertRedirect(url('/').'#reserva')
            ->assertSessionHas('status');

        $this->assertDatabaseCount('reservations', 2);
    }

    public function test_request_overlapping_a_reservation_is_rejected(): void
    {
        $this->travelTo('2027-03-10');
        $this->reserve('2027-03-20', '2027-03-22');

        $this->from('/')->post('/request-reservation', $this->requestData('2027-03-21', '2027-03-24'))
            ->assertRedirect(url('/').'#reserva')
            ->assertSessionHasErrors('check_in');

        $this->assertDatabaseCount('reservations', 1);
    }

    public function test_invalid_request_returns_to_the_booking_section_with_a_spanish_message(): void
    {
        $this->travelTo('2027-03-10');

        $this->from('/')->post('/request-reservation', $this->requestData('2027-03-24', '2027-03-22'))
            ->assertRedirect(url('/').'#reserva')
            ->assertSessionHasErrors(['check_out' => 'La salida tiene que ser posterior a la entrada.']);
    }

    public function test_request_is_kept_when_the_notification_email_fails(): void
    {
        $this->travelTo('2027-03-10');
        Exceptions::fake();
        Mail::shouldReceive('raw')->once()->andThrow(new RuntimeException('SMTP caído'));

        $this->from('/')->post('/request-reservation', $this->requestData('2027-03-22', '2027-03-24'))
            ->assertSessionHas('status');

        $this->assertDatabaseCount('reservations', 1);
        Exceptions::assertReported(RuntimeException::class);
    }

    public function test_request_for_more_than_two_guests_is_rejected(): void
    {
        $this->travelTo('2027-03-10');

        $this->from('/')->post('/request-reservation', [...$this->requestData('2027-03-22', '2027-03-24'), 'guests_count' => 3])
            ->assertSessionHasErrors(['guests_count' => 'La Cabaña es para dos personas como máximo.']);
    }

    private function reserve(string $checkIn, string $checkOut): void
    {
        Reservation::create([...$this->requestData($checkIn, $checkOut), 'source' => 'direct', 'guest_token' => fake()->uuid()]);
    }

    /**
     * @return array<string, int|string>
     */
    private function requestData(string $checkIn, string $checkOut): array
    {
        return [
            'guest_name' => 'Persona de prueba',
            'guest_email' => 'prueba@example.com',
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'guests_count' => 2,
        ];
    }
}
