<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use App\Models\Reservation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class ReservationController extends Controller
{
    public function index(): View
    {
        return view('dashboard', ['reservations' => Reservation::with(['guest', 'guests'])->orderBy('check_in')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'guest_name' => ['required', 'string', 'max:120'],
            'guest_email' => ['nullable', 'email', 'max:180'],
            'source' => ['required', 'in:booking,airbnb,direct'],
            'check_in' => ['required', 'date'],
            'check_out' => ['required', 'date', 'after:check_in'],
            'guests_count' => ['required', 'integer', 'min:1', 'max:8'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);
        $data['guest_token'] = (string) Str::uuid();
        $reservation = Reservation::create($data);

        return back()->with('status', 'Reserva registrada correctamente.')->with('guest_link', route('guest.form', $reservation->guest_token));
    }

    public function requestFromWebsite(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'guest_name' => ['required', 'string', 'max:120'],
            'guest_email' => ['required', 'email', 'max:180'],
            'check_in' => ['required', 'date', 'after_or_equal:today'],
            'check_out' => ['required', 'date', 'after:check_in'],
            'guests_count' => ['required', 'integer', 'min:1', 'max:8'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $overlaps = Reservation::where('check_in', '<', $data['check_out'])
            ->where('check_out', '>', $data['check_in'])
            ->exists();

        if ($overlaps) {
            return back()->withInput()->withErrors(['check_in' => 'Esas fechas ya no están disponibles. Elige otras, por favor.']);
        }

        $reservation = Reservation::create([
            ...$data,
            'source' => 'direct',
            'guest_token' => (string) Str::uuid(),
            'notes' => trim(($data['notes'] ?? '')."\nSolicitud recibida desde la web."),
        ]);

        Mail::raw("Nueva solicitud de reserva\n\nNombre: {$reservation->guest_name}\nEmail: {$reservation->guest_email}\nEntrada: {$reservation->check_in->format('d/m/Y')}\nSalida: {$reservation->check_out->format('d/m/Y')}\nHuéspedes: {$reservation->guests_count}\nNotas: {$reservation->notes}\n\nGestiona la reserva desde el panel de administración.", function ($message) use ($reservation) {
            $message->to(config('mail.admin_address'))->subject('Nueva solicitud de reserva - Villa con espectaculares vistas');
            $message->replyTo($reservation->guest_email, $reservation->guest_name);
        });

        return back()->with('status', 'Solicitud enviada. Te responderemos lo antes posible.');
    }

    public function showGuestForm(string $token): View
    {
        return view('guest.identification', ['reservation' => Reservation::where('guest_token', $token)->firstOrFail()]);
    }

    public function storeGuest(Request $request, string $token): RedirectResponse
    {
        $reservation = Reservation::where('guest_token', $token)->firstOrFail();
        $data = $request->validate([
            'guest_count' => ['required', 'integer', 'in:1,2'],
            'guests' => ['required', 'array', 'size:2'],
            'guests.1.full_name' => ['required', 'string', 'max:120'],
            'guests.1.email' => ['required', 'email', 'max:180'],
            'guests.1.dni' => ['required', 'string', 'max:20'],
            'guests.1.dni_photo_front' => ['required', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120'],
            'guests.1.dni_photo_back' => ['required', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120'],
            'guests.2.full_name' => ['nullable', 'required_if:guest_count,2', 'string', 'max:120'],
            'guests.2.email' => ['nullable', 'required_if:guest_count,2', 'email', 'max:180'],
            'guests.2.dni' => ['nullable', 'required_if:guest_count,2', 'string', 'max:20'],
            'guests.2.dni_photo_front' => ['nullable', 'required_if:guest_count,2', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120'],
            'guests.2.dni_photo_back' => ['nullable', 'required_if:guest_count,2', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120'],
        ]);

        $reservation->guests()->whereNotNull('guest_number')->delete();
        for ($guestNumber = 1; $guestNumber <= $data['guest_count']; $guestNumber++) {
            Guest::create([
                'reservation_id' => $reservation->id,
                'guest_number' => $guestNumber,
                'full_name' => $data['guests'][$guestNumber]['full_name'],
                'email' => $data['guests'][$guestNumber]['email'],
                'dni' => $data['guests'][$guestNumber]['dni'],
                'dni_photo_front_path' => $request->file("guests.{$guestNumber}.dni_photo_front")->store('guest-documents', 'local'),
                'dni_photo_back_path' => $request->file("guests.{$guestNumber}.dni_photo_back")->store('guest-documents', 'local'),
            ]);
        }

        return back()->with('status', 'Datos recibidos. Gracias.');
    }

    public function downloadDni(Guest $guest, string $side = 'front')
    {
        abort_unless(in_array($side, ['front', 'back'], true), 404);
        $path = $side === 'front' ? ($guest->dni_photo_front_path ?: $guest->dni_photo_path) : $guest->dni_photo_back_path;
        abort_unless($path, 404);
        abort_unless(Storage::disk('local')->exists($path), 404);

        return response()->file(Storage::disk('local')->path($path));
    }
}
