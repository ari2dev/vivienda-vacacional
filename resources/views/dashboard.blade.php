<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Panel de reservas</h2>
            <span class="text-xs uppercase tracking-widest text-gray-500">Villa con espectaculares vistas · Admin</span>
        </div>
    </x-slot>

    <div class="min-h-screen bg-[#f4f1ea] py-12">
        <div class="mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">

            @if (session('status'))
                <div class="bg-[#dfe6dc] p-4 text-sm text-[#192522]">{{ session('status') }}</div>
            @endif
            @if (session('guest_link'))
                <div class="border border-[#637164] bg-white p-5 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#637164]">Enlace listo para enviar al huésped</p>
                    <div class="mt-3 flex flex-col gap-3 sm:flex-row sm:items-center">
                        <code class="min-w-0 flex-1 break-all rounded bg-[#f4f1ea] p-3 text-sm">{{ session('guest_link') }}</code>
                        <button type="button" class="bg-[#192522] px-4 py-3 text-xs uppercase tracking-wider text-white" data-copy-link="{{ session('guest_link') }}">Copiar enlace</button>
                    </div>
                    <p class="mt-2 text-xs text-gray-500">Envíalo por WhatsApp o email. El huésped subirá las dos caras del DNI desde este enlace.</p>
                </div>
            @endif

            <!-- Sincronización con Booking -->
            <section class="bg-white p-6 shadow-sm">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <h3 class="font-serif text-2xl">Calendario de Booking</h3>
                        <p class="mt-1 text-sm text-gray-600">
                            @if (! $booking['configured'])
                                Falta conectar: añade el enlace iCal de Booking en la variable BOOKING_ICAL_URL.
                            @elseif ($booking['failed'])
                                La última lectura ha fallado. {{ $booking['syncedAt'] ? 'Se usan las fechas del '.$booking['syncedAt']->timezone('Atlantic/Canary')->format('d/m/Y H:i').'.' : 'Revisa el enlace iCal.' }}
                            @elseif ($booking['syncedAt'])
                                Conectado. Última lectura: {{ $booking['syncedAt']->timezone('Atlantic/Canary')->format('d/m/Y H:i') }}.
                            @else
                                Enlace configurado, pendiente de la primera lectura.
                            @endif
                        </p>
                    </div>
                    @if ($booking['configured'])
                        <form method="POST" action="{{ route('admin.booking.sync') }}">
                            @csrf
                            <button class="bg-[#192522] px-4 py-3 text-xs uppercase tracking-wider text-white">Sincronizar ahora</button>
                        </form>
                    @endif
                </div>
                <p class="mt-5 text-sm">Pega este enlace en Booking para que cierre las fechas de tus reservas confirmadas:</p>
                <div class="mt-2 flex flex-col gap-3 sm:flex-row sm:items-center">
                    <code class="min-w-0 flex-1 break-all rounded bg-[#f4f1ea] p-3 text-sm">{{ $feedUrl }}</code>
                    <button type="button" class="bg-[#dfe6dc] px-4 py-3 text-xs uppercase tracking-wider text-[#192522]" data-copy-link="{{ $feedUrl }}">Copiar enlace</button>
                </div>
            </section>

            <!-- Formulario de Nueva Reserva -->
            <section class="bg-white p-6 shadow-sm">
                <h3 class="mb-5 font-serif text-2xl">Nueva reserva</h3>
                <form method="POST" action="{{ route('admin.reservations.store') }}" class="grid grid-cols-1 gap-4 md:grid-cols-4">
                    @csrf
                    <input name="guest_name" required placeholder="Nombre del huésped" class="border-gray-300">
                    <input name="guest_email" type="email" placeholder="Email" class="border-gray-300">
                    <select name="source" class="border-gray-300">
                        <option value="direct">Directo</option>
                        <option value="booking">Booking</option>
                        <option value="airbnb">Airbnb</option>
                    </select>
                    <input name="guests_count" type="number" min="1" max="2" value="2" class="border-gray-300">
                    <label class="text-xs uppercase tracking-wider">Entrada
                        <input name="check_in" type="date" required class="mt-1 block w-full border-gray-300">
                    </label>
                    <label class="text-xs uppercase tracking-wider">Salida
                        <input name="check_out" type="date" required class="mt-1 block w-full border-gray-300">
                    </label>
                    <input name="notes" placeholder="Notas internas" class="border-gray-300 md:col-span-2">
                    <button class="bg-[#192522] px-5 py-3 text-xs uppercase tracking-wider text-white">Guardar reserva</button>
                </form>
            </section>

            <!-- Listado de Reservas por Fecha -->
            <section class="bg-white p-6 shadow-sm">
                <div class="mb-5 flex items-center justify-between">
                    <h3 class="font-serif text-2xl">Reservas por fecha</h3>
                    <span class="text-xs text-gray-500">{{ $reservations->count() }} reservas</span>
                </div>
                <div class="divide-y divide-gray-200">
                    @forelse ($reservations->sortBy('check_in') as $reservation)
                        <div class="grid grid-cols-1 items-center gap-3 py-5 md:grid-cols-[1.3fr_1fr_1fr_2fr]">
                            <div>
                                <strong class="block">{{ $reservation->guest_name }}</strong>
                                <span class="text-xs text-gray-500">{{ ucfirst($reservation->source) }} · {{ $reservation->guests_count }} huéspedes</span>
                                @if ($reservation->guests->isNotEmpty())<span class="mt-1 block text-xs text-[#637164]">{{ $reservation->guests->pluck('full_name')->join(' · ') }}</span>@endif
                            </div>
                            <div class="font-mono text-sm">
                                {{ optional($reservation->check_in)->format('d.m.Y') }} → {{ optional($reservation->check_out)->format('d.m.Y') }}
                            </div>
                            <div>
                                @if ($reservation->confirmed_at)
                                    <span class="inline-block bg-[#dfe6dc] px-2 py-1 text-xs uppercase">Confirmada</span>
                                @else
                                    <span class="inline-block bg-amber-200 px-2 py-1 text-xs uppercase">Pendiente</span>
                                    <div class="mt-2 flex flex-wrap gap-2">
                                        <form method="POST" action="{{ route('admin.reservations.confirm', $reservation) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button class="bg-[#192522] px-3 py-2 text-xs text-white">Confirmar</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.reservations.reject', $reservation) }}" onsubmit="return confirm('¿Rechazar y borrar esta solicitud?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="border border-gray-400 px-3 py-2 text-xs">Rechazar</button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                            <div class="break-all text-xs">
                                <span class="mb-1 block font-semibold uppercase tracking-wider text-gray-500">Enlace para subir el DNI</span>
                                <code class="block rounded bg-[#f4f1ea] p-2 text-[11px] text-[#192522]">{{ route('guest.form', $reservation->guest_token) }}</code>
                                <div class="mt-2 flex flex-wrap gap-2">
                                    <button type="button" class="bg-[#192522] px-3 py-2 text-[10px] uppercase tracking-wider text-white" data-copy-link="{{ route('guest.form', $reservation->guest_token) }}">Copiar enlace</button>
                                    <a class="bg-[#dfe6dc] px-3 py-2 text-[10px] uppercase tracking-wider text-[#192522]" href="{{ route('guest.form', $reservation->guest_token) }}" target="_blank">Abrir formulario</a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="py-8 text-gray-500">Aún no hay reservas.</p>
                    @endforelse
                </div>
            </section>

            <!-- Sección de Documentos DNI Ordenados por Fecha de Entrada -->
            <section class="bg-white p-6 shadow-sm">
                <div class="mb-5 flex items-center justify-between">
                    <div>
                        <h3 class="font-serif text-2xl">Documentos DNI de huéspedes</h3>
                        <p class="mt-1 text-sm text-gray-500">Ordenados por fecha de entrada. Las imágenes se mantienen privadas.</p>
                    </div>
                    <span class="text-xs uppercase tracking-wider text-gray-500">
                        {{ $reservations->sum(fn ($reservation) => $reservation->guests->count()) }} huéspedes
                    </span>
                </div>
                <div class="divide-y divide-gray-200">
                    @forelse ($reservations->filter(fn ($reservation) => $reservation->guests->isNotEmpty())->sortBy(fn ($res) => $res->check_in) as $reservation)
                        @foreach ($reservation->guests as $guest)
                            <div class="grid grid-cols-1 items-center gap-4 py-5 md:grid-cols-[1.2fr_1fr_1.2fr_1fr]">
                                <div><strong class="block">{{ $guest->full_name }}</strong><span class="text-xs text-gray-500">Huésped {{ $guest->guest_number }} · {{ $guest->email }}</span></div>
                                <div><span class="block font-mono text-sm">Entrada {{ optional($reservation->check_in)->format('d/m/Y') }}</span><span class="text-xs text-gray-500">DNI: {{ $guest->dni }}</span></div>
                                <div class="flex flex-wrap gap-2">@if ($guest->dni_photo_front_path || $guest->dni_photo_path)<a class="bg-[#dfe6dc] px-3 py-2 text-xs uppercase tracking-wider hover:bg-[#c9d4c5]" href="{{ route('admin.guests.dni', ['guest' => $guest, 'side' => 'front']) }}" target="_blank">Ver delantero</a>@else<span class="text-xs text-gray-400">Delantera pendiente</span>@endif @if ($guest->dni_photo_back_path)<a class="bg-[#dfe6dc] px-3 py-2 text-xs uppercase tracking-wider hover:bg-[#c9d4c5]" href="{{ route('admin.guests.dni', ['guest' => $guest, 'side' => 'back']) }}" target="_blank">Ver trasero</a>@else<span class="text-xs text-gray-400">Trasera pendiente</span>@endif</div>
                                @if ($loop->first)<div class="break-all text-xs"><span class="mb-1 block font-semibold uppercase tracking-wider text-gray-500">Enlace para todas las personas</span><code class="block rounded bg-[#f4f1ea] p-2 text-[11px] text-[#192522]">{{ route('guest.form', $reservation->guest_token) }}</code><div class="mt-2 flex flex-wrap gap-2"><button type="button" class="bg-[#192522] px-3 py-2 text-[10px] uppercase tracking-wider text-white" data-copy-link="{{ route('guest.form', $reservation->guest_token) }}">Copiar enlace</button><a class="bg-[#dfe6dc] px-3 py-2 text-[10px] uppercase tracking-wider text-[#192522]" href="{{ route('guest.form', $reservation->guest_token) }}" target="_blank">Abrir formulario</a></div></div>@else<div class="text-xs text-gray-400">Mismo enlace de reserva</div>@endif
                            </div>
                        @endforeach
                    @empty
                        <p class="py-8 text-gray-500">Todavía no hay huéspedes con datos enviados.</p>
                    @endforelse
                </div>
            </section>

        </div>
    </div>
</x-app-layout>
