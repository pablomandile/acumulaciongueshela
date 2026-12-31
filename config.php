<?php
// Ajustes del contador. Cambiá estos valores y recargá la página.
// Si existe config.local.php (no se versiona), sus valores pisan a estos: sirve
// para que en el servidor la base viva fuera de la carpeta pública.
$config = [
    'titulo'   => 'Acumulación del mantra de Gueshela',
    // Frase destacada que va entre el título y el mantra. Dejala vacía ('') para no mostrarla.
    'destacado' => 'La Sangha de Perú te agradece, Gueshela, estos 50 años de bondad, haciéndote una ofrenda llena de amor de 100.000 mantras ❤️',

    // Imagen entre la frase destacada y el recuadro del mantra. Vacía ('') no se muestra.
    'imagen'     => 'imagenes/gueshela.jpg',
    'imagen_alt' => 'Gueshe Kelsang Gyatso Rimpoche sonriendo frente a un micrófono, con la cita: «Desarrollar compasión y sabiduría y ayudar a los necesitados cuando sea posible, es el verdadero significado de la vida».',

    'mantra'   => 'OM AH GURU VAJRADHARA KALPABHADRA SAMUDRA SHRIBHADRA SARVA SIDHI HUM HUM',

    // Significado del mantra: se muestra arriba del mantra, más chico. Cada salto de línea se respeta.
    // Dejalo vacío ('') para no mostrarlo.
    'significado' => "¡Oh, Guru Vajradhara, Kalpabhadra\n"
                   . "Samudra Shribhadra, Kelsang Gyatso Gloria Excelente!\n"
                   . "Sarva Sidhi Hum, por favor,\n"
                   . "concédeme todos los logros, en particular el estado de la Unión de Heruka.",

    // Frase de transición entre el significado y el mantra. Vacía ('') no se muestra.
    'antes_del_mantra' => 'Nos concentramos en el significado de esta súplica y recitamos con fe el siguiente mantra tantas veces como deseemos.',
    'dedicatoria' => 'Que por este mérito todos los seres alcancen la felicidad y sus causas, y se liberen del sufrimiento y sus causas.',

    // Dorso de la tarjeta del total: se ve al tocarla (no hay ningún botón que lo anuncie).
    // Un elemento por párrafo.
    'cita' => [
        'Deseamos convertirnos en un ser como él. "Sarva Sidhi" significa "todos los logros", especialmente le pedimos "el estado de la Unión de Heruka". El "estado de la unión" es la iluminación.',
        'Mientras recitamos el mantra, nos conectamos con fe con nuestro Guía Espiritual, recordamos el significado del mantra y le rogamos por sus bendiciones, que son como un gancho compasivo. Al generar el anillo de la fe en nuestro corazón, el gancho nos llevará adonde queremos. De esta manera profundizamos nuestra conexión con nuestro Guía Espiritual.',
    ],
    // Si es una cita textual, obra y autor se muestran debajo. Vacíos ('') no se muestran.
    'cita_obra'  => '',
    'cita_autor' => '',

    // Meta de la acumulación (se muestra el anillo de progreso hacia este número).
    'meta' => 100000,

    // Máximo que se puede sumar de una sola vez (evita errores de tipeo como 1080000).
    'max_por_ofrenda' => 50000,

    // Durante cuántos minutos alguien puede deshacer lo que sumó desde su dispositivo.
    'minutos_para_deshacer' => 30,

    // Cuántas ofrendas puede hacer un mismo dispositivo/IP cada 10 minutos.
    'limite_cada_10_min' => 20,

    'zona_horaria' => 'America/Argentina/Buenos_Aires',

    // Dónde se guarda la base SQLite. La carpeta data/ está bloqueada con .htaccess.
    'db' => __DIR__ . '/data/mantras.sqlite',
];

$local = __DIR__ . '/config.local.php';
return is_file($local) ? array_replace($config, require $local) : $config;
