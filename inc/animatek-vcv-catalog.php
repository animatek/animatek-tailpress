<?php
/**
 * Catálogo de los módulos de VCV Rack: familia, tamaño, captura, línea corta y con qué
 * van mejor. Lo leen la página de Software, la categoría VCV Rack (/software/vcv-rack/)
 * y las fichas. Los datos largos de cada módulo siguen en animatek_vcv_modules_data();
 * aquí se le añaden los módulos nuevos y las fichas de los que solo enlazaban al manual.
 *
 * Al publicar un módulo nuevo: una línea en animatek_vcv_catalog(), su entrada en
 * animatek_vcv_catalog_modules() y su texto en inglés en animatek_vcv_catalog_en(), y la
 * captura en images/vcv/rack/ (VCV Rack: `Rack -u <dir> -t 2`, ver el README del plugin).
 */

function animatek_vcv_plugin_version(): string {
    return '2.5.11';
}

/** Familias, en el orden en que salen en la categoría. */
function animatek_vcv_families(): array {
    return [
        'seq'   => [
            'es'     => 'Secuenciadores',
            'en'     => 'Sequencers',
            'sub_es' => 'Ritmos, melodías y patrones que se mueven solos.',
            'sub_en' => 'Rhythms, melodies and patterns that move on their own.',
        ],
        'sound' => [
            'es'     => 'Sonido',
            'en'     => 'Sound',
            'sub_es' => 'Una voz acid, una envolvente, un filtro y un mezclador con ducking.',
            'sub_en' => 'An acid voice, an envelope, a filter and a ducking mixer.',
        ],
        'midi'  => [
            'es'     => 'MIDI a CV',
            'en'     => 'MIDI to CV',
            'sub_es' => 'Para tocar Rack desde tus controladores.',
            'sub_en' => 'To play Rack from your controllers.',
        ],
        'panel' => [
            'es'     => 'Paneles',
            'en'     => 'Panels',
            'sub_es' => 'Para rellenar los huecos del rack con algo de vida.',
            'sub_en' => 'To fill the gaps in your rack with a bit of life.',
        ],
    ];
}

/**
 * Los 17 módulos, en orden. Clave => [familia, HP, captura, nombre, línea ES, línea EN, nuevo].
 * La clave es la de animatek_vcv_modules_data().
 */
function animatek_vcv_catalog(): array {
    $rows = [
        'eclipse'       => [ 'seq', 8, 'Eclipse', 'ECLIPSE', 'Dos ritmos euclídeos en un mismo círculo.', 'Two Euclidean rhythms in one circle.', true ],
        'eclipse-pitch' => [ 'seq', 8, 'EclipsePitch', 'ECLIPSE PITCH', 'Notas en una escala para ECLIPSE.', 'Notes in a scale for ECLIPSE.', true ],
        'unit-d'        => [ 'seq', 12, 'UnitDistanceSeq', 'UNIT-D', 'Melodías generativas a partir de una red de puntos.', 'Generative melodies from a network of points.', false ],
        'atek303-seq'   => [ 'seq', 20, 'ATEK303SEQ', 'ATEK303 SEQ', 'Patrones acid de hasta 64 pasos.', 'Acid patterns of up to 64 steps.', false ],
        'uzz-vcv'       => [ 'seq', 58, 'UZZ', 'UZZ', '16 pasos con probabilidad, ratchets y azar.', '16 steps with probability, ratchets and randomness.', false ],
        'uzz-x'         => [ 'seq', 6, 'UzzX', 'UZZ-X', 'Control por CV para el UZZ.', 'CV control for UZZ.', true ],
        'atek303'       => [ 'sound', 12, 'ATEK303', 'ATEK303', 'Voz acid inspirada en la TB-303.', 'Acid voice inspired by the TB-303.', false ],
        'adsrtek'       => [ 'sound', 8, 'AdsrTek', 'ADSRTEK', 'Envolvente con el carácter de un modular de los 90.', 'An envelope with the character of a 90s modular.', false ],
        'filtertek'     => [ 'sound', 8, 'FilterTek', 'FILTERTEK', 'Filtro multimodo de un modular de los 90.', 'Multimode filter from a 90s modular.', false ],
        'cap'           => [ 'sound', 6, 'SideChain', 'CAP', 'Ducking, VCA y low-pass gate.', 'Ducking, VCA and low-pass gate.', false ],
        'bus'           => [ 'sound', 4, 'CapBus', 'BUS', 'Mezclador para una fila de CAP.', 'Mixer for a row of CAPs.', false ],
        'oxi-cv'        => [ 'midi', 8, 'OxiCv', 'ONE', 'MIDI a CV para el Oxi One.', 'MIDI to CV for the Oxi One.', false ],
        'multi'         => [ 'midi', 10, 'OxiCvExp', 'MULTI', 'Ocho canales MIDI separados para ONE.', 'Eight separate MIDI channels for ONE.', false ],
        'fm1-control'   => [ 'midi', 4, 'Fm1Control', 'FM1 CONTROL', 'MIDI a CV para el M-VAVE FM-1.', 'MIDI to CV for the M-VAVE FM-1.', true ],
        'apc40-ctrl'    => [ 'midi', 13, 'Apc40Ctrl', 'APC40 CTRL', 'Los mandos de un APC40 como CV.', 'The knobs of an APC40 as CV.', false ],
        'blank-3'       => [ 'panel', 3, 'Blank3', 'BLANK 3', 'Panel ciego con logos animados.', 'Blank panel with animated logos.', false ],
        'blank-acid'    => [ 'panel', 3, 'BlankAcid', 'BLANK ACID', 'Panel ciego con smileys acid.', 'Blank panel with acid smileys.', true ],
    ];

    $catalog = [];
    foreach ( $rows as $key => [ $family, $hp, $shot, $name, $short_es, $short_en, $new ] ) {
        $catalog[ $key ] = [
            'family'   => $family,
            'hp'       => $hp,
            'shot'     => get_theme_file_uri( 'images/vcv/rack/' . $shot . '.webp' ),
            'name'     => $name,
            'short_es' => $short_es,
            'short_en' => $short_en,
            'new'      => $new,
        ];
    }

    return $catalog;
}

/** Con qué módulo va mejor cada uno: la sección «Va mejor con» de la ficha. */
function animatek_vcv_pairs(): array {
    return [
        'eclipse'       => 'eclipse-pitch',
        'eclipse-pitch' => 'eclipse',
        'atek303'       => 'atek303-seq',
        'atek303-seq'   => 'atek303',
        'cap'           => 'bus',
        'bus'           => 'cap',
        'adsrtek'       => 'filtertek',
        'filtertek'     => 'adsrtek',
        'uzz-x'         => 'uzz-vcv',
        'blank-3'       => 'blank-acid',
        'blank-acid'    => 'blank-3',
        'fm1-control'   => 'atek303',
        'uzz-vcv'       => 'uzz-x',
        'oxi-cv'        => 'multi',
    ];
}

/** Módulos que se ven pegados en la foto de la ficha: el expansor va a la derecha. */
function animatek_vcv_glued( string $key ): array {
    $groups = [
        'eclipse'       => [ 'eclipse', 'eclipse-pitch' ],
        'eclipse-pitch' => [ 'eclipse', 'eclipse-pitch' ],
        'oxi-cv'        => [ 'oxi-cv', 'multi' ],
    ];

    return $groups[ $key ] ?? [ $key ];
}

function animatek_vcv_category_url( bool $is_en ): string {
    return home_url( ( $is_en ? '/software-eng' : '/software' ) . '/vcv-rack/' );
}

/**
 * Lo que se añade a animatek_vcv_modules_data(): los cinco módulos que faltaban y la
 * ficha (con `catalog`) de los seis que solo enlazaban al manual.
 */
function animatek_vcv_catalog_modules(): array {
    $manual = 'https://github.com/animatek/UZZ-VCV-RACK/blob/main/Manuals/';
    $source = 'https://github.com/animatek/UZZ-VCV-RACK';
    $badge  = 'VCV Rack · ' . animatek_vcv_plugin_version();

    return [
        'eclipse' => [
            'title' => 'ECLIPSE',
            'subtitle' => 'Dual Euclidean Sequencer',
            'badge' => $badge . ' · 8 HP',
            'library_url' => 'https://library.vcvrack.com/Animatek/Eclipse',
            'manual_url' => $manual . 'ECLIPSE_Manual_EN.md',
            'manual_url_es' => $manual . 'ECLIPSE_Manual_ES.md',
            'alt' => 'ECLIPSE dual Euclidean sequencer for VCV Rack',
            'intro' => 'Un secuenciador euclídeo doble: dos ritmos dibujados como dos anillos en un mismo círculo. El de fuera sigue el reloj y el de dentro va multiplicado o dividido. Cada anillo tiene su salida, y AND, OR y XOR de los dos salen como gates propias: entran dos ritmos y salen cinco.',
            'features' => [
                [ 'Dos anillos', 'LEN, HITS y ROT para cada uno, hasta 64 pasos. Haz clic en la letra A o B para sortear ese anillo.' ],
                [ 'RATIO', 'El anillo de dentro va de ÷4 a ×4 respecto al reloj, y nunca se desfasa del de fuera.' ],
                [ 'Lógica', 'AND (golpean los dos), OR (cualquiera) y XOR (solo uno), cada una en su salida.' ],
                [ 'GATE', 'La duración del gate, del 5 al 95 % del paso.' ],
            ],
            'inputs' => [ 'CLK', 'RST' ],
            'outputs' => [ 'A', 'B', 'AND', 'OR', 'XOR' ],
        ],
        'eclipse-pitch' => [
            'title' => 'ECLIPSE PITCH',
            'subtitle' => 'Note Expander for ECLIPSE',
            'badge' => $badge . ' · 8 HP',
            'library_url' => 'https://library.vcvrack.com/Animatek/EclipsePitch',
            'manual_url' => $manual . 'ECLIPSE_Manual_EN.md',
            'manual_url_es' => $manual . 'ECLIPSE_Manual_ES.md',
            'alt' => 'ECLIPSE PITCH note expander for VCV Rack',
            'intro' => 'El expansor de notas de ECLIPSE. Pegado a su derecha, convierte una de sus cinco gates en una melodía dentro de una escala, elegida al azar o movida por los golpes de cada anillo. LOCK repite los últimos pasos de todo, gates y notas, como una Turing Machine.',
            'features' => [
                [ 'Escalas', 'Una de las gates de ECLIPSE elige la nota, siempre dentro de la escala.' ],
                [ 'Modos de nota', 'Al azar, o movidas paso a paso por los golpes de cada anillo.' ],
                [ 'LOCK', 'Repite los últimos pasos de gates y notas, y se puede abrir y cerrar por CV.' ],
                [ 'Sin cables', 'Botón derecho en ECLIPSE y «Add pitch expander»: aparece pegado y enlazado.' ],
            ],
            'inputs' => [ 'ROOT', 'LOCK' ],
            'outputs' => [ 'V/OCT', 'ROOT' ],
        ],
        'uzz-x' => [
            'title' => 'UZZ-X',
            'subtitle' => 'CV Expander for UZZ',
            'badge' => $badge . ' · 6 HP',
            'library_url' => 'https://library.vcvrack.com/Animatek/UzzX',
            'manual_url' => $manual . 'UZZ_UZZ-X_Manual_EN.md',
            'manual_url_es' => $manual . 'UZZ_UZZ-X_Manual_ES.md',
            'alt' => 'UZZ-X CV expander for UZZ in VCV Rack',
            'intro' => 'El expansor de CV del UZZ. Pegado a su derecha, pone por voltaje la longitud de la secuencia, el inicio, la dirección, el reloj, el swing, la probabilidad y el acumulador de pitch, y añade direccionamiento de pasos, rotación, reset y reverse.',
            'features' => [
                [ 'La secuencia por CV', 'Longitud, inicio, dirección, división de reloj y swing.' ],
                [ 'Triggers', 'Reverse, reset del acumulador y rotación hacia delante o hacia atrás.' ],
                [ 'Pegado al UZZ', 'Se coloca a la derecha del UZZ y se enlaza solo.' ],
            ],
            'inputs' => [ 'STEPS', 'START', 'DIR', 'CLK RATIO', 'SWING', 'REV', 'ACC RST', 'ROT +', 'ROT −' ],
            'outputs' => [],
        ],
        'fm1-control' => [
            'title' => 'FM1 CONTROL',
            'subtitle' => 'MIDI-to-CV for the M-VAVE FM-1',
            'badge' => $badge . ' · 4 HP',
            'library_url' => 'https://library.vcvrack.com/Animatek/Fm1Control',
            'manual_url' => '',
            'alt' => 'FM1 CONTROL MIDI-to-CV module for VCV Rack',
            'intro' => 'MIDI a CV monofónico para el M-VAVE FM-1 y cualquier otro controlador MIDI, con prioridad a la última nota y cuatro salidas de CC asignables.',
            'features' => [
                [ 'Monofónico', 'V/OCT y GATE con prioridad a la última nota, como un sinte de una voz.' ],
                [ 'Cuatro CC', 'Cuatro salidas de CV con el CC que elijas para cada una.' ],
                [ 'Cualquier controlador', 'Pensado para el FM-1, funciona con cualquier teclado o controlador MIDI.' ],
            ],
            'inputs' => [ 'MIDI' ],
            'outputs' => [ 'V/OCT', 'GATE', 'CC 1', 'CC 2', 'CC 3', 'CC 4' ],
        ],
        'blank-acid' => [
            'title' => 'BLANK ACID',
            'subtitle' => '3HP Acid Blank Panel',
            'badge' => $badge . ' · 3 HP',
            'library_url' => 'https://library.vcvrack.com/Animatek/BlankAcid',
            'manual_url' => $manual . 'BLANKS_Manual_EN.md',
            'manual_url_es' => $manual . 'BLANKS_Manual_ES.md',
            'alt' => 'BLANK ACID panel for VCV Rack',
            'intro' => 'Un panel ciego de 3 HP con smileys acid a la deriva. Los blanks de Animatek que están juntos se unen en un solo lienzo.',
            'features' => [
                [ '3 HP', 'Para cerrar huecos estrechos del rack.' ],
                [ 'Un solo lienzo', 'Varios blanks de Animatek pegados comparten la animación.' ],
                [ 'Pausa', 'La animación se para desde el menú, para un rack quieto.' ],
            ],
            'inputs' => [],
            'outputs' => [],
        ],
    ];
}

/**
 * Las fichas de los módulos que solo enlazaban a su manual, y las de UZZ y ONE, que conservan
 * su dirección de siempre (/ultimate-ztep-zequencer-vcvrack/ y /oxi-cv/).
 */
function animatek_vcv_catalog_fichas(): array {
    return [
        'uzz-vcv' => [
            'intro' => 'Secuenciador de 16 pasos para VCV Rack. Cada paso tiene pitch, octava, duración, dos modulaciones y un mando de probabilidad o pulsos. Nació como dispositivo de Max for Live y conserva su idea: improvisar con estructura, en directo o en el estudio.',
            'features' => [
                [ 'Siete valores por paso', 'Pitch, octava, duración, Mod 1, Mod 2 y Prob/Pulse, con una ventana activa que da la vuelta.' ],
                [ 'Ocho modos de paso', 'Normal, silencio, salto, acumulador arriba y abajo, ratchet, gate mantenido y repetir el anterior.' ],
                [ 'Diez direcciones', 'Adelante, atrás, péndulo, aleatorio, deambular, pares e impares, saltos y desde o hacia el centro.' ],
                [ 'Reloj y swing', 'De ÷8 a ×8, con swing para el groove y polirritmias.' ],
                [ 'Acumulador y slew', 'Semitonos que se suman en cada vuelta, y portamento de 0 a 2 s.' ],
                [ 'Azar por fila', 'Un botón y una entrada de trigger para cada fila, y flechas para desplazar los valores.' ],
            ],
            'inputs' => [ 'CLK', 'RST', 'TRANSPOSE', 'RND PITCH', 'RND OCT', 'RND MODE', 'RND DUR', 'RND MOD1', 'RND MOD2', 'RND PROB' ],
            'outputs' => [ 'V/OCT', 'GATE', 'STEP GATES', 'MOD 1', 'MOD 2', 'EOC' ],
            'video_url' => 'https://www.youtube.com/embed/r3QMHA-M_ZM?start=598',
            'video_title' => 'UZZ en el resumen de módulos de Omri Cohen',
            'video_quote' => 'Omri Cohen destacó UZZ en su resumen de módulos.',
            'video_date' => '',
            'course' => [
                'url' => '/cursos/curso-uzz/',
                'image' => 'https://animatek.net/wp-content/uploads/2025/11/UZZ_Curso.webp',
            ],
        ],
        'oxi-cv' => [
            'title' => 'ONE',
            'subtitle' => 'Oxi One MIDI-to-CV (OXI-CV)',
            'badge' => 'VCV Rack · ' . animatek_vcv_plugin_version() . ' · 8 HP',
            'alt' => 'ONE (OXI-CV), MIDI-to-CV module for the Oxi One in VCV Rack, with its MULTI expander',
            'features_title' => '',
            'lead' => [],
            'manual_url' => 'https://github.com/animatek/UZZ-VCV-RACK/blob/main/Manuals/ONE_MULTI_Manual_EN.md',
            'manual_url_es' => 'https://github.com/animatek/UZZ-VCV-RACK/blob/main/Manuals/ONE_MULTI_Manual_ES.md',
            'intro' => 'MIDI a CV pensado para el secuenciador Oxi One (antes se llamaba OXI-CV). Cubre sus modos Mono, Poly, Chord, Multitrack y Matriceal, y su expansor MULTI, pegado a la derecha, separa hasta ocho canales.',
            'features' => [
                [ 'Una voz completa', 'V/OCT, GATE y VELOCITY para tocar una voz desde el Oxi One.' ],
                [ 'Ocho CC', 'Ocho salidas de Control Change, con el CC que elijas en cada una.' ],
                [ 'Reloj y transporte', 'Clock, CLK/n y Run, sincronizados con el Oxi One.' ],
                [ 'MULTI', 'El expansor de 10 HP: ocho pistas con V/OCT, GATE y VELOCITY propias.' ],
            ],
            'inputs' => [ 'MIDI' ],
            'outputs' => [ 'V/OCT', 'GATE', 'VEL', 'CC 1–8', 'CLOCK', 'CLK/n', 'RUN' ],
        ],
        'multi' => [
            'manual_url' => 'https://github.com/animatek/UZZ-VCV-RACK/blob/main/Manuals/ONE_MULTI_Manual_EN.md',
            'manual_url_es' => 'https://github.com/animatek/UZZ-VCV-RACK/blob/main/Manuals/ONE_MULTI_Manual_ES.md',
        ],
        'atek303' => [
            'features' => [
                [ 'Voz acid', 'Oscilador de sierra o cuadrada, filtro resonante y envolvente de decay.' ],
                [ 'Accent y slide', 'Entradas propias para acentos y ligados, como en la máquina original.' ],
                [ 'Todo por CV', 'Corte, resonancia, env mod, decay, accent y afinación.' ],
            ],
            'inputs' => [ 'V/OCT', 'GATE', 'ACC', 'SLIDE', 'CUTOFF', 'RES', 'ENV MOD', 'DECAY', 'ACCENT', 'TUNE' ],
            'outputs' => [ 'OUT' ],
        ],
        'atek303-seq' => [
            'features' => [
                [ 'Hasta 64 pasos', 'Patrones repetibles con semilla: el mismo número da el mismo patrón.' ],
                [ 'Piano roll', 'Edita cada paso a mano o importa un MIDI.' ],
                [ 'Mutaciones', 'Cambia el ritmo, la octava, los acentos y los slides sin perder el patrón.' ],
            ],
            'inputs' => [ 'CLK', 'RST', 'GENERATE' ],
            'outputs' => [ 'V/OCT', 'GATE', 'ACC', 'SLIDE', 'EOC' ],
        ],
        'cap' => [
            'features' => [
                [ 'Ducking', 'Baja el audio en cada trigger y lo recupera con profundidad, tiempo y variación.' ],
                [ 'Low-pass gate', 'También es filtro paso bajo o low-pass gate tipo vactrol.' ],
                [ 'Mezclador sin cables', 'Varias CAP pegadas forman un mezclador; BUS cierra la fila.' ],
            ],
            'inputs' => [ 'TRIG', 'DEPTH', 'VCA', 'PAN', 'L', 'R' ],
            'outputs' => [ 'ENV', 'L', 'R', 'EOC' ],
        ],
        'bus' => [
            'features' => [
                [ 'Envío y retorno', 'Estéreo, para un efecto, con su WET.' ],
                [ 'Fader y medidor', 'Fader con medidor estéreo y pan con CV.' ],
                [ 'Con nombre', 'El nombre del canal se rellena con el efecto conectado.' ],
            ],
            'inputs' => [ 'RETURN L', 'RETURN R', 'PAN' ],
            'outputs' => [ 'SEND L', 'SEND R', 'MIX L', 'MIX R' ],
        ],
        'adsrtek' => [
            'features' => [
                [ 'Medida de un modular de los 90', 'Su tabla de 128 tiempos y sus ataques log, lineal y exponencial.' ],
                [ 'Polifónica', 'Con CV en cada etapa y retrigger desde el nivel en curso.' ],
                [ 'VCA dentro', 'Pasa el audio por la envolvente sin otro módulo.' ],
            ],
            'inputs' => [ 'GATE', 'RETRIG', 'A', 'D', 'S', 'R', 'AMP', 'IN' ],
            'outputs' => [ 'ENV', 'OUT' ],
        ],
        'filtertek' => [
            'features' => [
                [ 'Cuatro modos', 'Paso bajo, banda, alto y rechazo de banda, a 12 o 24 dB/oct.' ],
                [ 'Con carácter', 'Resonancia con control de ganancia y la saturación dura del original.' ],
                [ 'Estéreo y polifónico', 'Con la curva de respuesta en pantalla, V/oct y CV de corte y resonancia.' ],
            ],
            'inputs' => [ 'L', 'R', 'V/OCT', 'CUTOFF', 'RES' ],
            'outputs' => [ 'L', 'R' ],
        ],
    ];
}

/** Añade al array de animatek_vcv_modules_data() lo del catálogo. */
function animatek_vcv_catalog_extend( array $modules ): array {
    $source = 'https://github.com/animatek/UZZ-VCV-RACK';

    foreach ( animatek_vcv_catalog_modules() as $key => $module ) {
        $modules[ $key ] = array_merge(
            [
                'slug' => '',
                'source_url' => $source,
                'lead' => [],
                'features_title' => '',
                'manual_sections' => [],
            ],
            $module
        );
    }

    foreach ( animatek_vcv_catalog_fichas() as $key => $ficha ) {
        if ( isset( $modules[ $key ] ) ) {
            $modules[ $key ] = array_replace( $modules[ $key ], $ficha );
        }
    }

    // Todo lo que no tiene página propia tiene ahora su ficha bajo /software/vcv-rack/.
    foreach ( $modules as $key => $module ) {
        if ( '' === ( $module['slug'] ?? '' ) ) {
            $modules[ $key ]['catalog'] = $key;
            unset( $modules[ $key ]['page'] );
        }
    }

    // MULTI no tiene página: vive en la de ONE (OXI-CV).
    if ( isset( $modules['multi'] ) ) {
        $modules['multi']['link'] = [ '/oxi-cv/#multi', '/oxi-cv-eng/#multi' ];
    }

    // Las capturas nuevas, todas con la misma luz y escala.
    foreach ( animatek_vcv_catalog() as $key => $item ) {
        if ( isset( $modules[ $key ] ) ) {
            $modules[ $key ]['shot'] = $item['shot'];
            if ( ! empty( $modules[ $key ]['catalog'] ) ) {
                $modules[ $key ]['image'] = $item['shot'];
            }
        }
    }

    return $modules;
}

/** El inglés de lo que añade el catálogo. */
function animatek_vcv_catalog_en( string $key ): array {
    $copy = [
        'uzz-vcv' => [
            'intro' => 'A 16-step sequencer for VCV Rack. Every step has pitch, octave, duration, two modulations and a probability or pulse knob. It started as a Max for Live device and keeps its idea: structured improvisation, live or in the studio.',
            'features' => [
                [ 'Seven values per step', 'Pitch, octave, duration, Mod 1, Mod 2 and Prob/Pulse, with an active window that wraps around.' ],
                [ 'Eight step modes', 'Normal, rest, skip, accumulator up and down, ratchet, held gate and repeat the previous one.' ],
                [ 'Ten directions', 'Forward, backward, pendulum, random, wander, odd and even, jumps, and to or from the centre.' ],
                [ 'Clock and swing', 'From ÷8 to ×8, with swing for groove and polyrhythms.' ],
                [ 'Accumulator and slew', 'Semitones that add up on every pass, and portamento from 0 to 2 s.' ],
                [ 'Randomise by row', 'A button and a trigger input for every row, and arrows to shift the values.' ],
            ],
            'video_title' => 'UZZ in Omri Cohen\'s module roundup',
            'video_quote' => 'Omri Cohen featured UZZ in his module roundup.',
        ],
        'oxi-cv' => [
            'intro' => 'MIDI to CV made for the Oxi One sequencer (it used to be called OXI-CV). It covers its Mono, Poly, Chord, Multitrack and Matriceal modes, and its MULTI expander, glued to its right, splits up to eight channels.',
            'features' => [
                [ 'A full voice', 'V/OCT, GATE and VELOCITY to play one voice from the Oxi One.' ],
                [ 'Eight CCs', 'Eight Control Change outputs, each with the CC you choose.' ],
                [ 'Clock and transport', 'Clock, CLK/n and Run, in sync with the Oxi One.' ],
                [ 'MULTI', 'The 10 HP expander: eight tracks with their own V/OCT, GATE and VELOCITY.' ],
            ],
            'lead' => [],
            'features_title' => '',
        ],
        'eclipse' => [
            'intro' => 'A dual Euclidean sequencer: two rhythms drawn as two rings in one circle. The outer ring follows the clock and the inner one runs multiplied or divided. Each ring has its own output, and AND, OR and XOR of the two come out as gates of their own: two rhythms in, five out.',
            'features' => [
                [ 'Two rings', 'LEN, HITS and ROT for each, up to 64 steps. Click the letter A or B to randomise that ring.' ],
                [ 'RATIO', 'The inner ring runs from ÷4 to ×4 against the clock, and never drifts from the outer one.' ],
                [ 'Logic', 'AND (both hit), OR (either) and XOR (only one), each on its own output.' ],
                [ 'GATE', 'Gate length, from 5 to 95 % of the step.' ],
            ],
        ],
        'eclipse-pitch' => [
            'intro' => 'The note expander for ECLIPSE. Glued to its right, it turns one of its five gates into a melody in a scale, picked at random or moved by each ring\'s hits. LOCK loops the last steps of everything, gates and notes alike, like a Turing Machine.',
            'features' => [
                [ 'Scales', 'One of ECLIPSE\'s gates picks the note, always inside the scale.' ],
                [ 'Note modes', 'At random, or moved step by step by each ring\'s hits.' ],
                [ 'LOCK', 'Loops the last steps of gates and notes, and can be opened and closed by CV.' ],
                [ 'No cables', 'Right-click ECLIPSE and choose "Add pitch expander": it appears glued and linked.' ],
            ],
        ],
        'uzz-x' => [
            'intro' => 'The CV expander for UZZ. Glued to its right, it puts sequence length, start, direction, clock, swing, probability and pitch accumulation under voltage control, and adds step addressing, rotation, reset and reverse.',
            'features' => [
                [ 'The sequence by CV', 'Length, start, direction, clock division and swing.' ],
                [ 'Triggers', 'Reverse, accumulator reset and rotation forward or backward.' ],
                [ 'Glued to UZZ', 'Place it right of UZZ and it links by itself.' ],
            ],
        ],
        'fm1-control' => [
            'intro' => 'Monophonic MIDI to CV for the M-VAVE FM-1 and any other MIDI controller, with last-note priority and four assignable CC outputs.',
            'features' => [
                [ 'Monophonic', 'V/OCT and GATE with last-note priority, like a one-voice synth.' ],
                [ 'Four CCs', 'Four CV outputs, each with the CC you choose.' ],
                [ 'Any controller', 'Made for the FM-1, it works with any MIDI keyboard or controller.' ],
            ],
        ],
        'blank-acid' => [
            'intro' => 'A 3 HP blank panel with drifting acid smileys. Animatek blanks placed side by side join into one shared canvas.',
            'features' => [
                [ '3 HP', 'To close narrow gaps in the rack.' ],
                [ 'One canvas', 'Several Animatek blanks side by side share the animation.' ],
                [ 'Pause', 'Stop the animation from the menu for a still rack.' ],
            ],
        ],
        'atek303' => [
            'features' => [
                [ 'Acid voice', 'Saw or square oscillator, resonant filter and decay envelope.' ],
                [ 'Accent and slide', 'Inputs of their own for accents and slides, as on the original machine.' ],
                [ 'All by CV', 'Cutoff, resonance, env mod, decay, accent and tuning.' ],
            ],
        ],
        'atek303-seq' => [
            'features' => [
                [ 'Up to 64 steps', 'Seeded, repeatable patterns: the same number gives the same pattern.' ],
                [ 'Piano roll', 'Edit every step by hand or import a MIDI file.' ],
                [ 'Mutations', 'Change rhythm, octave, accents and slides without losing the pattern.' ],
            ],
        ],
        'cap' => [
            'features' => [
                [ 'Ducking', 'Dips the audio on every trigger and brings it back with depth, timing and variation.' ],
                [ 'Low-pass gate', 'Also a lowpass filter or a vactrol-style low-pass gate.' ],
                [ 'Cable-free mixer', 'CAPs side by side make a mixer; BUS closes the row.' ],
            ],
        ],
        'bus' => [
            'features' => [
                [ 'Send and return', 'Stereo, for one effect, with its WET.' ],
                [ 'Fader and meter', 'A fader with a stereo meter, and pan with CV.' ],
                [ 'Named', 'The channel name fills in with the patched effect.' ],
            ],
        ],
        'adsrtek' => [
            'features' => [
                [ 'Measured from a 90s modular', 'Its 128-step time table and its log, linear and exponential attacks.' ],
                [ 'Polyphonic', 'With CV over every stage and retriggers from the current level.' ],
                [ 'Built-in VCA', 'Runs audio through the envelope with no extra module.' ],
            ],
        ],
        'filtertek' => [
            'features' => [
                [ 'Four modes', 'Lowpass, bandpass, highpass and band reject, at 12 or 24 dB/oct.' ],
                [ 'With character', 'Resonance with gain control and the original\'s hard saturation.' ],
                [ 'Stereo and polyphonic', 'With a live response curve, V/oct and CV over cutoff and resonance.' ],
            ],
        ],
    ];

    return $copy[ $key ] ?? [];
}

/** Hoja de estilos de Software, la categoría y las fichas. Se imprime una vez por página. */
function animatek_software_styles(): void {
    static $done = false;
    if ( $done ) {
        return;
    }
    $done = true;
    ?>
    <style id="atk-software">
    /* Software · cuatro puertas: oscuro de estudio, azul #2C7FFF, ámbar solo para «Nuevo». */
    .atk-sw{--sw-bg:#070B14;--sw-card:#0F172A;--sw-line:#1E293B;--sw-ink:#E5E7EB;--sw-soft:#94A3B8;--sw-dim:#64748B;--sw-blue:#2C7FFF;--sw-sky:#93C5FD;background:var(--sw-bg);color:var(--sw-ink);font-size:18px;line-height:1.55;overflow-x:clip}
    .atk-sw *{box-sizing:border-box;min-width:0}
    .atk-sw a{color:inherit;text-decoration:none}
    .atk-sw img{display:block;max-width:100%}
    .atk-sw .sw-wrap{max-width:1200px;margin:0 auto;padding:0 24px}
    .atk-sw h1,.atk-sw h2,.atk-sw h3{font-weight:900;letter-spacing:-.03em;line-height:1.05;margin:0}
    /* El modo oscuro del tema pinta h1 y h2 de azul con !important: aquí van en blanco. */
    .atk-sw.atk-sw h1,.atk-sw.atk-sw h2,.atk-sw.atk-sw h3{color:#fff!important}
    .atk-sw.atk-sw .sw-ult h2,.atk-sw.atk-sw .sw-io h3{color:var(--sw-dim)!important}
    .atk-sw .sw-kicker{display:block;color:var(--sw-dim);font-weight:700;font-size:13px;letter-spacing:.14em;text-transform:uppercase;margin-bottom:10px}
    .atk-sw .sw-kicker.azul{color:var(--sw-sky)}
    .atk-sw .sw-nuevo{display:inline-block;font-size:12px;font-weight:800;letter-spacing:.06em;text-transform:uppercase;background:#FD9A00;color:#111;border-radius:999px;padding:3px 10px;line-height:1.4}
    .atk-sw .sw-btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:48px;font-weight:700;font-size:17px;border-radius:12px;padding:12px 22px;transition:.2s;border:1px solid transparent}
    .atk-sw .sw-btn.azul{background:var(--sw-blue);color:#fff}
    .atk-sw .sw-btn.azul:hover{background:#1a6ef0}
    .atk-sw .sw-btn.sec{border-color:#334155;color:#fff}
    .atk-sw .sw-btn.sec:hover{border-color:var(--sw-sky)}
    .atk-sw .sw-ctas{display:flex;gap:12px;flex-wrap:wrap}
    .atk-sw .sw-top{display:flex;justify-content:space-between;align-items:flex-start;gap:20px;padding:26px 0 0;color:var(--sw-dim);font-size:16px}
    .atk-sw .sw-top nav a{color:var(--sw-sky)}
    .atk-sw .sw-lang{border:1px solid #334155;border-radius:8px;padding:6px 12px;font-weight:700;font-size:14px;color:#CBD5E1}
    .atk-sw .sw-lang:hover{border-color:var(--sw-sky)}
    .atk-sw :focus-visible{outline:2px solid var(--sw-sky);outline-offset:3px}

    /* Hub */
    .atk-sw .sw-head{padding:36px 0 34px}
    .atk-sw .sw-head h1{font-size:clamp(42px,6vw,56px);margin-bottom:12px}
    .atk-sw .sw-head p{font-size:20px;color:var(--sw-soft);margin:0;max-width:680px}
    .atk-sw .sw-puertas{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:22px}
    .atk-sw .sw-pu{position:relative;border-radius:22px;overflow:hidden;min-height:340px;display:flex;align-items:flex-end;border:1px solid var(--sw-line);background:var(--sw-card);transition:.25s}
    .atk-sw .sw-pu:hover{border-color:var(--sw-blue);transform:translateY(-3px)}
    .atk-sw .sw-pu>img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:top;opacity:.55;transition:.3s}
    .atk-sw .sw-pu:hover>img{opacity:.72}
    .atk-sw .sw-pu .sw-mods{position:absolute;inset:26px 26px 130px;display:flex;gap:3px;justify-content:center;align-items:flex-end;overflow:hidden}
    .atk-sw .sw-pu .sw-mods img{height:100%;width:auto;flex:none}
    .atk-sw .sw-pu .sw-tx{position:relative;padding:26px 28px;width:100%;background:linear-gradient(rgba(7,11,20,0),rgba(7,11,20,.95) 42%)}
    .atk-sw .sw-pu small{color:var(--sw-sky);font-weight:700;font-size:14px;letter-spacing:.08em;text-transform:uppercase}
    .atk-sw .sw-pu h2{font-size:34px;margin:6px 0 6px}
    .atk-sw .sw-pu p{margin:0;color:#CBD5E1;font-size:17px}
    .atk-sw .sw-pu .sw-stretch{position:absolute;inset:0;z-index:1}
    .atk-sw .sw-pu .sw-also{position:relative;z-index:2;display:inline-block;margin-top:10px;color:var(--sw-sky);font-weight:700;font-size:16px}
    .atk-sw .sw-pu .sw-also:hover{text-decoration:underline}
    .atk-sw .sw-ult{padding:64px 0 90px}
    .atk-sw .sw-ult h2{font-size:15px;letter-spacing:.12em;text-transform:uppercase;color:var(--sw-dim);font-weight:700;margin-bottom:16px}
    .atk-sw .sw-ult .sw-g{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:18px}
    .atk-sw .sw-ult a{background:var(--sw-card);border:1px solid var(--sw-line);border-radius:16px;padding:18px;display:flex;gap:16px;align-items:center;transition:.2s}
    .atk-sw .sw-ult a:hover{border-color:var(--sw-blue)}
    .atk-sw .sw-ult img{width:72px;height:72px;object-fit:cover;border-radius:10px;flex:none}
    .atk-sw .sw-ult .m img{object-fit:contain;background:#020617}
    .atk-sw .sw-ult b{color:#fff;display:block;font-size:17px}
    .atk-sw .sw-ult span{color:var(--sw-soft);font-size:15px}

    /* Categoría VCV Rack */
    .atk-sw .sw-hero{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.1fr);gap:40px;align-items:center;padding:30px 0 50px}
    .atk-sw .sw-hero h1{font-size:clamp(46px,7vw,68px);margin:0 0 12px}
    .atk-sw .sw-hero p{font-size:20px;color:#CBD5E1;margin:0 0 26px;max-width:520px}
    .atk-sw .sw-datos{display:flex;gap:28px;margin-top:30px;color:var(--sw-soft);font-size:16px;flex-wrap:wrap}
    .atk-sw .sw-datos b{display:block;color:#fff;font-size:28px;font-weight:800}
    .atk-sw .sw-escap{position:relative;display:flex;gap:3px;justify-content:center;align-items:flex-end;padding:20px 0;overflow:hidden}
    .atk-sw .sw-escap:before,.atk-sw .sw-foto:before{content:"";position:absolute;inset:15% 10%;background:var(--sw-blue);filter:blur(100px);opacity:.28;border-radius:50%}
    .atk-sw .sw-escap img{position:relative;height:300px;width:auto;flex:none}
    .atk-sw .sw-tabs{position:sticky;top:0;z-index:5;background:rgba(7,11,20,.92);backdrop-filter:blur(8px);border-bottom:1px solid var(--sw-line);padding:14px 0}
    .atk-sw .sw-tabs .sw-wrap{display:flex;gap:8px;flex-wrap:wrap}
    .atk-sw .sw-tabs a{border:1px solid #334155;border-radius:999px;padding:9px 18px;font-weight:600;font-size:16px;color:#CBD5E1;min-height:44px;display:inline-flex;align-items:center}
    .atk-sw .sw-tabs a:hover,.atk-sw .sw-tabs a.on{background:var(--sw-blue);border-color:var(--sw-blue);color:#fff}
    .atk-sw .sw-tabs em{font-style:normal;color:var(--sw-dim);margin-left:6px}
    .atk-sw .sw-tabs a:hover em,.atk-sw .sw-tabs a.on em{color:#DBEAFE}
    .atk-sw .sw-nov{margin:40px 0 10px;display:grid;grid-template-columns:auto minmax(0,1fr) auto;gap:30px;align-items:center;background:linear-gradient(100deg,#0F1D3A,#0F172A 60%);border:1px solid #1E3A6E;border-radius:22px;padding:22px 30px;transition:.2s}
    .atk-sw .sw-nov:hover{border-color:var(--sw-blue)}
    .atk-sw .sw-nov .im{display:flex;gap:2px}
    .atk-sw .sw-nov .im img{height:170px;width:auto}
    .atk-sw .sw-nov h2{font-size:30px;margin:8px 0 6px}
    .atk-sw .sw-nov p{margin:0;color:#CBD5E1}
    .atk-sw .sw-fam{padding:48px 0 6px;scroll-margin-top:90px}
    .atk-sw .sw-fam h2{font-size:30px;margin:0 0 6px}
    .atk-sw .sw-fam .sub{color:var(--sw-soft);margin:0 0 22px}
    .atk-sw .sw-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:18px}
    .atk-sw .sw-c{background:var(--sw-card);border:1px solid var(--sw-line);border-radius:18px;overflow:hidden;transition:.2s;display:flex;flex-direction:column}
    .atk-sw .sw-c:hover{border-color:var(--sw-blue);transform:translateY(-3px)}
    .atk-sw .sw-c .st{height:250px;display:flex;align-items:center;justify-content:center;background:radial-gradient(ellipse at 50% 40%,#16233F,#0B1220 70%);position:relative;padding:0 12px}
    .atk-sw .sw-c .st img{height:215px;width:auto;max-width:100%;object-fit:contain;filter:drop-shadow(0 14px 22px rgba(0,0,0,.6))}
    .atk-sw .sw-c.ancho{grid-column:span 2}
    .atk-sw .sw-c .st .sw-nuevo{position:absolute;top:14px;left:14px}
    .atk-sw .sw-c .tx{padding:16px 18px 20px}
    .atk-sw .sw-c b{color:#fff;font-size:19px}
    .atk-sw .sw-c .hp{float:right;color:var(--sw-dim);font-size:14px;font-weight:600;margin-top:3px}
    .atk-sw .sw-c p{margin:4px 0 0;color:var(--sw-soft);font-size:16px;line-height:1.45}
    .atk-sw .sw-combo{padding:60px 0 30px}
    .atk-sw .sw-combo h2{font-size:30px;margin:0 0 6px}
    .atk-sw .sw-combo .sub{color:var(--sw-soft);margin:0 0 22px}
    .atk-sw .sw-cg{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:18px}
    .atk-sw .sw-cb{background:var(--sw-card);border:1px solid var(--sw-line);border-radius:18px;padding:20px}
    .atk-sw .sw-cb .im{display:flex;gap:2px;height:150px;align-items:center;justify-content:center;margin-bottom:16px;overflow:hidden;background:#0B1220;border-radius:12px;padding:10px}
    .atk-sw .sw-cb .im img{height:130px;width:auto;flex:none}
    .atk-sw .sw-cb b{color:#fff;font-size:19px;display:block}
    .atk-sw .sw-cb p{margin:4px 0 0;color:var(--sw-soft);font-size:16px}
    .atk-sw .sw-pie{margin:50px 0 0;padding:30px 0 90px;display:flex;justify-content:space-between;align-items:center;gap:20px;flex-wrap:wrap;border-top:1px solid var(--sw-line);color:var(--sw-soft)}
    .atk-sw .sw-pie b{color:#fff}

    /* Ficha */
    .atk-sw .sw-ficha{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:60px;align-items:center;padding:40px 0 56px}
    .atk-sw .sw-foto{position:relative;display:flex;justify-content:center;gap:3px;padding:30px 0}
    .atk-sw .sw-foto img{position:relative;height:480px;width:auto;max-width:100%;object-fit:contain}
    .atk-sw .sw-foto.ancha img{height:auto;width:100%}
    .atk-sw .sw-ficha.ancha{grid-template-columns:minmax(0,1fr);gap:30px}
    .atk-sw .sw-ficha.ancha .sw-foto{padding:10px 0 0}
    .atk-sw .sw-par img.sw-curso{height:150px;max-width:40%;border-radius:12px;object-fit:cover}
    .atk-sw .sw-bloque[id]{scroll-margin-top:20px}
    .atk-sw .sw-ficha h1{font-size:clamp(44px,6.5vw,68px);margin:0 0 10px}
    .atk-sw .sw-ficha .lead{font-size:23px;color:var(--sw-sky);font-weight:600;margin:0 0 14px}
    .atk-sw .sw-ficha .intro{font-size:19px;color:#CBD5E1;margin:0 0 22px}
    .atk-sw .sw-chips{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:28px}
    .atk-sw .sw-chips span{border:1px solid #334155;border-radius:999px;padding:6px 14px;font-size:15px;color:#CBD5E1}
    .atk-sw .sw-bloque{border-top:1px solid var(--sw-line);padding:52px 0}
    .atk-sw .sw-bloque h2{font-size:30px;margin:0 0 24px}
    .atk-sw .sw-puntos{display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:18px}
    .atk-sw .sw-puntos div{background:var(--sw-card);border:1px solid var(--sw-line);border-radius:18px;padding:24px}
    .atk-sw .sw-puntos b{color:#fff;font-size:19px;display:block;margin-bottom:8px}
    .atk-sw .sw-puntos p{margin:0;color:var(--sw-soft);font-size:16px}
    .atk-sw .sw-io{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:24px}
    .atk-sw .sw-io h3{font-size:14px;letter-spacing:.12em;text-transform:uppercase;color:var(--sw-dim);font-weight:700;margin:0 0 12px}
    .atk-sw .sw-io span{display:inline-block;border:1px solid #334155;border-radius:8px;padding:5px 11px;margin:0 6px 8px 0;font-weight:600;font-size:16px;color:#E2E8F0}
    .atk-sw .sw-video{display:grid;grid-template-columns:minmax(0,1.4fr) minmax(0,1fr);gap:30px;align-items:center}
    .atk-sw .sw-video iframe{width:100%;aspect-ratio:16/9;border:0;border-radius:16px}
    .atk-sw .sw-video p{color:#CBD5E1;font-size:19px;margin:0 0 6px}
    .atk-sw .sw-par{display:flex;gap:26px;align-items:center;background:var(--sw-card);border:1px solid var(--sw-line);border-radius:20px;padding:24px 28px;transition:.2s}
    .atk-sw .sw-par:hover{border-color:var(--sw-blue)}
    .atk-sw .sw-par img{height:160px;width:auto;max-width:45%;object-fit:contain;flex:none}
    .atk-sw .sw-par b{color:#fff;font-size:22px}
    .atk-sw .sw-par p{margin:6px 0 0;color:var(--sw-soft)}
    .atk-sw .sw-mas{display:flex;gap:14px;overflow-x:auto;padding-bottom:6px}
    .atk-sw .sw-mas a{flex:none;width:150px;background:var(--sw-card);border:1px solid var(--sw-line);border-radius:14px;padding:14px;text-align:center;transition:.2s}
    .atk-sw .sw-mas a:hover{border-color:var(--sw-blue)}
    .atk-sw .sw-mas img{height:110px;width:auto;max-width:100%;object-fit:contain;margin:0 auto 10px}
    .atk-sw .sw-mas b{color:#fff;font-size:15px}
    .atk-sw .sw-fin{padding-bottom:90px}

    /* Páginas de producto (NME, G1-Emu, UZZ para Live) */
    .atk-sw .sw-split{display:grid;grid-template-columns:minmax(0,.9fr) minmax(0,1.1fr);gap:56px;align-items:center;padding:36px 0 56px}
    .atk-sw .sw-split h1{font-size:clamp(46px,6.5vw,72px);margin:0 0 10px}
    .atk-sw .sw-split .lead{font-size:23px;color:var(--sw-sky);font-weight:600;margin:0 0 16px}
    .atk-sw .sw-split .intro{font-size:19px;color:#CBD5E1;margin:0 0 22px}
    .atk-sw .sw-split figure{margin:0}
    .atk-sw .sw-split figure img{width:100%;border-radius:16px;border:1px solid var(--sw-line);box-shadow:0 30px 60px rgba(0,0,0,.5)}
    .atk-sw .sw-split figcaption{color:var(--sw-dim);font-size:15px;margin-top:10px}
    .atk-sw .sw-nota{font-size:16px;color:var(--sw-soft);margin:18px 0 0;max-width:560px}
    .atk-sw .sw-nota a{color:var(--sw-sky);font-weight:700}
    .atk-sw .sw-aviso{border-left:3px solid #FD9A00;padding-left:14px;font-size:15px;color:var(--sw-soft);margin:18px 0 0;max-width:560px}
    .atk-sw .sw-btn.rojo{background:#FF424D;color:#fff}
    .atk-sw .sw-btn.rojo:hover{background:#e63844}
    .atk-sw .sw-lista-form{max-width:640px;margin-top:26px}
    .atk-sw .sw-frase{font-size:clamp(24px,3vw,32px);font-weight:800;color:#fff;line-height:1.25;margin:0 0 28px;max-width:900px}
    .atk-sw .sw-texto{font-size:19px;color:#CBD5E1;max-width:820px;margin:0 0 16px}
    .atk-sw .sw-texto strong{color:#fff}
    .atk-sw .sw-acord details{border:1px solid var(--sw-line);background:var(--sw-card);border-radius:16px;margin-bottom:12px}
    .atk-sw .sw-acord summary{cursor:pointer;list-style:none;display:flex;justify-content:space-between;align-items:center;gap:16px;padding:20px 24px;font-size:21px;font-weight:800;color:#fff;min-height:44px}
    .atk-sw .sw-acord summary::-webkit-details-marker{display:none}
    .atk-sw .sw-acord summary span{margin-left:auto;color:var(--sw-dim);font-size:15px;font-weight:600;white-space:nowrap}
    .atk-sw .sw-acord summary:after{content:"+";color:var(--sw-sky);font-size:26px;font-weight:400;line-height:1}
    .atk-sw .sw-acord details[open] summary:after{content:"−"}
    .atk-sw .sw-acord ul{list-style:none;margin:0;padding:0 24px 22px;display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:4px 32px}
    .atk-sw .sw-lista li{border-top:1px solid var(--sw-line);padding:12px 0;font-size:17px;color:var(--sw-soft)}
    .atk-sw .sw-lista li b,.atk-sw .sw-lista li strong{color:#fff;font-weight:700}
    .atk-sw ul.sw-lista{list-style:none;margin:0;padding:0}
    .atk-sw .sw-dos{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:24px}
    .atk-sw .sw-caja{background:var(--sw-card);border:1px solid var(--sw-line);border-radius:18px;padding:28px}
    .atk-sw .sw-caja h2{font-size:26px;margin:0 0 14px}
    .atk-sw .sw-caja p{color:#CBD5E1;font-size:17px;margin:0 0 12px}
    .atk-sw .sw-caja .sw-enlaces{display:flex;gap:18px;flex-wrap:wrap;margin-top:14px}
    .atk-sw .sw-caja .sw-enlaces a{color:var(--sw-sky);font-weight:700;font-size:16px}
    .atk-sw .sw-caja .sw-enlaces a:hover{text-decoration:underline}
    .atk-sw ol.sw-pasos{list-style:none;counter-reset:paso;margin:0 0 28px;padding:0;display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px}
    .atk-sw ol.sw-pasos li{counter-increment:paso;background:var(--sw-card);border:1px solid var(--sw-line);border-radius:18px;padding:24px 24px 24px 76px;position:relative}
    .atk-sw ol.sw-pasos li:before{content:counter(paso);position:absolute;left:24px;top:22px;width:36px;height:36px;border-radius:50%;background:var(--sw-blue);color:#fff;font-weight:800;display:flex;align-items:center;justify-content:center}
    .atk-sw ol.sw-pasos b{color:#fff;font-size:19px;display:block;margin-bottom:6px}
    .atk-sw ol.sw-pasos p{margin:0;color:var(--sw-soft);font-size:16px}
    .atk-sw .sw-banda{display:grid;grid-template-columns:minmax(0,1fr) auto;gap:30px;align-items:center;background:linear-gradient(100deg,#0F1D3A,#0F172A 60%);border:1px solid #1E3A6E;border-radius:22px;padding:30px 34px}
    .atk-sw .sw-banda h2{font-size:28px;margin:0 0 8px}
    .atk-sw .sw-banda p{margin:0;color:#CBD5E1}
    .atk-sw .sw-precio{font-size:44px;font-weight:900;color:#fff;line-height:1}
    .atk-sw .sw-precio small{display:block;font-size:15px;font-weight:600;color:var(--sw-soft);margin-top:6px}
    .atk-sw .sw-audio iframe{width:100%;height:300px;border:0;border-radius:16px}
    .atk-sw .sw-marca{font-size:14px;color:var(--sw-dim);max-width:820px;margin:30px 0 0}

    /* Labs */
    .atk-sw .sw-puertas.tres{grid-template-columns:repeat(3,minmax(0,1fr))}
    .atk-sw .sw-puertas.tres .sw-pu{min-height:380px}
    .atk-sw .sw-puertas.tres .sw-pu .sw-mods{inset:22px 22px 168px}
    .atk-sw .sw-puertas.baja .sw-pu{min-height:350px}
    .atk-sw .sw-puertas.baja .sw-pu .sw-mods{inset:20px 20px 160px}
    .atk-sw .sw-pu h3{font-size:26px;margin:6px 0 6px;color:#fff}
    .atk-sw ol.sw-pasos.tres{grid-template-columns:repeat(3,minmax(0,1fr))}
    .atk-sw.sw-labs-home{padding:56px 0 64px;border-bottom:1px solid var(--sw-line)}
    .atk-sw .sw-labs-cab{display:flex;justify-content:space-between;align-items:flex-end;gap:20px;flex-wrap:wrap;margin-bottom:24px}
    .atk-sw .sw-labs-cab h2{font-size:clamp(30px,4vw,40px);margin:4px 0 6px}
    .atk-sw .sw-labs-cab p{margin:0;color:var(--sw-soft);font-size:18px}

    @media (max-width:1000px){
        .atk-sw .sw-grid{grid-template-columns:repeat(2,minmax(0,1fr))}
        .atk-sw .sw-cg,.atk-sw .sw-ult .sw-g{grid-template-columns:minmax(0,1fr)}
        .atk-sw .sw-hero,.atk-sw .sw-ficha,.atk-sw .sw-nov,.atk-sw .sw-video,.atk-sw .sw-split,.atk-sw .sw-banda{grid-template-columns:minmax(0,1fr)}
        .atk-sw .sw-foto img{height:380px}
    }
    @media (max-width:700px){
        .atk-sw .sw-puertas,.atk-sw .sw-puertas.tres,.atk-sw .sw-io,.atk-sw .sw-dos,.atk-sw ol.sw-pasos,.atk-sw ol.sw-pasos.tres,.atk-sw .sw-acord ul{grid-template-columns:minmax(0,1fr)}
        .atk-sw .sw-pu{min-height:300px}
    }
    @media (max-width:560px){
        .atk-sw .sw-grid{grid-template-columns:minmax(0,1fr)}
        .atk-sw .sw-c.ancho{grid-column:auto}
        .atk-sw .sw-escap img{height:200px}
        .atk-sw .sw-foto img{height:300px}
        .atk-sw .sw-nov .im img{height:130px}
        .atk-sw .sw-par{flex-direction:column;align-items:flex-start}
    }
    @media (prefers-reduced-motion:reduce){.atk-sw *{transition:none!important}}
    </style>
    <?php
}

/** Una tarjeta de módulo de la categoría. */
function animatek_vcv_card( string $key, array $item, array $modules, bool $is_en ): void {
    if ( ! isset( $modules[ $key ] ) ) {
        return;
    }
    $url  = animatek_vcv_module_url( $modules[ $key ], $is_en );
    $wide = $item['hp'] > 20;
    ?>
    <a class="sw-c<?php echo $wide ? ' ancho' : ''; ?>" href="<?php echo esc_url( $url ); ?>">
        <div class="st">
            <?php if ( $item['new'] ) : ?><span class="sw-nuevo"><?php echo esc_html( $is_en ? 'New' : 'Nuevo' ); ?></span><?php endif; ?>
            <img src="<?php echo esc_url( $item['shot'] ); ?>" alt="<?php echo esc_attr( $item['name'] ); ?>" loading="lazy">
        </div>
        <div class="tx">
            <b><?php echo esc_html( $item['name'] ); ?></b><span class="hp"><?php echo (int) $item['hp']; ?> HP</span>
            <p><?php echo esc_html( $is_en ? $item['short_en'] : $item['short_es'] ); ?></p>
        </div>
    </a>
    <?php
}

/** /software/vcv-rack/ y /software-eng/vcv-rack/: la categoría VCV Rack. */
function animatek_vcv_category_render( string $locale = 'es' ): void {
    $is_en    = 'en' === $locale;
    $modules  = animatek_vcv_modules_data();
    $catalog  = animatek_vcv_catalog();
    $families = animatek_vcv_families();
    $count    = count( $catalog );
    $version  = animatek_vcv_plugin_version();

    $by_family = [];
    foreach ( $catalog as $key => $item ) {
        $by_family[ $item['family'] ][ $key ] = $item;
    }

    $new = array_filter( $catalog, static fn( $item ) => $item['new'] );
    $t   = static fn( string $es, string $en ): string => $is_en ? $en : $es;

    $combos = [
        [ [ 'atek303-seq', 'atek303' ], $t( 'Acid en dos módulos', 'Acid in two modules' ), $t( 'ATEK303 SEQ genera el patrón y el ATEK303 lo toca, con slides y accents.', 'ATEK303 SEQ writes the pattern and ATEK303 plays it, with slides and accents.' ) ],
        [ [ 'eclipse', 'eclipse-pitch', 'adsrtek', 'filtertek' ], $t( 'Ritmo euclídeo con melodía', 'Euclidean rhythm with a melody' ), $t( 'ECLIPSE y su PITCH tocan una voz con ADSRTEK y FILTERTEK.', 'ECLIPSE and its PITCH play a voice with ADSRTEK and FILTERTEK.' ) ],
        [ [ 'cap', 'cap', 'bus' ], $t( 'Mezcla con ducking', 'A mix with ducking' ), $t( 'Varias CAP en fila, sin cables, y BUS para el efecto y el master.', 'A row of CAPs, no cables, and BUS for the effect and the master.' ) ],
    ];

    animatek_software_styles();
    ?>
    <main id="primary" class="atk-sw">
        <div class="sw-wrap">
            <div class="sw-top">
                <nav aria-label="<?php echo esc_attr( $t( 'Ruta', 'Breadcrumb' ) ); ?>"><a href="<?php echo esc_url( home_url( $is_en ? '/software-eng/' : '/software/' ) ); ?>">Software</a> › VCV Rack</nav>
                <a class="sw-lang" href="<?php echo esc_url( animatek_vcv_category_url( ! $is_en ) ); ?>" hreflang="<?php echo $is_en ? 'es' : 'en'; ?>"><?php echo $is_en ? 'ES' : 'EN'; ?></a>
            </div>

            <section class="sw-hero">
                <div>
                    <span class="sw-kicker azul"><?php echo esc_html( sprintf( $t( '%d módulos · gratis · open source', '%d modules · free · open source' ), $count ) ); ?></span>
                    <h1>VCV Rack</h1>
                    <p><?php echo esc_html( $t( 'Secuenciadores, una voz acid, envolventes, filtros y MIDI a CV. Todos en la VCV Library, para Rack Free y Pro.', 'Sequencers, an acid voice, envelopes, filters and MIDI to CV. All in the VCV Library, for Rack Free and Pro.' ) ); ?></p>
                    <div class="sw-ctas">
                        <a class="sw-btn azul" href="https://library.vcvrack.com/Animatek"><?php echo esc_html( $t( 'Abrir la colección en la VCV Library', 'Open the collection in the VCV Library' ) ); ?></a>
                        <a class="sw-btn sec" href="https://github.com/animatek/UZZ-VCV-RACK"><?php echo esc_html( $t( 'Código en GitHub', 'Code on GitHub' ) ); ?></a>
                    </div>
                    <div class="sw-datos">
                        <div><b><?php echo (int) $count; ?></b><?php echo esc_html( $t( 'módulos', 'modules' ) ); ?></div>
                        <div><b><?php echo esc_html( $version ); ?></b><?php echo esc_html( $t( 'última versión', 'latest version' ) ); ?></div>
                        <div><b>0 €</b><?php echo esc_html( $t( 'siempre', 'always' ) ); ?></div>
                    </div>
                </div>
                <div class="sw-escap" aria-hidden="true">
                    <?php foreach ( [ 'eclipse', 'eclipse-pitch', 'atek303', 'adsrtek', 'filtertek' ] as $key ) : ?>
                        <img src="<?php echo esc_url( $catalog[ $key ]['shot'] ); ?>" alt="">
                    <?php endforeach; ?>
                </div>
            </section>
        </div>

        <nav class="sw-tabs" aria-label="<?php echo esc_attr( $t( 'Familias', 'Families' ) ); ?>">
            <div class="sw-wrap">
                <a href="#todos" class="on"><?php echo esc_html( $t( 'Todos', 'All' ) ); ?><em><?php echo (int) $count; ?></em></a>
                <?php foreach ( $families as $fkey => $family ) : ?>
                    <a href="#<?php echo esc_attr( $fkey ); ?>"><?php echo esc_html( $is_en ? $family['en'] : $family['es'] ); ?><em><?php echo count( $by_family[ $fkey ] ?? [] ); ?></em></a>
                <?php endforeach; ?>
            </div>
        </nav>

        <div class="sw-wrap" id="todos">
            <?php if ( isset( $new['eclipse'], $modules['eclipse'] ) ) : ?>
                <a class="sw-nov" href="<?php echo esc_url( animatek_vcv_module_url( $modules['eclipse'], $is_en ) ); ?>">
                    <div class="im"><img src="<?php echo esc_url( $catalog['eclipse']['shot'] ); ?>" alt=""><img src="<?php echo esc_url( $catalog['eclipse-pitch']['shot'] ); ?>" alt=""></div>
                    <div>
                        <span class="sw-nuevo"><?php echo esc_html( sprintf( $t( 'Nuevo en %s', 'New in %s' ), $version ) ); ?></span>
                        <h2>ECLIPSE <?php echo esc_html( $t( 'y', 'and' ) ); ?> ECLIPSE PITCH</h2>
                        <p><?php echo esc_html( $t( 'Dos ritmos euclídeos en un círculo, y notas en escala con el expansor pegado a la derecha.', 'Two Euclidean rhythms in one circle, and notes in a scale with the expander glued to its right.' ) ); ?></p>
                    </div>
                    <span class="sw-btn azul"><?php echo esc_html( $t( 'Ver ECLIPSE', 'See ECLIPSE' ) ); ?> →</span>
                </a>
            <?php endif; ?>

            <?php foreach ( $families as $fkey => $family ) : ?>
                <section class="sw-fam" id="<?php echo esc_attr( $fkey ); ?>">
                    <h2><?php echo esc_html( $is_en ? $family['en'] : $family['es'] ); ?></h2>
                    <p class="sub"><?php echo esc_html( $is_en ? $family['sub_en'] : $family['sub_es'] ); ?></p>
                    <div class="sw-grid">
                        <?php foreach ( $by_family[ $fkey ] ?? [] as $key => $item ) { animatek_vcv_card( $key, $item, $modules, $is_en ); } ?>
                    </div>
                </section>
            <?php endforeach; ?>

            <section class="sw-combo">
                <h2><?php echo esc_html( $t( 'Juntos suenan mejor', 'Better together' ) ); ?></h2>
                <p class="sub"><?php echo esc_html( $t( 'Tres maneras de empezar con varios módulos a la vez.', 'Three ways to start with several modules at once.' ) ); ?></p>
                <div class="sw-cg">
                    <?php foreach ( $combos as [ $keys, $title, $text ] ) : ?>
                        <div class="sw-cb">
                            <div class="im" aria-hidden="true">
                                <?php foreach ( $keys as $key ) : ?><img src="<?php echo esc_url( $catalog[ $key ]['shot'] ); ?>" alt="" loading="lazy"><?php endforeach; ?>
                            </div>
                            <b><?php echo esc_html( $title ); ?></b>
                            <p><?php echo esc_html( $text ); ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <div class="sw-pie">
                <span><?php echo wp_kses( $t( '¿Empiezas con VCV Rack? El <b>VCV Rack Lab</b> es una guía gratis desde cero.', 'New to VCV Rack? The <b>VCV Rack Lab</b> is a free guide from scratch.' ), [ 'b' => [] ] ); ?></span>
                <a class="sw-btn sec" href="<?php echo esc_url( home_url( '/vcvrack-lab/' ) ); ?>"><?php echo esc_html( $t( 'Ir al VCV Rack Lab', 'Go to the VCV Rack Lab' ) ); ?> →</a>
            </div>
        </div>
    </main>
    <?php
}

/** La ficha de un módulo: la de las páginas virtuales y la de UNIT-D, APC40 CTRL y BLANK 3. */
function animatek_vcv_ficha_render( string $key, string $locale = 'es' ): void {
    $modules = animatek_vcv_modules_data();
    $catalog = animatek_vcv_catalog();
    $module  = $modules[ $key ] ?? null;
    $item    = $catalog[ $key ] ?? null;

    if ( ! $module || ! $item ) {
        return;
    }

    $is_en = 'en' === $locale;
    $t     = static fn( string $es, string $en ): string => $is_en ? $en : $es;

    if ( $is_en ) {
        $module = array_replace( $module, animatek_vcv_module_en_copy( $key ) );
    } elseif ( ! empty( $module['manual_url_es'] ) ) {
        $module['manual_url'] = $module['manual_url_es'];
    }

    $families = animatek_vcv_families();
    $family   = $families[ $item['family'] ];
    $fam_name = $is_en ? $family['en'] : $family['es'];
    $glued    = animatek_vcv_glued( $key );
    $pair     = animatek_vcv_pairs()[ $key ] ?? '';
    $cat_url  = animatek_vcv_category_url( $is_en );
    $other    = animatek_vcv_module_url( $modules[ $key ], ! $is_en );
    $features = $module['features'] ?? [];
    $inputs   = $module['inputs'] ?? [];
    $outputs  = $module['outputs'] ?? [];

    $chips = [
        $item['hp'] . ' HP',
        $fam_name,
        $t( 'Gratis', 'Free' ),
        'v' . animatek_vcv_plugin_version(),
    ];

    $siblings = array_filter(
        $catalog,
        static fn( $other_item, $other_key ) => $other_item['family'] === $item['family'] && $other_key !== $key && isset( $modules[ $other_key ] ),
        ARRAY_FILTER_USE_BOTH
    );

    animatek_software_styles();
    ?>
    <main id="primary" class="atk-sw">
        <div class="sw-wrap">
            <div class="sw-top">
                <nav aria-label="<?php echo esc_attr( $t( 'Ruta', 'Breadcrumb' ) ); ?>">
                    <a href="<?php echo esc_url( home_url( $is_en ? '/software-eng/' : '/software/' ) ); ?>">Software</a> ›
                    <a href="<?php echo esc_url( $cat_url ); ?>">VCV Rack</a> ›
                    <a href="<?php echo esc_url( $cat_url . '#' . $item['family'] ); ?>"><?php echo esc_html( $fam_name ); ?></a>
                </nav>
                <a class="sw-lang" href="<?php echo esc_url( $other ); ?>" hreflang="<?php echo $is_en ? 'es' : 'en'; ?>"><?php echo $is_en ? 'ES' : 'EN'; ?></a>
            </div>

            <section class="sw-ficha<?php echo $item['hp'] > 20 ? ' ancha' : ''; ?>">
                <div class="sw-foto<?php echo $item['hp'] > 20 ? ' ancha' : ''; ?>">
                    <?php foreach ( $glued as $g ) : ?>
                        <img src="<?php echo esc_url( $catalog[ $g ]['shot'] ); ?>" alt="<?php echo esc_attr( $g === $key ? ( $module['alt'] ?? $item['name'] ) : $catalog[ $g ]['name'] ); ?>">
                    <?php endforeach; ?>
                </div>
                <div>
                    <span class="sw-kicker azul">VCV Rack · <?php echo esc_html( $fam_name ); ?></span>
                    <?php if ( $item['new'] ) : ?><span class="sw-nuevo"><?php echo esc_html( $t( 'Nuevo', 'New' ) ); ?></span><?php endif; ?>
                    <h1><?php echo esc_html( $item['name'] ); ?></h1>
                    <p class="lead"><?php echo esc_html( rtrim( $is_en ? $item['short_en'] : $item['short_es'], '.' ) ); ?></p>
                    <p class="intro"><?php echo esc_html( $module['intro'] ); ?></p>
                    <div class="sw-chips">
                        <?php foreach ( $chips as $chip ) : ?><span><?php echo esc_html( $chip ); ?></span><?php endforeach; ?>
                    </div>
                    <div class="sw-ctas">
                        <a class="sw-btn azul" href="<?php echo esc_url( $module['library_url'] ); ?>"><?php echo esc_html( $t( 'Añadir desde la VCV Library', 'Add from the VCV Library' ) ); ?></a>
                        <?php if ( ! empty( $module['manual_url'] ) ) : ?>
                            <a class="sw-btn sec" href="<?php echo esc_url( $module['manual_url'] ); ?>"><?php echo esc_html( $t( 'Manual', 'Manual' ) ); ?></a>
                        <?php endif; ?>
                        <a class="sw-btn sec" href="<?php echo esc_url( $module['source_url'] ?? 'https://github.com/animatek/UZZ-VCV-RACK' ); ?>">GitHub</a>
                    </div>
                </div>
            </section>

            <?php if ( $features ) : ?>
                <section class="sw-bloque">
                    <h2><?php echo esc_html( ! empty( $module['features_title'] ) ? $module['features_title'] : $t( 'Qué hace', 'What it does' ) ); ?></h2>
                    <div class="sw-puntos">
                        <?php foreach ( $features as [ $title, $text ] ) : ?>
                            <div><b><?php echo esc_html( $title ); ?></b><p><?php echo esc_html( $text ); ?></p></div>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endif; ?>

            <?php if ( $inputs || $outputs ) : ?>
                <section class="sw-bloque">
                    <h2><?php echo esc_html( $t( 'En el panel', 'On the panel' ) ); ?></h2>
                    <div class="sw-io">
                        <?php foreach ( [ [ $t( 'Entradas', 'Inputs' ), $inputs ], [ $t( 'Salidas', 'Outputs' ), $outputs ] ] as [ $label, $ports ] ) : ?>
                            <?php if ( $ports ) : ?>
                                <div><h3><?php echo esc_html( $label ); ?></h3><?php foreach ( $ports as $port ) : ?><span><?php echo esc_html( $port ); ?></span><?php endforeach; ?></div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endif; ?>

            <?php if ( ! empty( $module['video_url'] ) ) : ?>
                <section class="sw-bloque">
                    <div class="sw-video">
                        <iframe src="<?php echo esc_url( str_replace( 'www.youtube.com', 'www.youtube-nocookie.com', $module['video_url'] ) ); ?>" title="<?php echo esc_attr( $module['video_title'] ?? '' ); ?>" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                        <div>
                            <p>&ldquo;<?php echo esc_html( $module['video_quote'] ?? '' ); ?>&rdquo;</p>
                            <span class="sw-kicker"><?php echo esc_html( $module['video_date'] ?? '' ); ?></span>
                        </div>
                    </div>
                </section>
            <?php endif; ?>

            <?php if ( ! empty( $module['course'] ) ) : ?>
                <section class="sw-bloque">
                    <a class="sw-par" href="<?php echo esc_url( home_url( $module['course']['url'] ) ); ?>">
                        <img src="<?php echo esc_url( $module['course']['image'] ); ?>" alt="" loading="lazy" class="sw-curso">
                        <div>
                            <span class="sw-kicker azul"><?php echo esc_html( $t( 'Curso gratis', 'Free course' ) ); ?></span>
                            <b><?php echo esc_html( sprintf( $t( 'Aprende %s paso a paso →', 'Learn %s step by step →' ), $item['name'] ) ); ?></b>
                            <p><?php echo esc_html( $t( 'De cero a improvisar patrones complejos, en directo o en el estudio.', 'From scratch to improvising complex patterns, live or in the studio.' ) ); ?></p>
                        </div>
                    </a>
                </section>
            <?php endif; ?>

            <?php if ( $pair && isset( $modules[ $pair ], $catalog[ $pair ] ) ) : ?>
                <section class="sw-bloque" id="<?php echo esc_attr( $pair ); ?>">
                    <h2><?php echo esc_html( $t( 'Va mejor con', 'Goes well with' ) ); ?></h2>
                    <a class="sw-par" href="<?php echo esc_url( animatek_vcv_module_url( $modules[ $pair ], $is_en ) ); ?>">
                        <img src="<?php echo esc_url( $catalog[ $pair ]['shot'] ); ?>" alt="" loading="lazy">
                        <div>
                            <b><?php echo esc_html( $catalog[ $pair ]['name'] ); ?> →</b>
                            <p><?php echo esc_html( $is_en ? $catalog[ $pair ]['short_en'] : $catalog[ $pair ]['short_es'] ); ?></p>
                        </div>
                    </a>
                </section>
            <?php endif; ?>

            <section class="sw-bloque">
                <p class="sw-texto" style="margin:0"><?php echo esc_html( $t( '¿Empiezas con VCV Rack? El VCV Rack Lab es una guía gratis, de la primera conexión a patches complejos.', 'New to VCV Rack? The VCV Rack Lab is a free guide (in Spanish), from the first cable to complex patches.' ) ); ?>
                    <a style="color:var(--sw-sky);font-weight:700" href="<?php echo esc_url( home_url( '/vcvrack-lab/' ) ); ?>"><?php echo esc_html( $t( 'Entrar al Lab →', 'Open the Lab →' ) ); ?></a></p>
            </section>

            <?php if ( $siblings ) : ?>
                <section class="sw-bloque sw-fin">
                    <h2><?php echo esc_html( sprintf( $t( 'Más en %s', 'More in %s' ), $fam_name ) ); ?></h2>
                    <div class="sw-mas">
                        <?php foreach ( $siblings as $skey => $sitem ) : ?>
                            <a href="<?php echo esc_url( animatek_vcv_module_url( $modules[ $skey ], $is_en ) ); ?>">
                                <img src="<?php echo esc_url( $sitem['shot'] ); ?>" alt="" loading="lazy">
                                <b><?php echo esc_html( $sitem['name'] ); ?></b>
                            </a>
                        <?php endforeach; ?>
                        <a href="<?php echo esc_url( $cat_url ); ?>"><b><?php echo esc_html( sprintf( $t( 'Ver los %d módulos →', 'See all %d modules →' ), count( $catalog ) ) ); ?></b></a>
                    </div>
                </section>
            <?php else : ?>
                <div class="sw-fin"></div>
            <?php endif; ?>
        </div>
    </main>
    <?php
}

/** La fila de arriba de una página de software: la ruta y el botón de idioma. */
function animatek_software_top( array $trail, string $other_url, bool $is_en ): void {
    ?>
    <div class="sw-top">
        <nav aria-label="<?php echo esc_attr( $is_en ? 'Breadcrumb' : 'Ruta' ); ?>">
            <?php foreach ( $trail as $n => [ $label, $url ] ) : ?>
                <?php echo $n > 0 ? ' › ' : ''; ?><?php if ( $url ) : ?><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a><?php else : ?><span aria-current="page"><?php echo esc_html( $label ); ?></span><?php endif; ?>
            <?php endforeach; ?>
        </nav>
        <?php if ( '' !== $other_url ) : ?>
            <a class="sw-lang" href="<?php echo esc_url( $other_url ); ?>" hreflang="<?php echo $is_en ? 'es' : 'en'; ?>"><?php echo $is_en ? 'ES' : 'EN'; ?></a>
        <?php endif; ?>
    </div>
    <?php
}

/** «Título - texto» o «Título: texto» → [título, texto]; si no hay separador, título vacío. */
function animatek_software_split( string $item ): array {
    foreach ( [ ' - ', ': ' ] as $sep ) {
        $pos = strpos( $item, $sep );
        if ( false !== $pos && $pos < 70 ) {
            return [ substr( $item, 0, $pos ), substr( $item, $pos + strlen( $sep ) ) ];
        }
    }
    return [ '', $item ];
}

/** Una lista con el título de cada elemento en negrita. */
function animatek_software_list( array $items, string $class = 'sw-lista' ): void {
    echo '<ul class="' . esc_attr( $class ) . '">';
    foreach ( $items as $item ) {
        [ $title, $text ] = animatek_software_split( $item );
        echo '<li>' . ( $title ? '<b>' . esc_html( $title ) . '.</b> ' : '' ) . esc_html( $text ) . '</li>';
    }
    echo '</ul>';
}
