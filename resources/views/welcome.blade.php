<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <title>La Cabaña | Vivienda vacacional en el Balcón de Telde, Gran Canaria</title>
        <meta name="description" content="Cabaña privada para dos personas con jacuzzi exterior, jardín, barbacoa y ventanas al mar en el Balcón de Telde, Gran Canaria. Mira el recorrido en vídeo y solicita tus fechas.">
        <meta name="theme-color" content="#2b1519">
        <meta property="og:title" content="La Cabaña, Balcón de Telde">
        <meta property="og:description" content="Jacuzzi exterior, jardín, barbacoa y ventanas al mar en Gran Canaria.">
        <meta property="og:type" content="website">
        <meta property="og:image" content="{{ asset('images/web/compartir.jpg') }}">
        <link rel="icon" type="image/svg+xml" href="{{ asset('villa-mark.svg') }}">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700&family=Young+Serif&display=swap" rel="stylesheet">
        <script>document.documentElement.classList.add('js')</script>
        @vite(['resources/css/home.css', 'resources/js/home.js'])
    </head>
    <body>
        <a class="skip" href="#contenido">Saltar al contenido</a>

        <header class="top" data-top>
            <a class="brand" href="#inicio">La Cabaña</a>
            <nav id="menu" class="menu" aria-label="Principal">
                <a href="#novedades">Novedades</a>
                <a href="#recorrido">Recorrido</a>
                <a href="#un-dia">Un día aquí</a>
                <a href="#galeria">Galería</a>
                <a href="#entorno">Entorno</a>
            </nav>
            <a class="btn btn-small" href="#reserva">Reservar</a>
            <button class="burger" type="button" aria-expanded="false" aria-controls="menu" data-burger>Menú</button>
        </header>

        <main id="contenido">
            {{-- Portada: al hacer scroll se atraviesa la ventana de la habitación --}}
            <section class="window" id="inicio" data-window>
                <div class="window-stage">
                    <div class="outside">
                        <x-photo file="IMG_3764.jpg" sizes="100vw" alt="Jacuzzi exterior en marcha, con nubes y el mar al fondo" />
                    </div>
                    <div class="room">
                        <x-photo file="IMG_2969.jpg" sizes="(max-width: 700px) 190vw, 150vw" alt="Habitación en penumbra con una ventana abierta al mar" eager />
                    </div>
                    <div class="shade"></div>
                    <div class="window-title">
                        <h1>La Cabaña</h1>
                        <p>Una escapada para dos con jacuzzi, jardín y ventanas al mar en el Balcón de Telde, Gran Canaria.</p>
                        <span class="hint">Baja y sal por la ventana</span>
                    </div>
                    <div class="window-end">
                        <p class="big">Al otro lado está esto.</p>
                        <div class="row">
                            <a class="btn" href="#reserva">Ver fechas libres</a>
                            <a class="btn btn-ghost" href="#recorrido">Ver el vídeo</a>
                        </div>
                    </div>
                </div>
            </section>

            <section class="news" id="novedades">
                <div class="wrap head">
                    <h2>Novedades en La Cabaña</h2>
                    <p>Tres mejoras para que tu escapada sea más fácil. Las fotos llegarán muy pronto.</p>
                </div>
                <div class="panels" data-panels>
                    @foreach (config('cabana.novedades') as $item)
                        <button type="button" class="panel panel-{{ $item['dibujo'] }}" aria-expanded="{{ $loop->first ? 'true' : 'false' }}">
                            @if ($item['foto'])
                                <x-photo :file="$item['foto']" sizes="(max-width: 800px) 80vw, 60vw" />
                            @else
                                <x-drawing :name="$item['dibujo']" />
                            @endif
                            <span class="panel-text">
                                <strong>{{ $item['titulo'] }}</strong>
                                <span>{{ $item['texto'] }}</span>
                            </span>
                        </button>
                    @endforeach
                </div>
            </section>

            <section class="tour" id="recorrido">
                <div class="wrap tour-grid">
                    <div class="tour-copy">
                        <h2>Entra y date una vuelta</h2>
                        <p>Un minuto de vídeo, estancia por estancia. Toca la que quieras ver y salta directamente a ella.</p>
                        <ol class="chapters" data-chapters>
                            @foreach (config('cabana.recorrido') as $chapter)
                                <li><button type="button" data-time="{{ $chapter['segundo'] }}">{{ $chapter['titulo'] }}</button></li>
                            @endforeach
                        </ol>
                    </div>
                    <div class="screen">
                        <video data-tour playsinline muted loop controls preload="none"
                            poster="{{ asset('images/web/recorrido-poster.webp') }}"
                            src="{{ asset('images/web/recorrido.mp4') }}"
                            aria-label="Recorrido en vídeo por La Cabaña"></video>
                        <button class="sound" type="button" data-sound aria-pressed="false">Activar sonido</button>
                    </div>
                </div>
            </section>

            <section class="day" id="un-dia" data-day>
                <div class="sky" aria-hidden="true">
                    <div class="stars"></div>
                    <div class="sun"></div>
                    <div class="moon"></div>
                    <div class="sea"><i></i></div>
                </div>
                <div class="wrap day-grid">
                    <div class="day-copy">
                        <h2>Un día aquí</h2>
                        <div class="moments">
                            @foreach (config('cabana.momentos') as $moment)
                                <article data-hour="{{ $moment['hora'] }}">
                                    <time>{{ sprintf('%d:%02d', floor($moment['hora']), ($moment['hora'] * 60) % 60) }}</time>
                                    <h3>{{ $moment['titulo'] }}</h3>
                                    <p>{{ $moment['texto'] }}</p>
                                    <x-photo :file="$moment['foto']" sizes="(max-width: 800px) 90vw, 420px" :alt="$moment['titulo']" />
                                </article>
                            @endforeach
                        </div>
                    </div>
                    <div class="dial">
                        <label for="hora">Mueve el sol para cambiar la hora</label>
                        <input id="hora" type="range" min="7" max="23.5" step="0.05" value="7.5">
                    </div>
                </div>
            </section>

            <section class="gallery" id="galeria">
                <div class="wrap head">
                    <h2>Todas las fotos</h2>
                    <div class="filters" role="group" aria-label="Filtrar fotos" data-filters>
                        <button type="button" aria-pressed="true" data-filter="">Todas</button>
                        @foreach ($galleryPhotos->pluck('category')->unique()->reject(fn ($category) => $category === 'Otras') as $category)
                            <button type="button" aria-pressed="false" data-filter="{{ $category }}">{{ $category }}</button>
                        @endforeach
                    </div>
                </div>
                <div class="wrap photos" data-photos>
                    @foreach ($galleryPhotos as $photo)
                        <button type="button" data-category="{{ $photo['category'] }}" aria-label="Ampliar: {{ $photo['caption'] }}">
                            <x-photo :file="$photo['file']" sizes="(max-width: 700px) 46vw, 24vw" :alt="$photo['caption']" />
                        </button>
                    @endforeach
                </div>
                <div class="wrap more"><button type="button" class="btn btn-dark" data-more>Ver las {{ $galleryPhotos->count() }} fotos</button></div>
            </section>

            <section class="around" id="entorno">
                <div class="wrap">
                    <div class="head">
                        <h2>Arriba, la calma. Abajo, la costa.</h2>
                        <p>El Balcón de Telde es una zona residencial elevada y silenciosa, con las playas a pocos minutos en coche.</p>
                    </div>
                    <div class="around-grid">
                        <div>
                            <h3>Para ver</h3>
                            <ul>
                                @foreach (config('cabana.lugares') as $place)
                                    <li>
                                        <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($place['nombre'].', Telde, Gran Canaria') }}" target="_blank" rel="noopener">{{ $place['nombre'] }}</a>
                                        <span>{{ $place['texto'] }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                        <div>
                            <h3>Para comer</h3>
                            <ul>
                                @foreach (config('cabana.restaurantes') as $restaurant)
                                    <li>
                                        <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($restaurant['nombre'].', '.$restaurant['direccion'].', Telde') }}" target="_blank" rel="noopener">{{ $restaurant['nombre'] }}</a>
                                        <span>{{ $restaurant['texto'] }} {{ $restaurant['direccion'] }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="faq">
                            <h3>Antes de venir</h3>
                            @foreach (config('cabana.preguntas') as $question)
                                <details>
                                    <summary>{{ $question['pregunta'] }}</summary>
                                    <p>{{ $question['respuesta'] }}</p>
                                </details>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>

            <section class="booking" id="reserva">
                <div class="wrap">
                    <h2>Elige tus noches</h2>
                    @if (session('status'))
                        <p class="notice" role="status">{{ session('status') }}</p>
                    @endif
                    @if ($errors->any())
                        <p class="notice notice-error" role="alert">{{ $errors->first() }}</p>
                    @endif
                    <div class="booking-grid">
                        <div class="calendar" data-calendar data-booked='@json($bookedDates)'>
                            <div class="cal-nav">
                                <button type="button" data-prev aria-label="Mes anterior">←</button>
                                <button type="button" data-next aria-label="Mes siguiente">→</button>
                            </div>
                            <div class="months" data-months></div>
                            <p class="cal-key"><i></i> Tachado: ya reservado</p>
                        </div>
                        <form method="POST" action="{{ route('reservation.request') }}" class="request" data-request>
                            @csrf
                            <p class="summary" data-summary aria-live="polite">Toca el día de llegada en el calendario.</p>
                            <div class="two">
                                <label>Entrada <input name="check_in" type="date" min="{{ today()->toDateString() }}" value="{{ old('check_in') }}" required></label>
                                <label>Salida <input name="check_out" type="date" min="{{ today()->addDay()->toDateString() }}" value="{{ old('check_out') }}" required></label>
                            </div>
                            <div class="two">
                                <label>Nombre <input name="guest_name" type="text" autocomplete="name" maxlength="120" value="{{ old('guest_name') }}" required></label>
                                <label>Huéspedes <select name="guests_count" required>
                                    <option value="2" @selected(old('guests_count', 2) == 2)>2 personas</option>
                                    <option value="1" @selected(old('guests_count') == 1)>1 persona</option>
                                </select></label>
                            </div>
                            <label>Email <input name="guest_email" type="email" autocomplete="email" maxlength="180" value="{{ old('guest_email') }}" required></label>
                            <label>Mensaje (opcional) <textarea name="notes" rows="3" maxlength="900">{{ old('notes') }}</textarea></label>
                            <button class="btn" type="submit">Solicitar reserva</button>
                            <small>Es una solicitud sin pago. Te responderemos por email.</small>
                        </form>
                    </div>
                </div>
            </section>
        </main>

        <footer>
            <div class="wrap">
                <a class="brand" href="#inicio">La Cabaña</a>
                <p>Balcón de Telde, Gran Canaria<br><a href="mailto:ariadnayselena23@gmail.com">ariadnayselena23@gmail.com</a></p>
                <p>© {{ now()->year }} La Cabaña<br><a href="{{ route('login') }}">Acceso administración</a></p>
            </div>
        </footer>

        <dialog class="lightbox" data-lightbox aria-label="Foto ampliada">
            <img alt="" data-light-image>
            <p data-light-caption></p>
            <button type="button" class="l-close" data-light-close aria-label="Cerrar">×</button>
            <button type="button" class="l-prev" data-light-prev aria-label="Foto anterior">←</button>
            <button type="button" class="l-next" data-light-next aria-label="Foto siguiente">→</button>
        </dialog>
    </body>
</html>
