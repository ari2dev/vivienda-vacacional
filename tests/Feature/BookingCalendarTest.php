<?php

namespace Tests\Feature;

use App\Models\CalendarBlock;
use App\Models\Reservation;
use App\Models\User;
use App\Services\BookingCalendar;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class BookingCalendarTest extends TestCase
{
    use RefreshDatabase;

    private const ICAL_URL = 'https://ical.booking.test/export';

    protected function setUp(): void
    {
        parent::setUp();

        config(['services.booking.ical_url' => self::ICAL_URL]);
        Http::preventStrayRequests();
        $this->travelTo('2027-05-01 10:00:00');
    }

    public function test_booking_dates_are_blocked_on_the_home_page_and_for_requests(): void
    {
        Http::fake([self::ICAL_URL => Http::response($this->calendar('20270511', '20270513'))]);

        $this->get('/')->assertViewHas('bookedDates', fn ($dates) => $dates->all() === ['2027-05-11', '2027-05-12']);
        $this->from('/')->post('/request-reservation', $this->requestData('2027-05-12', '2027-05-14'))
            ->assertSessionHasErrors('check_in');

        $this->assertDatabaseCount('reservations', 0);
    }

    public function test_sync_replaces_dates_that_booking_has_released(): void
    {
        CalendarBlock::create(['source' => 'booking', 'starts_on' => '2027-06-01', 'ends_on' => '2027-06-05']);
        Http::fake([self::ICAL_URL => Http::response($this->calendar('20270511', '20270513'))]);

        $this->assertTrue(app(BookingCalendar::class)->sync());

        $this->assertSame(['2027-05-11'], CalendarBlock::all()->map(fn ($block) => $block->starts_on->toDateString())->all());
    }

    public function test_known_dates_are_kept_when_booking_fails_or_returns_something_else(): void
    {
        CalendarBlock::create(['source' => 'booking', 'starts_on' => '2027-06-01', 'ends_on' => '2027-06-03']);
        Http::fake([self::ICAL_URL => Http::sequence()->push('', 500)->push('<html>Login</html>')]);

        $this->assertFalse(app(BookingCalendar::class)->sync());
        $this->assertFalse(app(BookingCalendar::class)->sync());

        $this->assertDatabaseCount('calendar_blocks', 1);
    }

    public function test_feed_contains_only_confirmed_own_reservations_without_personal_data(): void
    {
        $this->reserve('2027-05-11', '2027-05-13', ['confirmed_at' => now()]);
        $this->reserve('2027-06-11', '2027-06-13');
        $this->reserve('2027-07-11', '2027-07-13', ['confirmed_at' => now(), 'source' => 'booking']);

        $response = $this->get(route('calendar.feed', app(BookingCalendar::class)->feedToken()));

        $response->assertOk()
            ->assertSee('DTSTART;VALUE=DATE:20270511')
            ->assertSee('DTEND;VALUE=DATE:20270513')
            ->assertDontSee('20270611')
            ->assertDontSee('20270711')
            ->assertDontSee('Persona de prueba')
            ->assertDontSee('prueba@example.com');
        $this->get(route('calendar.feed', 'otro-token'))->assertNotFound();
    }

    public function test_admin_confirms_a_request_only_when_booking_is_still_free(): void
    {
        Http::fake([self::ICAL_URL => Http::response($this->calendar('20270511', '20270513'))]);
        $taken = $this->reserve('2027-05-12', '2027-05-14');
        $free = $this->reserve('2027-05-13', '2027-05-15');
        $admin = User::factory()->create();

        $this->actingAs($admin)->patch(route('admin.reservations.confirm', $taken));
        $this->actingAs($admin)->patch(route('admin.reservations.confirm', $free));

        $this->assertNull($taken->fresh()->confirmed_at);
        $this->assertNotNull($free->fresh()->confirmed_at);
    }

    public function test_admin_can_reject_pending_requests_but_not_confirmed_reservations(): void
    {
        $pending = $this->reserve('2027-05-12', '2027-05-14');
        $confirmed = $this->reserve('2027-06-12', '2027-06-14', ['confirmed_at' => now()]);
        $admin = User::factory()->create();

        $this->actingAs($admin)->delete(route('admin.reservations.reject', $pending));
        $this->actingAs($admin)->delete(route('admin.reservations.reject', $confirmed))->assertNotFound();

        $this->assertModelMissing($pending);
        $this->assertModelExists($confirmed);
    }

    public function test_guests_cannot_manage_reservations(): void
    {
        $reservation = $this->reserve('2027-05-12', '2027-05-14');

        $this->patch(route('admin.reservations.confirm', $reservation))->assertRedirect(route('login'));
        $this->delete(route('admin.reservations.reject', $reservation))->assertRedirect(route('login'));

        $this->assertModelExists($reservation);
    }

    public function test_dashboard_shows_the_link_to_paste_in_booking(): void
    {
        $this->reserve('2027-05-12', '2027-05-14');

        $this->actingAs(User::factory()->create())->get('/admin/reservations')
            ->assertOk()
            ->assertSee(route('calendar.feed', app(BookingCalendar::class)->feedToken()))
            ->assertSee('Pendiente');
    }

    private function calendar(string $start, string $end): string
    {
        return "BEGIN:VCALENDAR\r\nVERSION:2.0\r\nBEGIN:VEVENT\r\nDTSTART;VALUE=DATE:{$start}\r\nDTEND;VALUE=DATE:{$end}\r\nUID:abc@booking.com\r\nSUMMARY:CLOSED - Not available\r\nEND:VEVENT\r\nEND:VCALENDAR\r\n";
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function reserve(string $checkIn, string $checkOut, array $attributes = []): Reservation
    {
        return Reservation::create([...$this->requestData($checkIn, $checkOut), 'source' => 'direct', 'guest_token' => fake()->uuid(), ...$attributes]);
    }

    /**
     * @return array<string, int|string>
     */
    private function requestData(string $checkIn, string $checkOut): array
    {
        return ['guest_name' => 'Persona de prueba', 'guest_email' => 'prueba@example.com', 'check_in' => $checkIn, 'check_out' => $checkOut, 'guests_count' => 2];
    }
}
