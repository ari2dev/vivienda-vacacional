<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="Villa privada con espectaculares vistas en el Balcón de Telde, Las Palmas. Jacuzzi exterior, tranquilidad absoluta y atardeceres únicos.">
        <title>Villa con espectaculares vistas | Balcón de Telde, Gran Canaria</title>
        <link rel="icon" type="image/svg+xml" href="{{ asset('villa-mark.svg') }}">
        <link rel="apple-touch-icon" href="{{ asset('villa-mark.svg') }}">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            /* Reset y prevención de desbordamiento horizontal en móviles */
            *, *::before, *::after {
                box-sizing: border-box;
            }
            body {
                overflow-x: hidden;
                margin: 0;
                padding: 0;
            }

            /* Ajustes estéticos y funcionales sutiles para un acabado artesanal y natural */
            .hero-image.image-frame {
                aspect-ratio: 1 / 1;
                max-width: 520px;
                width: 100%;
                margin: 0 auto;
                overflow: hidden;
                border-radius: 20px;
            }
            .hero-image.image-frame img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }
            .gallery-preview-grid {
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
                gap: 1.5rem;
            }
            .gallery-preview-grid figure {
                margin: 0;
                border-radius: 14px;
                overflow: hidden;
                background: #f1f5f9;
                box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
                transition: transform 0.3s ease, box-shadow 0.3s ease;
            }
            .gallery-preview-grid figure:hover {
                transform: translateY(-4px);
                box-shadow: 0 15px 30px -5px rgba(0, 0, 0, 0.1);
            }
            .gallery-preview-grid img {
                width: 100%;
                height: 240px;
                object-fit: cover;
                display: block;
            }
            .gallery-preview-grid figcaption {
                padding: 0.8rem 1rem;
                font-size: 0.85rem;
                color: #475569;
                background: #fff;
            }
            .gallery-more-container {
                text-align: center;
                margin-top: 3rem;
            }
            .btn-gallery-more {
                display: inline-flex;
                align-items: center;
                gap: 0.5rem;
                background: #0f172a;
                color: #fff;
                padding: 0.9rem 2rem;
                border-radius: 50px;
                font-weight: 500;
                text-decoration: none;
                transition: background 0.2s ease, transform 0.2s ease;
            }
            .btn-gallery-more:hover {
                background: #1e293b;
                transform: scale(1.02);
            }

            /* ==========================================
               ESTILOS RESPONSIVOS ESPECÍFICOS PARA MÓVIL
               ========================================== */
            @media (max-width: 768px) {
                /* Cabecera adaptada */
                .site-header {
                    flex-direction: column;
                    gap: 1rem;
                    padding: 1rem !important;
                    text-align: center;
                }
                .main-nav {
                    display: flex;
                    flex-wrap: wrap;
                    justify-content: center;
                    gap: 0.75rem;
                    font-size: 0.9rem;
                }
                .header-actions {
                    display: flex;
                    flex-wrap: wrap;
                    justify-content: center;
                    gap: 1rem;
                }

                /* Secciones generales y contenedores */
                .section-shell,
                section[style*="padding"] {
                    padding-left: 1.25rem !important;
                    padding-right: 1.25rem !important;
                    margin-left: 1rem !important;
                    margin-right: 1rem !important;
                }

                /* Cuadrículas que pasan a 1 sola columna en pantallas pequeñas */
                .gallery-preview-grid,
                .availability-grid,
                div[style*="grid-template-columns"] {
                    grid-template-columns: 1fr !important;
                }

                /* Textos y títulos hero más proporcionados */
                .hero h1 {
                    font-size: 2.5rem !important;
                    line-height: 1.1;
                }

                /* Modales adaptados al ancho de la pantalla móvil */
                #admin-modal div {
                    width: 90vw !important;
                    max-width: 320px;
                }
            }
        </style>
    </head>
    <body>
        <header class="site-header" style="display: flex; justify-content: space-between; align-items: center; padding: 1.5rem 2rem;">
            <a class="wordmark" href="#inicio" aria-label="Villa con espectaculares vistas, inicio"><span>VV</span> Balcón de Telde</a>
            <nav class="main-nav" aria-label="Navegacion principal">
                <a href="#casa">La villa</a>
                <a href="#comodidades">Comodidades</a>
                <a href="#galeria">Galería</a>
                <a href="#entorno">Ubicación</a>
                <a href="#faq">FAQ</a>
                <a href="#disponibilidad">Disponibilidad</a>
            </nav>
            <div class="header-actions">
                <button type="button" class="admin-link" onclick="document.getElementById('admin-modal').showModal()" style="background:none; border:none; cursor:pointer; font:inherit;">
                    Panel admin <span aria-hidden="true">↗</span>
                </button>
                <a class="header-action" href="#disponibilidad">Reservar fechas <span aria-hidden="true">↗</span></a>
            </div>
        </header>

        <main>
            <!-- Hero con Slider de imágenes cuadrado -->
            <section class="hero" id="inicio">
                <div class="hero-copy">
                    <p class="eyebrow">Balcón de Telde, Las Palmas · Estancia Privada</p>
                    <h1>El horizonte<br><em>es tuyo.</em></h1>
                    <p class="hero-intro">Una vivienda vacacional exclusiva situada en el Balcón de Telde, pensada para disfrutar de unas vistas despejadas inigualables, desconexión y paz en Gran Canaria.</p>
                    <div style="display: flex; gap: 1rem; align-items: center; flex-wrap: wrap; margin-top: 1.5rem;">
                        <a class="button button-dark" href="#disponibilidad">Ver calendario y precios <span aria-hidden="true">↓</span></a>
                    </div>
                    <div class="hero-note" style="margin-top: 2rem;"><span class="note-line"></span><span>Vistas panorámicas garantizadas desde toda la estancia</span></div>
                </div>

                <div class="hero-image image-frame hero-slider" data-gallery-slider>
                    <div class="slider-track" data-slider-track>
                        @forelse ($galleryImages as $image)
                            @php
                                $imageUrl = Str::startsWith($image, ['http://', 'https://', 'storage/']) ? asset($image) : asset('storage/' . $image);
                            @endphp
                            <img src="{{ $imageUrl }}" alt="Villa con espectaculares vistas en Balcón de Telde" fetchpriority="high">
                        @empty
                            <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100%; background: #f1f5f9; color: #64748b; padding: 2rem; text-align: center;">
                                <span style="font-size: 3rem; margin-bottom: 1rem;">📸</span>
                                <h3 style="font-size: 1.2rem; margin-bottom: 0.5rem; color: #0f172a;">Imágenes en proceso de carga</h3>
                                <p style="font-size: 0.9rem;">Accede al panel de administración para subir las fotografías oficiales de la villa.</p>
                            </div>
                        @endforelse
                    </div>
                    @if(count($galleryImages) > 0)
                        <button class="slider-arrow slider-prev" type="button" data-slider-prev aria-label="Foto anterior">←</button>
                        <button class="slider-arrow slider-next" type="button" data-slider-next aria-label="Foto siguiente">→</button>
                    @endif
                    <div class="image-caption">
                        <span data-slider-count>01 / {{ max(1, count($galleryImages)) }}</span>
                        <span>Balcón de Telde · Vistas abiertas</span>
                    </div>
                </div>
                <div class="hero-stamp" aria-hidden="true">GRAN CANARIA<br><strong>✳</strong><br>PRIVATE VILLA</div>
            </section>

            <!-- Sección de información y Estadísticas -->
            <section class="intro section-shell" id="casa">
                <div class="section-kicker">01 <span>El espacio</span></div>
                <div class="intro-grid">
                    <h2>Diseñada para<br><em>el descanso.</em></h2>
                    <div class="intro-text">
                        <p>Ubicada en una de las zonas residenciales más tranquilas y valoradas de Telde, nuestra villa ofrece estancias amplias, luz natural durante todo el tiempo y un espacio exterior privado donde el protagonista absoluto es el horizonte de Gran Canaria.</p>
                        <a class="text-link" href="#galeria">Ver galería de la casa <span>↗</span></a>
                    </div>
                </div>
                <div class="stats" style="margin-top: 3rem;">
                    <div><strong>Huéspedes</strong><span>Capacidad ideal</span></div>
                    <div><strong>Jacuzzi</strong><span>Exterior privado</span></div>
                    <div><strong>Terraza</strong><span>Solárium y vistas</span></div>
                    <div><strong>Wi-Fi</strong><span>Alta velocidad</span></div>
                </div>
            </section>

            <!-- Sección de Comodidades Reales -->
            <section class="section-shell" id="comodidades" style="padding: 4rem 2rem; background: #f8fafc; border-radius: 16px; margin: 2rem auto; max-width: 1200px;">
                <div class="section-kicker">02 <span>Confort y equipamiento</span></div>
                <div class="gallery-heading" style="margin-bottom: 3rem;">
                    <h2>Todo lo necesario<br><em>como en casa.</em></h2>
                    <p>Equipamiento completo para garantizar una estancia cómoda, sin sorpresas y enfocada en el relax.</p>
                </div>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 2rem;">
                    <div style="background: white; padding: 2rem; border-radius: 12px; box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.05);">
                        <span style="font-size: 2rem; display: block; margin-bottom: 1rem;">🛁</span>
                        <h3 style="font-size: 1.25rem; margin-bottom: 0.5rem; font-weight: bold;">Jacuzzi Exterior</h3>
                        <p style="color: #64748b; font-size: 0.95rem; line-height: 1.5;">Zona de baño exterior privada para relajarte al aire libre disfrutando del clima privilegiado de la isla.</p>
                    </div>
                    <div style="background: white; padding: 2rem; border-radius: 12px; box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.05);">
                        <span style="font-size: 2rem; display: block; margin-bottom: 1rem;">🌅</span>
                        <h3 style="font-size: 1.25rem; margin-bottom: 0.5rem; font-weight: bold;">Terraza & Chill Out</h3>
                        <p style="color: #64748b; font-size: 0.95rem; line-height: 1.5;">Espacio exterior equipado con mobiliario de terraza para desayunar al sol o contemplar el atardecer.</p>
                    </div>
                    <div style="background: white; padding: 2rem; border-radius: 12px; box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.05);">
                        <span style="font-size: 2rem; display: block; margin-bottom: 1rem;">🍳</span>
                        <h3 style="font-size: 1.25rem; margin-bottom: 0.5rem; font-weight: bold;">Cocina Equipada</h3>
                        <p style="color: #64748b; font-size: 0.95rem; line-height: 1.5;">Electrodomésticos modernos, menaje completo, cafetera y todo lo necesario si prefieres cocinar.</p>
                    </div>
                </div>
            </section>

            <!-- Galería optimizada -->
            <section class="gallery section-shell" id="galeria">
                <div class="section-kicker">03 <span>Galería de imágenes</span></div>
                <div class="gallery-heading">
                    <h2>Cada rincón,<br><em>en detalle.</em></h2>
                    <p>Explora una selección de las fotografías reales de la villa, sus interiores y vistas desde el Balcón de Telde.</p>
                </div>

                <div class="gallery-preview-grid">
                    @forelse ($galleryImages->take(6) as $index => $image)
                        @php
                            $imageUrl = Str::startsWith($image, ['http://', 'https://', 'storage/']) ? asset($image) : asset('storage/' . $image);
                        @endphp
                        <figure>
                            <img src="{{ $imageUrl }}" alt="Villa con espectaculares vistas, fotografía {{ $index + 1 }}" loading="lazy">
                            <figcaption>Balcón de Telde · Estancia {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</figcaption>
                        </figure>
                    @empty
                        <div style="grid-column: 1 / -1; text-align: center; padding: 4rem; background: #fff; border: 2px dashed #cbd5e1; border-radius: 12px;">
                            <p style="color: #64748b; font-size: 1.1rem; margin-bottom: 1rem;">No hay imágenes cargadas en este momento.</p>
                            <p style="color: #94a3b8; font-size: 0.9rem;">Inicia sesión en el panel de administración para subir las fotos de tu vivienda vacacional.</p>
                        </div>
                    @endforelse
                </div>

                @if(count($galleryImages) > 6)
                    <div class="gallery-more-container">
                        <a href="{{ route('guest.form', ['token' => 'galeria-completa']) }}" target="_blank" rel="noopener" class="btn-gallery-more">
                            Ver más fotos de la villa ({{ count($galleryImages) }} en total) <span>↗</span>
                        </a>
                    </div>
                @endif

                <div class="amenities" style="margin-top: 3rem;">
                    <span>Jacuzzi exterior</span>
                    <span>Vistas panorámicas</span>
                    <span>Wi-Fi fibra</span>
                    <span>Zona tranquila</span>
                    <span>Parking fácil</span>
                </div>
            </section>

            <!-- Sección de Ubicación Real -->
            <section class="section-shell" id="entorno" style="padding: 4rem 0;">
                <div class="section-kicker">04 <span>Ubicación</span></div>
                <div class="gallery-heading">
                    <h2>Situada en el<br><em>Balcón de Telde.</em></h2>
                    <p>Un enclave estratégico en Gran Canaria que combina la paz residencial con la cercanía a la costa y puntos de interés.</p>
                </div>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem; margin-top: 2rem;">
                    <div style="border-left: 3px solid #0f172a; padding-left: 1.5rem;">
                        <h4 style="font-size: 1.1rem; font-weight: bold; margin-bottom: 0.5rem;">Tranquilidad Residencial</h4>
                        <p style="color: #64748b; font-size: 0.95rem;">Una zona elevada muy silenciosa, perfecta para descansar sin ruidos molestos y con excelente temperatura.</p>
                    </div>
                    <div style="border-left: 3px solid #0f172a; padding-left: 1.5rem;">
                        <h4 style="font-size: 1.1rem; font-weight: bold; margin-bottom: 0.5rem;">Cercanía a Playas y Servicios</h4>
                        <p style="color: #64748b; font-size: 0.95rem;">A pocos minutos en coche de las playas de Telde, zonas comerciales y restaurantes de producto local.</p>
                    </div>
                    <div style="border-left: 3px solid #0f172a; padding-left: 1.5rem;">
                        <h4 style="font-size: 1.1rem; font-weight: bold; margin-bottom: 0.5rem;">Conexión con la Isla</h4>
                        <p style="color: #64748b; font-size: 0.95rem;">Acceso rápido a la autopista para desplazarse cómodamente hacia Las Palmas, el sur o el aeropuerto.</p>
                    </div>
                </div>
            </section>

            <!-- Sección de Entorno, Turismo y Gastronomía en Telde -->
            <section class="section-shell" id="descubre-telde" style="padding: 4rem 2rem; background: #ffffff; border-radius: 16px; margin: 2rem auto; max-width: 1200px;">
                <div class="section-kicker">05 <span>Explora la zona</span></div>
                <div class="gallery-heading" style="margin-bottom: 3rem;">
                    <h2>Qué ver y dónde comer<br><em>en Telde y alrededores.</em></h2>
                    <p>Descubre los rincones con historia, las mejores costas de la zona y los restaurantes tradicionales recomendados para nuestros huéspedes.</p>
                </div>

                <!-- Subsección: Sitios Turísticos -->
                <div style="margin-bottom: 3.5rem;">
                    <h3 style="font-size: 1.5rem; font-weight: bold; margin-bottom: 1.5rem; color: #0f172a; display: flex; align-items: center; gap: 0.5rem;">
                        <span>📍</span> Sitios de interés turístico
                    </h3>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem;">
                        <div style="background: #f8fafc; padding: 1.5rem; border-radius: 12px; border: 1px solid #e2e8f0;">
                            <h4 style="font-size: 1.15rem; font-weight: bold; margin-bottom: 0.5rem; color: #0f172a;">Basílica de San Juan Bautista</h4>
                            <p style="color: #64748b; font-size: 0.9rem; line-height: 1.5;">Joyas arquitectónicas e históricas en el núcleo fundacional, famosa por su portada gótica y el Cristo de Telde.</p>
                        </div>
                        <div style="background: #f8fafc; padding: 1.5rem; border-radius: 12px; border: 1px solid #e2e8f0;">
                            <h4 style="font-size: 1.15rem; font-weight: bold; margin-bottom: 0.5rem; color: #0f172a;">Plaza de San Francisco</h4>
                            <p style="color: #64748b; font-size: 0.9rem; line-height: 1.5;">Paseo obligado por calles empedradas de carácter colonial que albergan la Iglesia y Convento de San Francisco y el mirador.</p>
                        </div>
                        <div style="background: #f8fafc; padding: 1.5rem; border-radius: 12px; border: 1px solid #e2e8f0;">
                            <h4 style="font-size: 1.15rem; font-weight: bold; margin-bottom: 0.5rem; color: #0f172a;">Playa de Melenara</h4>
                            <p style="color: #64748b; font-size: 0.9rem; line-height: 1.5;">Costa marinera de arena fina y ambiente familiar, perfecta para disfrutar del mar y de la gastronomía local a pocos minutos.</p>
                        </div>
                        <div style="background: #f8fafc; padding: 1.5rem; border-radius: 12px; border: 1px solid #e2e8f0;">
                            <h4 style="font-size: 1.15rem; font-weight: bold; margin-bottom: 0.5rem; color: #0f172a;">Playa de Salinetas & Tufia</h4>
                            <p style="color: #64748b; font-size: 0.9rem; line-height: 1.5;">Calas y playas costeras encantadoras, destacando el singular y pintoresco barrio marinero troglodita de Tufia.</p>
                        </div>
                    </div>
                </div>

                <!-- Subsección: Restaurantes Recomendados -->
                <div>
                    <h3 style="font-size: 1.5rem; font-weight: bold; margin-bottom: 1.5rem; color: #0f172a; display: flex; align-items: center; gap: 0.5rem;">
                        <span>🍴</span> Restaurantes recomendados en Telde
                    </h3>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem;">
                        <div style="background: #f8fafc; padding: 1.5rem; border-radius: 12px; border: 1px solid #e2e8f0;">
                            <h4 style="font-size: 1.15rem; font-weight: bold; margin-bottom: 0.5rem; color: #0f172a;">Restaurante Pizzería Venecia</h4>
                            <p style="color: #64748b; font-size: 0.85rem; margin-bottom: 0.5rem;">📍 C. Luis Morote, 39, Taliarte</p>
                            <p style="color: #64748b; font-size: 0.9rem; line-height: 1.5;">Ambiente costero en Taliarte ideal para disfrutar de pizzas, platos generosos y vistas directas al mar.</p>
                        </div>
                        <div style="background: #f8fafc; padding: 1.5rem; border-radius: 12px; border: 1px solid #e2e8f0;">
                            <h4 style="font-size: 1.15rem; font-weight: bold; margin-bottom: 0.5rem; color: #0f172a;">Restaurante La Rubia</h4>
                            <p style="color: #64748b; font-size: 0.85rem; margin-bottom: 0.5rem;">📍 C. Luis Morote, 47, Playa de Melenara</p>
                            <p style="color: #64748b; font-size: 0.9rem; line-height: 1.5;">Clásico referente de la zona desde hace décadas, especializado en exquisitos pescados frescos y mariscos de la costa.</p>
                        </div>
                        <div style="background: #f8fafc; padding: 1.5rem; border-radius: 12px; border: 1px solid #e2e8f0;">
                            <h4 style="font-size: 1.15rem; font-weight: bold; margin-bottom: 0.5rem; color: #0f172a;">ADDIO MARE Telde</h4>
                            <p style="color: #64748b; font-size: 0.85rem; margin-bottom: 0.5rem;">📍 C. Diego Ramos Galván, 11</p>
                            <p style="color: #64748b; font-size: 0.9rem; line-height: 1.5;">Restaurante italiano con un toque creativo, excelente carnes a la brasa, pastas y pizzas artesanales muy valoradas.</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Sección de Preguntas Frecuentes (FAQ) -->
            <section class="section-shell" id="faq" style="padding: 3rem 0; border-top: 1px solid #e2e8f0;">
                <div class="section-kicker">05 <span>Información útil</span></div>
                <div class="gallery-heading" style="margin-bottom: 2rem;">
                    <h2>Preguntas<br><em>frecuentes.</em></h2>
                </div>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
                    <div>
                        <h4 style="font-size: 1.05rem; font-weight: bold; margin-bottom: 0.4rem; color: #0f172a;">¿Cómo se realiza el check-in?</h4>
                        <p style="color: #64748b; font-size: 0.9rem; line-height: 1.5;">Disponemos de sistema flexible para facilitar tu llegada con total comodidad tras tu vuelo a Gran Canaria.</p>
                    </div>
                    <div>
                        <h4 style="font-size: 1.05rem; font-weight: bold; margin-bottom: 0.4rem; color: #0f172a;">¿El jacuzzi es privado?</h4>
                        <p style="color: #64748b; font-size: 0.9rem; line-height: 1.5;">Sí, el jacuzzi exterior es de uso exclusivo para los huéspedes de la villa durante toda la estancia.</p>
                    </div>
                    <div>
                        <h4 style="font-size: 1.05rem; font-weight: bold; margin-bottom: 0.4rem; color: #0f172a;">¿Es necesario coche?</h4>
                        <p style="color: #64748b; font-size: 0.9rem; line-height: 1.5;">Recomendamos alquilar vehículo para moverte con total libertad por la isla y descubrir los alrededores de Telde.</p>
                    </div>
                </div>
            </section>

            <!-- Sección de disponibilidad -->
            <section class="availability" id="disponibilidad">
                <div class="section-shell availability-grid">
                    <div>
                        <div class="section-kicker light">06 <span>Reserva</span></div>
                        <h2>Consulta la<br><em>disponibilidad.</em></h2>
                        <p>Verifica las fechas libres en tiempo real y planifica tu escapada al Balcón de Telde.</p>
                        <div class="legend" style="margin-top: 1.5rem;">
                            <span><i class="available-dot"></i> Disponible</span>
                            <span><i class="booked-dot"></i> Reservado</span>
                        </div>
                    </div>
                    <div class="calendar-card" data-calendar data-booked='@json($bookedDates ?? [])'>
                        <div class="calendar-top">
                            <button type="button" data-prev aria-label="Mes anterior">←</button>
                            <h3 data-month>Septiembre 2026</h3>
                            <button type="button" data-next aria-label="Mes siguiente">→</button>
                        </div>
                        <div class="weekdays">
                            <span>lu</span><span>ma</span><span>mi</span><span>ju</span><span>vi</span><span>sa</span><span>do</span>
                        </div>
                        <div class="calendar-days" data-days></div>
                        <p class="calendar-hint">Selecciona tus fechas y envía una solicitud</p>
                        @if (session('status'))<p class="reservation-feedback">{{ session('status') }}</p>@endif
                        @if ($errors->any())<p class="reservation-feedback reservation-error">{{ $errors->first() }}</p>@endif
                        <form method="POST" action="{{ route('reservation.request') }}" class="reservation-form">
                            @csrf
                            <input name="guest_name" type="text" placeholder="Tu nombre" value="{{ old('guest_name') }}" required>
                            <input name="guest_email" type="email" placeholder="Tu email" value="{{ old('guest_email') }}" required>
                            <div class="reservation-dates"><label>Entrada<input name="check_in" type="date" value="{{ old('check_in') }}" required></label><label>Salida<input name="check_out" type="date" value="{{ old('check_out') }}" required></label></div>
                            <input name="guests_count" type="number" min="1" max="8" value="{{ old('guests_count', 2) }}" placeholder="Huéspedes" required>
                            <textarea name="notes" rows="2" placeholder="Mensaje opcional">{{ old('notes') }}</textarea>
                            <button class="button button-light" type="submit">Solicitar estas fechas <span aria-hidden="true">↗</span></button>
                        </form>
                    </div>
                </div>
            </section>
        </main>

        <!-- Modal de Acceso de Administrador integrado -->
        <dialog id="admin-modal" style="padding: 0; border: none; border-radius: 12px; box-shadow: 0 20px 25px -5px rgb(0 0 0 / 0.1);">
            <div style="padding: 2rem; width: 320px; font-family: inherit;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                    <h3 style="margin: 0; font-size: 1.25rem; font-weight: bold;">Acceso Administrador</h3>
                    <button type="button" onclick="document.getElementById('admin-modal').close()" style="background:none; border:none; font-size: 1.25rem; cursor:pointer;">&times;</button>
                </div>
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div style="margin-bottom: 1rem;">
                        <label style="display: block; font-size: 0.875rem; margin-bottom: 0.25rem;">Usuario / Email</label>
                        <input type="email" name="email" required style="width: 100%; padding: 0.5rem; border: 1px solid #cbd5e1; border-radius: 6px;" value="ariadnayselena23@gmail.com">
                    </div>
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; font-size: 0.875rem; margin-bottom: 0.25rem;">Contraseña</label>
                        <input type="password" name="password" required style="width: 100%; padding: 0.5rem; border: 1px solid #cbd5e1; border-radius: 6px;" placeholder="••••••••">
                    </div>
                    <button type="submit" style="width: 100%; background: #0f172a; color: white; padding: 0.75rem; border: none; border-radius: 6px; font-weight: 600; cursor: pointer;">Entrar al Panel</button>
                </form>
            </div>
        </dialog>

        <footer class="site-footer">
            <a class="wordmark" href="#inicio"><span>VV</span> Balcón de Telde, Gran Canaria</a>
            <p>Una casa para mirar lejos.</p>
            <a href="mailto:ariadnayselena23@gmail.com">ariadnayselena23@gmail.com</a>
            <small>© 2026 Villa con espectaculares vistas. Todos los derechos reservados.</small>
        </footer>
    </body>
</html>
