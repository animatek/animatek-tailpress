<?php
/**
 * Página de UZZ para Max for Live (Ultimate ZTEP Zequencer), en español e inglés.
 *
 * El marcado se escribe una vez y el texto vive en un diccionario:
 *
 *     animatek_ztep_m4l_render( 'es' );   // page-ultimate-ztep-zequencer.php
 *     animatek_ztep_m4l_render( 'en' );   // …-eng.php
 *
 * UZZ para VCV Rack ya no vive aquí: usa la ficha del catálogo
 * (animatek_vcv_ficha_render en inc/animatek-vcv-catalog.php), en su dirección de siempre.
 *
 * Para cambiar un texto se toca el diccionario de abajo, en el idioma que sea.
 *
 * @package Animatek
 */

defined( 'ABSPATH' ) || exit;

/**
 * Devuelve un traductor: una función que dada una clave da el texto del idioma.
 *
 * @param array  $textos Diccionario clave => ['es'=>…, 'en'=>…].
 * @param string $locale 'es' o 'en'.
 *
 * @return callable(string):string
 */
function animatek_ztep_traductor( array $textos, string $locale ): callable {
	return static function ( string $clave ) use ( $textos, $locale ): string {
		if ( ! isset( $textos[ $clave ] ) ) {
			return '';
		}
		// Si falta la traducción se cae al español antes que dejar un hueco.
		return $textos[ $clave ][ $locale ] ?? $textos[ $clave ]['es'];
	};
}

/**
 * Cabecera común: navegación entre módulos y botón de cambio de idioma.
 *
 * @param string $slug_es Slug de la versión española, sin barras.
 * @param string $locale  Idioma actual.
 */
function animatek_ztep_cabecera( string $slug_es, string $locale ): void {
	$es      = 'es' === $locale;
	$actual  = $es ? $slug_es : $slug_es . '-eng';
	$otro    = $es ? $slug_es . '-eng' : $slug_es;
	$etiqueta = $es ? 'EN' : 'ES';
	?>
            <div class="flex flex-wrap items-center gap-3">
		<?php animatek_vcv_modules_nav( $actual, $locale ); ?>
                <a href="<?php echo esc_url( home_url( '/' . $otro ) ); ?>" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white border border-slate-200 rounded-full text-xs font-semibold text-slate-700 hover:border-primary hover:text-primary transition shadow-sm">
                    <span><?php echo esc_html( $etiqueta ); ?></span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="9" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M3 12h18" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M12 3c2.5 3.5 2.5 14 0 18" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M7 5c1.5 2 1.5 12 0 14" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M17 5c-1.5 2-1.5 12 0 14" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>
            </div>
	<?php
}

/**
 * Página de UZZ para Max for Live.
 *
 * @param string $locale 'es' o 'en'.
 */
function animatek_ztep_m4l_render( string $locale = 'es' ): void {
	$textos = array(
		'm001' => array(
			'es' => 'Secuenciador de 16 pasos creado en Max for Live, con funciones aleatorias y una matriz de modulación capaz de controlar cualquier parámetro de Live. Una herramienta orientada al directo, diseñada para improvisar y generar secuencias en evolución al vuelo.',
			'en' => '16-step sequencer built in Max for Live with random functions and a modulation matrix that can control any parameter in Live. Performance-oriented to improvise and generate evolving sequences on the fly.',
		),
		'm002' => array(
			'es' => 'Interfaz UZZ Max for Live',
			'en' => 'UZZ Max for Live Interface',
		),
		'm003' => array(
			'es' => 'El cerebro de tu Live Set',
			'en' => 'The brain of your Live Set',
		),
		'm004' => array(
			'es' => 'UZZ no es solo un secuenciador más. Es una herramienta diseñada para romper bloqueos creativos. Con este dispositivo podrás crear secuencias increíbles modificando sus parámetros aleatoriamente.',
			'en' => 'UZZ is built to break creative blocks. Twist a couple of knobs and turn a basic MIDI line into a pattern with pitch, swing, probability, and modulation variations.',
		),
		'm005' => array(
			'es' => 'Además, su verdadera potencia reside en la capacidad de <strong>automatizar cualquier parámetro de Ableton</strong> utilizando su matriz de modulaciones. Convierte una secuencia MIDI simple en una estructura compleja de cambios tímbricos y rítmicos.',
			'en' => 'Its real power is the ability to <strong>automate any Ableton parameter</strong> using its modulation matrix. Turn a simple MIDI loop into a complex structure of timbral and rhythmic changes.',
		),
		'm006' => array(
			'es' => 'Parámetros por paso',
			'en' => 'Per-step parameters',
		),
		'm007' => array(
			'es' => 'Pitch & Octava:</strong> rango de 0 a 12 semitonos y desplazamiento de -2 a +2 octavas por paso.',
			'en' => 'Pitch & Octave:</strong> 0 to 12 semitones and -2 to +2 octaves per step.',
		),
		'm008' => array(
			'es' => 'Velocidad & Duración:</strong> ajuste dinámico de velocity (0-127) y duración de nota (128n a 2n).',
			'en' => 'Velocity & Duration:</strong> velocity 0-127 and note lengths from 1/128 to 1/2.',
		),
		'm009' => array(
			'es' => 'Modo Play/Mute:</strong> activa o desactiva pasos individuales para crear ritmos sincopados.',
			'en' => 'Play/Mute:</strong> mute steps to build syncopated grooves.',
		),
		'm010' => array(
			'es' => 'Controles M1-M2:</strong> dos secuenciadores extra dedicados exclusivamente a modulación.',
			'en' => 'M1-M2 lanes:</strong> two extra sequencers dedicated to modulation.',
		),
		'm011' => array(
			'es' => 'Control Global',
			'en' => 'Global control',
		),
		'm012' => array(
			'es' => 'Dirección de Reproducción:</strong> Forward, Backward, Back & Forth, Random y Drunk (Ebrio).',
			'en' => 'Playback direction:</strong> Forward, Backward, Back & Forth, Random, and Drunk.',
		),
		'm013' => array(
			'es' => 'Cuantización:</strong> desde 1/2 hasta 1/32, incluyendo tresillos (Triplets) y puntillo (Dotted).',
			'en' => 'Quantization:</strong> from 1/2 to 1/32, including triplets and dotted values.',
		),
		'm014' => array(
			'es' => 'Escalas Generativas:</strong> selecciona tónica y escala (Chromática, Dórica, Mixolidia, Pentatónica, etc.).',
			'en' => 'Generative scales:</strong> pick tonic and scale (Chromatic, Dorian, Mixolydian, Pentatonic, etc.).',
		),
		'm015' => array(
			'es' => 'añade groove y humanización porcentual.',
			'en' => 'add groove and humanization by percentage.',
		),
		'm016' => array(
			'es' => 'Workflow Rápido',
			'en' => 'Fast workflow',
		),
		'm017' => array(
			'es' => 'Olvídate de guardar presets manualmente. UZZ guarda el estado al cambiar de slot. Copia y pega patrones al vuelo.',
			'en' => 'Forget manual preset saving. UZZ stores state when switching slots. Copy and paste patterns on the fly.',
		),
		'm018' => array(
			'es' => 'Envía señales de modulación desde el Tono, Velocidad, Duración o los controles M1/M2 hacia cualquier destino en Ableton o hardware externo.',
			'en' => 'Route modulation from Pitch, Velocity, Duration, or M1/M2 lanes to any destination in Ableton or external hardware.',
		),
		'm019' => array(
			'es' => '4x Mapas de Parámetros (Ableton)',
			'en' => '4x Parameter Maps (Ableton)',
		),
		'm020' => array(
			'es' => '10€',
			'en' => '€10',
		),
		'm021' => array(
			'es' => 'Versión 3.2',
			'en' => 'Version 3.2',
		),
		'm022' => array(
			'es' => 'Comprar Ahora',
			'en' => 'Buy now',
		),
		'm023' => array(
			'es' => 'Pago seguro & Descarga inmediata',
			'en' => 'Secure payment & instant download',
		),
		'm024' => array(
			'es' => 'Requisitos del Sistema',
			'en' => 'System requirements',
		),
		'm025' => array(
			'es' => 'Ableton Live 10, 11 o 12 Suite con licencia de Max for Live',
			'en' => 'Ableton Live 10, 11 or 12 Suite with a Max for Live license',
		),
		'm026' => array(
			'es' => '*Incluye versión Legacy (UZZ 2.1) compatible con Ableton 8 / Max 6.',
			'en' => '*Includes Legacy version (UZZ 2.1) compatible with Ableton 8 / Max 6.',
		),
		'm027' => array(
			'es' => 'Novedades v3.2',
			'en' => 'What\'s new v3.2',
		),
		'm028' => array(
			'es' => 'Código optimizado: 48% más ligero y rápido.',
			'en' => 'Optimized code: 48% lighter and faster.',
		),
		'm029' => array(
			'es' => 'Interfaz gráfica mejorada y menús desplegables.',
			'en' => 'Improved GUI and dropdown menus.',
		),
		'm030' => array(
			'es' => 'Ajuste automático de cuantización.',
			'en' => 'Auto-quantize adjustment.',
		),
		'm031' => array(
			'es' => 'Sistema de Copy/Paste de presets.',
			'en' => 'Copy/Paste preset system.',
		),
		'm032' => array(
			'es' => 'Compatible con Push (Bancos experimentales).',
			'en' => 'Push compatibility (experimental banks).',
		),
	);

	$t = animatek_ztep_traductor( $textos, $locale );

	require_once get_theme_file_path( 'inc/animatek-vcv-module-template.php' );
	?>

<main id="primary" class="bg-slate-200 text-slate-900">
    <section class="animatek-hero-section relative overflow-hidden px-6 sm:px-10 py-16 bg-gradient-to-br from-slate-50 via-white to-slate-100 text-slate-900 mb-[6.25rem]">
        <div class="absolute inset-0 pointer-events-none">
            <div class="absolute -left-24 -top-16 h-72 w-72 bg-primary/15 blur-3xl rounded-full"></div>
            <div class="absolute right-10 top-10 h-64 w-64 bg-cyan-300/20 blur-3xl rounded-full"></div>
            <div class="absolute -right-20 bottom-0 h-72 w-72 bg-indigo-300/20 blur-3xl rounded-full"></div>
        </div>

        <div class="max-w-7xl mx-auto space-y-6 lg:space-y-8 relative z-10">
            <?php animatek_ztep_cabecera( 'ultimate-ztep-zequencer', $locale ); ?>

            <div class="grid gap-8 lg:grid-cols-[1.05fr_0.95fr] items-center">
                <div class="space-y-5">
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold leading-tight text-slate-900">
                    UZZ <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-cyan-600">Sequencer</span>
                </h1>
                <p class="text-lg sm:text-xl text-slate-700 leading-relaxed max-w-2xl">
                    <?php echo $t('m001'); ?>
                </p>
            </div>

            <div class="relative">
                <div class="absolute inset-0 rounded-3xl bg-white/60 blur-3xl"></div>
                <div class="relative overflow-hidden rounded-3xl border border-slate-200 shadow-2xl bg-white">
                        <div class="absolute inset-x-0 top-0 h-28 bg-gradient-to-b from-primary/10 via-transparent to-transparent pointer-events-none"></div>
                        <img src="https://animatek.net/wp-content/uploads/2017/08/screenshot.png"
                             alt="<?php echo $t('m002'); ?>"
                             class="w-full aspect-video object-cover object-top">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-6 pb-20">
        <div class="grid lg:grid-cols-[1.4fr_0.9fr] gap-8 items-start">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="rounded-[1.75rem] border border-slate-200 bg-white shadow-sm p-6 sm:p-8 space-y-4 lg:col-span-2">
                    <div class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 14a1 1 0 0 1-.78-1.63l9.9-10.2a.5.5 0 0 1 .86.46l-1.92 6.02A1 1 0 0 0 13 10h7a1 1 0 0 1 .78 1.63l-9.9 10.2a.5.5 0 0 1-.86-.46l1.92-6.02A1 1 0 0 0 11 14z"/>
                        </svg>
                        <h3 class="text-2xl font-bold text-slate-900"><?php echo $t('m003'); ?></h3>
                    </div>
                    <p class="text-base sm:text-lg text-slate-700 leading-relaxed">
                        <?php echo $t('m004'); ?>
                    </p>
                    <p class="text-base sm:text-lg text-slate-700 leading-relaxed">
                        <?php echo $t('m005'); ?>
                    </p>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-7">
                    <h4 class="font-bold text-slate-900 mb-4 flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M4 21v-6m0-4V3" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M4 11a2 2 0 1 0 0-4" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M10 15H4m6-4H4" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M14 21v-3m0-4V3" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M14 17a2 2 0 1 0 0-4" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M20 15h-6m6-4h-6" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M9 6v3m0 4v8" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M9 10a2 2 0 1 0 0 4" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M15 6h-6m6 8h-6" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <?php echo $t('m006'); ?>
                    </h4>
                    <div class="grid grid-cols-1 gap-3 text-sm text-slate-700">
                        <div class="flex items-start gap-2">
                            <span class="text-primary">•</span>
                            <div><strong><?php echo $t('m007'); ?></div>
                        </div>
                        <div class="flex items-start gap-2">
                            <span class="text-primary">•</span>
                            <div><strong><?php echo $t('m008'); ?></div>
                        </div>
                        <div class="flex items-start gap-2">
                            <span class="text-primary">•</span>
                            <div><strong><?php echo $t('m009'); ?></div>
                        </div>
                        <div class="flex items-start gap-2">
                            <span class="text-primary">•</span>
                            <div><strong><?php echo $t('m010'); ?></div>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-6 sm:p-7 rounded-2xl border border-slate-200 shadow-sm">
                    <h4 class="font-bold text-slate-900 mb-4 flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="9" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M3 12h18" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M12 3c2.5 3.5 2.5 14 0 18" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M7 5c1.5 2 1.5 12 0 14" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M17 5c-1.5 2-1.5 12 0 14" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <?php echo $t('m011'); ?>
                    </h4>
                    <div class="space-y-3 text-sm text-slate-700">
                        <div class="flex items-start gap-2">
                            <span class="text-primary">•</span>
                            <div><strong><?php echo $t('m012'); ?></div>
                        </div>
                        <div class="flex items-start gap-2">
                            <span class="text-primary">•</span>
                            <div><strong><?php echo $t('m013'); ?></div>
                        </div>
                        <div class="flex items-start gap-2">
                            <span class="text-primary">•</span>
                            <div><strong><?php echo $t('m014'); ?></div>
                        </div>
                        <div class="flex items-start gap-2">
                            <span class="text-primary">•</span>
                            <div><strong>Swing:</strong> <?php echo $t('m015'); ?></div>
                        </div>
                    </div>
                    <div class="mt-4 p-4 rounded-xl border border-primary/20 bg-primary/5 shadow-sm">
                        <h5 class="text-sm font-semibold text-primary mb-2 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M4 9h6m-6 4h4m-4 4h6" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M13 5h7m-7 4h5m-5 4h7m-7 4h5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <?php echo $t('m016'); ?>
                        </h5>
                        <p class="text-sm text-slate-700 mb-0">
                            <?php echo $t('m017'); ?>
                        </p>
                    </div>
                </div>

                <div class="bg-white rounded-[1.5rem] border border-slate-200 shadow-sm p-6 sm:p-8 relative overflow-hidden lg:col-span-2">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-primary/10 rounded-full blur-3xl"></div>
                    <div class="relative z-10 space-y-3">
                        <h4 class="text-slate-900 font-bold flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="6" cy="6" r="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <circle cx="18" cy="6" r="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <circle cx="6" cy="18" r="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <circle cx="18" cy="18" r="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M8 6h8M6 8v8m12-8v8M8 18h8" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M8 8 16 16M8 16l8-8" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            Matrix Modulation
                        </h4>
                        <p class="text-sm text-slate-700 font-sans">
                            <?php echo $t('m018'); ?>
                        </p>
                        <ul class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-sm font-mono text-slate-600">
                            <li class="flex items-center gap-2"><span class="text-primary">></span> <?php echo $t('m019'); ?></li>
                            <li class="flex items-center gap-2"><span class="text-primary">></span> 2x Control Change (CC)</li>
                            <li class="flex items-center gap-2"><span class="text-primary">></span> Program Change (PC)</li>
                            <li class="flex items-center gap-2"><span class="text-primary">></span> Pitch Bend & AfterTouch</li>
                        </ul>
                    </div>
                </div>

            </div>

            <aside class="space-y-6 lg:space-y-8">
                <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-lg lg:sticky lg:top-6">
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-3xl font-bold text-slate-900"><?php echo $t('m020'); ?></span>
                        <span class="bg-green-100 text-green-700 text-xs font-bold px-2 py-1 rounded uppercase"><?php echo $t('m021'); ?></span>
                    </div>
                    <a href="https://animatek.net/pago/?line_items%5B0%5D%5Bprice_id%5D=d9000889-837b-4f7e-8a7e-3e9ca2e2259e&line_items%5B0%5D%5Bquantity%5D=1"
                       target="_blank"
                       class="block w-full text-center bg-primary hover:bg-primary/90 text-white font-bold py-4 px-6 rounded-xl transition-all transform hover:-translate-y-1 shadow-md shadow-[0_16px_30px_-22px_rgba(33,112,245,0.6)]">
                        <?php echo $t('m022'); ?>
                    </a>
                    <p class="text-xs text-slate-500 text-center mt-3 flex justify-center items-center gap-1 font-sans">
                        <i data-lucide="shield-check" class="w-3 h-3"></i> <?php echo $t('m023'); ?>
                    </p>
                </div>

                <div class="rounded-2xl overflow-hidden shadow-md border border-slate-200 bg-white">
                    <iframe width="100%" height="300" scrolling="no" frameborder="no" allow="autoplay" src="https://w.soundcloud.com/player/?url=https%3A//api.soundcloud.com/playlists/7336598&show_artwork=false&color=%232170F5&auto_play=false&hide_related=true&show_comments=false&show_user=true&show_reposts=false&show_teaser=false"></iframe>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                    <h4 class="font-bold text-slate-900 mb-4 flex items-center gap-2">
                        <i data-lucide="cpu" class="w-5 h-5 text-slate-400"></i> <?php echo $t('m024'); ?>
                    </h4>
                    <ul class="space-y-2 text-sm text-slate-700 font-sans">
                        <li class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4 text-green-500"></i> <?php echo $t('m025'); ?></li>
                        <li class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4 text-green-500"></i> Max for Live 8</li>
                        <li class="mt-3 text-xs text-slate-500 border-t border-slate-100 pt-2">
                            <?php echo $t('m026'); ?>
                        </li>
                    </ul>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-3">
                    <div class="flex items-center gap-2 text-sm font-semibold text-slate-800">
                        <i data-lucide="sparkles" class="w-4 h-4 text-primary"></i> <?php echo $t('m027'); ?>
                    </div>
                    <ul class="space-y-2 text-sm text-slate-700 list-disc pl-4 marker:text-primary font-sans">
                        <li><?php echo $t('m028'); ?></li>
                        <li><?php echo $t('m029'); ?></li>
                        <li><?php echo $t('m030'); ?></li>
                        <li><?php echo $t('m031'); ?></li>
                        <li><?php echo $t('m032'); ?></li>
                    </ul>
                </div>
            </aside>
        </div>
    </section>
</main>

	<?php
}
