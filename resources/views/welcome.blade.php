@php
    $email = config('cabana.contacto.email');
    $whatsapp = preg_replace('/\D/', '', (string) config('cabana.contacto.whatsapp'));
@endphp
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <title>La Cabaña | Vivienda vacacional en el Balcón de Telde, Gran Canaria</title>
        <meta name="description" content="Cabaña privada para dos personas con jacuzzi exterior, jardín, barbacoa y ventanas al mar en el Balcón de Telde, Gran Canaria. Mira el recorrido en vídeo y escríbenos con tus fechas.">
        <meta name="theme-color" content="#2b1519">
        <meta property="og:title" content="La Cabaña, Balcón de Telde">
        <meta property="og:description" content="Jacuzzi exterior, jardín, barbacoa y ventanas al mar en Gran Canaria.">
        <meta property="og:type" content="website">
        <meta property="og:image" content="{{ rtrim((string) config('cabana.direccion'), '/') }}/images/web/compartir.jpg">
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
                <a href="#novedades"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m12 3 2.6 6.4L21 12l-6.4 2.6L12 21l-2.6-6.4L3 12l6.4-2.6z"/></svg><span>Novedades</span></a>
                <a href="#recorrido"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="m10 9 5 3-5 3z"/></svg><span>Recorrido</span></a>
                <a href="#un-dia"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 3v2m0 14v2M3 12h2m14 0h2M5.6 5.6 7 7m10 10 1.4 1.4M5.6 18.4 7 17M17 7l1.4-1.4"/></svg><span>Un día aquí</span></a>
                <a href="#galeria"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="3"/><path d="m4 17 5-5 4 4 3-3 4 4"/><circle cx="15.5" cy="8.5" r="1.3"/></svg><span>Galería</span></a>
                <a href="#entorno"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s7-6.2 7-11.5a7 7 0 0 0-14 0C5 14.800 12 21 12 21z"/><circle cx="12" cy="9.500" r="2.400"/></svg><span>Entorno</span></a>
            </nav>
            <a class="btn btn-small" href="#reserva">Reservar</a>
        </header>

        <main id="contenido">
            {{-- Portada: al hacer scroll se atraviesa la ventana de la habitación --}}
            <section class="window" id="inicio" data-window>
                <div class="window-stage">
                    <div class="outside">
                        <x-photo file="IMG_3764.jpg" sizes="(max-width: 800px) 90vh, 100vw" alt="Jacuzzi exterior en marcha, con nubes y el mar al fondo" eager />
                    </div>
                    <div class="shade"></div>
                    <div class="window-title">
                        <h1>La Cabaña</h1>
                        <p>Una escapada para dos con jacuzzi, jardín y ventanas al mar en el Balcón de Telde, Gran Canaria.</p>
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
                    <p>Tres mejoras para que tu escapada sea más fácil.</p>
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
                            src="{{ asset('images/web/recorrido.mp4') }}#t=0.5"
                            aria-label="Recorrido en vídeo por La Cabaña"></video>
                        <div class="bars" data-bars aria-hidden="true"></div>
                        <button class="step step-prev" type="button" data-step="-1" aria-label="Estancia anterior"></button>
                        <button class="step step-next" type="button" data-step="1" aria-label="Estancia siguiente"></button>
                        <div class="screen-controls">
                            <button class="play" type="button" data-play>Reproducir</button>
                            <button class="sound" type="button" data-sound aria-pressed="false">Activar sonido</button>
                        </div>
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
                    <p class="notice" role="status" data-availability>Ahora mismo no podemos mostrar los días ocupados. Escríbenos y te decimos si tus fechas están libres.</p>
                    <div class="booking-grid">
                        <div class="calendar" data-calendar data-min-nights="{{ config('cabana.noches_minimas') }}">
                            <div class="cal-nav">
                                <button type="button" data-prev aria-label="Mes anterior">←</button>
                                <button type="button" data-next aria-label="Mes siguiente">→</button>
                            </div>
                            <div class="months" data-months></div>
                            <p class="cal-key">Estancia mínima: {{ config('cabana.noches_minimas') }} noches.</p>
                            <p class="cal-key" data-key-note hidden>Tachado: no disponible</p>
                        </div>
                        <div class="request" data-request data-email="{{ $email }}" data-whatsapp="{{ $whatsapp }}">
                            <p class="summary" data-summary aria-live="polite">Toca el día de llegada en el calendario.</p>
                            <div class="two">
                                <label>Entrada <input id="entrada" type="date"></label>
                                <label>Salida <input id="salida" type="date"></label>
                            </div>
                            <label>Huéspedes
                                <select id="huespedes">
                                    <option value="2">2 personas</option>
                                    <option value="1">1 persona</option>
                                </select>
                            </label>
                            @if ($whatsapp)
                                <a class="btn" data-contact="whatsapp" href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener">Solicitar por WhatsApp</a>
                            @endif
                            <a @class(['btn', 'btn-light' => $whatsapp]) data-contact="email" href="mailto:{{ $email }}">Solicitar por email</a>
                            <small>Se abre un mensaje con tus fechas ya escritas. Es una solicitud: la reserva no queda hecha hasta que te la confirmemos.</small>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <footer>
            <div class="wrap">
                <a class="brand" href="#inicio">La Cabaña</a>
                <p>Balcón de Telde, Gran Canaria<br>@if ($whatsapp)<a href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener">WhatsApp {{ config('cabana.contacto.whatsapp') }}</a><br>@endif<a href="mailto:{{ $email }}">{{ $email }}</a></p>
                <p>© La Cabaña</p>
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
