<?php

/*
|--------------------------------------------------------------------------
| Contenido de la portada de La Cabaña
|--------------------------------------------------------------------------
|
| Textos y fotos que se muestran en la web. Para cambiar una novedad basta
| con editar esta lista: "foto" es el nombre del archivo en public/images.
|
*/

return [

    /* Dirección publicada, por ejemplo 'https://la-cabana.netlify.app'. Hace que se vea la foto al compartir el enlace. */
    'direccion' => 'https://villagalvan.ariadnagalvan463.workers.dev',

    /* WhatsApp con prefijo de país, por ejemplo '+34 600 000 000'. Sin número no se muestra el botón. */
    'contacto' => [
        'whatsapp' => '+34 667 022 698',
        'email' => 'ariadnayselena23@gmail.com',
    ],

    /* Mientras "foto" sea null se muestra un dibujo. Al tener la foto: 'foto' => 'nombre.jpg'. */
    'noches_minimas' => 2,

    'novedades' => [
        ['titulo' => 'Barbacoa', 'texto' => 'Lista para encender las brasas con la costa delante.', 'dibujo' => 'barbacoa', 'foto' => null],
        ['titulo' => 'Nevera', 'texto' => 'Estrenamos nevera en la cocina, para llenarla nada más llegar.', 'dibujo' => 'nevera', 'foto' => null],
        ['titulo' => 'Aparcamiento', 'texto' => 'Llegas, aparcas y te olvidas del coche.', 'dibujo' => 'aparcamiento', 'foto' => null],
    ],

    /* Segundo exacto en el que empieza cada estancia dentro del vídeo. */
    'recorrido' => [
        ['titulo' => 'Jardín', 'segundo' => 4.5],
        ['titulo' => 'Terraza', 'segundo' => 11.5],
        ['titulo' => 'Interior', 'segundo' => 19],
        ['titulo' => 'Cocina', 'segundo' => 24],
        ['titulo' => 'Dormitorio', 'segundo' => 29.5],
        ['titulo' => 'Ventanas al mar', 'segundo' => 35],
        ['titulo' => 'Baño', 'segundo' => 41.5],
        ['titulo' => 'Barbacoa', 'segundo' => 51],
        ['titulo' => 'Jacuzzi', 'segundo' => 56],
    ],

    'momentos' => [
        ['hora' => 7.5, 'titulo' => 'Despertar con el mar', 'texto' => 'La cama mira a la ventana y la ventana mira al Atlántico. No hace falta levantarse todavía.', 'foto' => 'IMG_2962.jpg'],
        ['hora' => 9.5, 'titulo' => 'Café en la terraza', 'texto' => 'Dos sillas, una mesa y sombra de madera. El desayuno se alarga solo.', 'foto' => 'IMG_2946.jpg'],
        ['hora' => 13, 'titulo' => 'Tumbona y nada más', 'texto' => 'Sol, césped y un libro a medias. Cuando apriete el calor, la ducha está en el jardín.', 'foto' => 'IMG_2995.jpg'],
        ['hora' => 16, 'titulo' => 'Brasas con vistas', 'texto' => 'Pescado de Melenara, la parrilla de ladrillo y toda la costa delante.', 'foto' => 'IMG_2990.jpg'],
        ['hora' => 19.5, 'titulo' => 'Burbujas al caer la tarde', 'texto' => 'El jacuzzi es privado, así que el horario lo pones tú.', 'foto' => 'IMG_3764.jpg'],
        ['hora' => 23, 'titulo' => 'Silencio', 'texto' => 'Una zona elevada y tranquila, una manta y hasta mañana.', 'foto' => 'IMG_2966.jpg'],
    ],

    /* Las fotos que no aparezcan aquí también salen en la galería, al final y sin filtro propio. */
    'galeria' => [
        'IMG_3764.jpg' => ['Exterior', 'Jacuzzi en marcha con el mar detrás'],
        'IMG_2989.jpg' => ['Exterior', 'Tumbonas y jacuzzi en el jardín'],
        'IMG_2940.jpg' => ['Exterior', 'Terraza con techo de madera'],
        'IMG_2976.jpg' => ['Interior', 'Cama con manta mostaza bajo las vigas'],
        'IMG_2970.jpg' => ['Baño', 'Lavabo sobre madera y espejo redondo'],
        'IMG_2990.jpg' => ['Exterior', 'Barbacoa de ladrillo con vistas'],
        'IMG_2962.jpg' => ['Interior', 'La cama frente a la ventana'],
        'IMG_2888.jpg' => ['Interior', 'Cocina y dormitorio en un mismo espacio'],
        'IMG_2988.jpg' => ['Vistas', 'El horizonte desde el jacuzzi'],
        'IMG_2862.jpg' => ['Exterior', 'Terraza junto al jardín'],
        'IMG_2868.jpg' => ['Cocina', 'Fregadero, placa y campana'],
        'IMG_2955.jpg' => ['Vistas', 'La terraza vista desde dentro'],
        'IMG_2995.jpg' => ['Exterior', 'Jardín con dos tumbonas'],
        'IMG_2974.jpg' => ['Baño', 'Ducha con mampara'],
        'IMG_2957.jpg' => ['Interior', 'Barra con taburetes junto a la cama'],
        'IMG_2946.jpg' => ['Exterior', 'Mesa de desayuno en la terraza'],
        'IMG_2969.jpg' => ['Vistas', 'La ventana al mar'],
        'IMG_2870.jpg' => ['Cocina', 'Cocina con encimera de madera'],
        'IMG_2943.jpg' => ['Exterior', 'Jacuzzi entre plantas'],
        'IMG_2966.jpg' => ['Interior', 'Dormitorio y cocina al fondo'],
        'IMG_2928.jpg' => ['Exterior', 'Parrilla de la barbacoa'],
        'IMG_2972.jpg' => ['Baño', 'Baño con vigas de madera'],
        'IMG_2951.jpg' => ['Cocina', 'Detalle de la cocina'],
        'IMG_2992.jpg' => ['Exterior', 'Ducha al aire libre'],
        'IMG_2956.jpg' => ['Interior', 'Suelo en espiga y vigas vistas'],
        'IMG_2926.jpg' => ['Exterior', 'Barbacoa de obra'],
        'IMG_2971.jpg' => ['Baño', 'Baño completo'],
        'IMG_2980.jpg' => ['Interior', 'La cabaña de un vistazo'],
        'IMG_2863.jpg' => ['Exterior', 'La entrada de La Cabaña'],
        'IMG_2935.jpg' => ['Exterior', 'Tumbonas sobre el césped'],
        'IMG_2897.jpg' => ['Vistas', 'Ventanal abierto al paisaje'],
    ],

    'lugares' => [
        ['nombre' => 'Playa de Melenara', 'texto' => 'Arena fina, ambiente marinero y familiar.'],
        ['nombre' => 'Salinetas y Tufia', 'texto' => 'Calas tranquilas y un singular barrio de pescadores.'],
        ['nombre' => 'Basílica de San Juan Bautista', 'texto' => 'La portada gótica y el Cristo de Telde.'],
        ['nombre' => 'Plaza de San Francisco', 'texto' => 'Calles empedradas, convento y mirador.'],
    ],

    'restaurantes' => [
        ['nombre' => 'La Rubia', 'texto' => 'Pescado fresco y marisco de la costa.', 'direccion' => 'C. Luis Morote, 47, Melenara'],
        ['nombre' => 'Pizzería Venecia', 'texto' => 'Pizzas y platos generosos junto al mar.', 'direccion' => 'C. Luis Morote, 39, Taliarte'],
        ['nombre' => 'Addio Mare', 'texto' => 'Italiano creativo, pastas y carnes a la brasa.', 'direccion' => 'C. Diego Ramos Galván, 11'],
    ],

    'preguntas' => [
        ['pregunta' => '¿Para cuántas personas es?', 'respuesta' => 'Para dos personas como máximo.'],
        ['pregunta' => '¿Cuál es la estancia mínima?', 'respuesta' => 'Dos noches.'],
        ['pregunta' => '¿Cómo se realiza el check-in?', 'respuesta' => 'Es flexible, para que llegues con comodidad después de tu vuelo a Gran Canaria.'],
        ['pregunta' => '¿El jacuzzi es privado?', 'respuesta' => 'Sí. Es exterior y de uso exclusivo para quienes se alojan, durante toda la estancia.'],
        ['pregunta' => '¿Hay Wi-Fi y aparcamiento?', 'respuesta' => 'Sí, hay Wi-Fi de fibra y aparcamiento.'],
        ['pregunta' => '¿Es necesario coche?', 'respuesta' => 'Lo recomendamos: tendrás las playas de Telde a pocos minutos y acceso rápido a la autopista.'],
    ],
];
