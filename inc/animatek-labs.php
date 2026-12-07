<?php
/**
 * Los Labs: /labs/ (tres puertas) y el bloque «Empieza gratis» de la portada.
 * Mismo estilo que Software (animatek_software_styles). Los Labs son solo en español.
 * Al abrir un Lab nuevo se añade aquí y sale en los dos sitios a la vez.
 */

if ( ! function_exists( 'animatek_software_styles' ) ) {
    require_once __DIR__ . '/animatek-vcv-module-template.php';
}

function animatek_labs(): array {
    return [
        'vcv'    => [
            'url'   => home_url( '/vcvrack-lab/' ),
            'mods'  => [ 'atek303', 'eclipse', 'adsrtek', 'filtertek', 'cap' ],
            'meta'  => 'Starter Pack v2.0',
            'title' => 'VCV Rack Lab',
            'text'  => 'Síntesis modular desde la primera conexión hasta patches complejos, con patches para descargar.',
        ],
        'bitwig' => [
            'url'   => home_url( '/bitwig-lab/' ),
            'image' => 'https://animatek.net/wp-content/uploads/2026/05/Macros.webp',
            'meta'  => 'Starter Pack',
            'title' => 'Bitwig Lab',
            'text'  => 'Bitwig desde cero: el Dashboard, la ventana principal y tus primeros patches en The Grid.',
        ],
        'fm1'    => [
            'url'   => home_url( '/fm1-lab/' ),
            'image' => get_theme_file_uri( 'images/atek303-fm1-web.png' ),
            'meta'  => 'Starter Pack v1.0',
            'title' => 'FM-1 Lab',
            'text'  => 'Cambiar de firmware del M-VAVE FM-1 sin miedo, los que merecen la pena y cómo rescatarlo.',
        ],
    ];
}

/** El fondo de una puerta: la foto, o el montaje de módulos del VCV Rack Lab. */
function animatek_lab_visual( array $lab ): void {
    if ( ! empty( $lab['mods'] ) ) {
        $catalog = animatek_vcv_catalog();
        echo '<div class="sw-mods" aria-hidden="true">';
        foreach ( $lab['mods'] as $key ) {
            echo '<img src="' . esc_url( $catalog[ $key ]['shot'] ) . '" alt="">';
        }
        echo '</div>';
        return;
    }
    echo '<img src="' . esc_url( $lab['image'] ) . '" alt="" loading="lazy">';
}

function animatek_labs_render(): void {
    animatek_software_styles();
    ?>
    <main id="primary" class="atk-sw">
        <div class="sw-wrap">
            <?php animatek_software_top( [ [ 'Inicio', home_url( '/' ) ], [ 'Labs', '' ] ], '', false ); ?>

            <section class="sw-head">
                <span class="sw-kicker">Animatek · Labs</span>
                <h1>Labs</h1>
                <p>Guías completas y gratis para empezar de cero: qué es cada cosa, por dónde empezar y patches para descargar. Se abren con tu email.</p>
            </section>

            <section class="sw-puertas tres">
                <?php foreach ( animatek_labs() as $lab ) : ?>
                    <div class="sw-pu">
                        <?php animatek_lab_visual( $lab ); ?>
                        <a class="sw-stretch" href="<?php echo esc_url( $lab['url'] ); ?>" aria-label="<?php echo esc_attr( $lab['title'] ); ?>"></a>
                        <div class="sw-tx">
                            <small><?php echo esc_html( $lab['meta'] ); ?> · gratis</small>
                            <h2><?php echo esc_html( $lab['title'] ); ?></h2>
                            <p><?php echo esc_html( $lab['text'] ); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </section>

            <section class="sw-bloque">
                <h2>Cómo funciona</h2>
                <ol class="sw-pasos tres">
                    <li><b>Elige un Lab</b><p>El del programa o el aparato con el que empiezas.</p></li>
                    <li><b>Deja tu email</b><p>Es lo único que se pide. Te das de baja con un clic.</p></li>
                    <li><b>Entra cuando quieras</b><p>La guía se queda abierta en ese navegador y la vamos ampliando.</p></li>
                </ol>
            </section>

            <section class="sw-bloque sw-fin">
                <div class="sw-banda">
                    <div>
                        <h2>¿No sabes por cuál empezar?</h2>
                        <p>Tres preguntas y te digo qué Lab, qué vídeos y en qué orden.</p>
                    </div>
                    <div class="sw-ctas"><a class="sw-btn azul" href="<?php echo esc_url( home_url( '/empezar/' ) ); ?>">Por dónde empiezo →</a></div>
                </div>
            </section>
        </div>
    </main>
    <?php
}

/** «Empieza gratis»: los Labs en la portada, en pequeño. */
function animatek_labs_home_block(): void {
    animatek_software_styles();
    ?>
    <section class="atk-sw sw-labs-home" aria-labelledby="labs-home">
        <div class="sw-wrap">
            <div class="sw-labs-cab">
                <div>
                    <span class="sw-kicker">Labs · gratis</span>
                    <h2 id="labs-home">Empieza gratis</h2>
                    <p>Guías completas para empezar de cero, con patches para descargar.</p>
                </div>
                <a class="sw-btn sec" href="<?php echo esc_url( home_url( '/labs/' ) ); ?>">Ver los Labs →</a>
            </div>
            <div class="sw-puertas tres baja">
                <?php foreach ( animatek_labs() as $lab ) : ?>
                    <div class="sw-pu">
                        <?php animatek_lab_visual( $lab ); ?>
                        <a class="sw-stretch" href="<?php echo esc_url( $lab['url'] ); ?>" aria-label="<?php echo esc_attr( $lab['title'] ); ?>"></a>
                        <div class="sw-tx">
                            <small><?php echo esc_html( $lab['meta'] ); ?></small>
                            <h3><?php echo esc_html( $lab['title'] ); ?></h3>
                            <p><?php echo esc_html( $lab['text'] ); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php
}

/**
 * La cabecera de un Lab, como las fichas de software: ruta, título, texto, pastillas e imagen.
 * Lleva la clase animatek-hero-section para que la impresión del PDF la siga reconociendo.
 *
 * @param array $a name, kicker, title, version, lead, chips, image, image_alt.
 */
function animatek_lab_hero( array $a ): void {
    animatek_software_styles();
    ?>
    <div class="atk-sw animatek-hero-section">
        <div class="sw-wrap">
            <?php animatek_software_top( [ [ 'Inicio', home_url( '/' ) ], [ 'Labs', home_url( '/labs/' ) ], [ $a['name'], '' ] ], '', false ); ?>
            <section class="sw-split sw-lab">
                <div>
                    <span class="sw-kicker azul"><?php echo esc_html( $a['kicker'] ); ?></span>
                    <h1><?php echo esc_html( $a['title'] ); ?><?php if ( ! empty( $a['version'] ) ) : ?> <span style="color:var(--sw-sky)"><?php echo esc_html( $a['version'] ); ?></span><?php endif; ?></h1>
                    <p class="intro"><?php echo esc_html( $a['lead'] ); ?></p>
                    <?php if ( ! empty( $a['chips'] ) ) : ?>
                        <div class="sw-chips"><?php foreach ( $a['chips'] as $chip ) : ?><span><?php echo esc_html( $chip ); ?></span><?php endforeach; ?></div>
                    <?php endif; ?>
                </div>
                <figure>
                    <img src="<?php echo esc_url( $a['image'] ); ?>" alt="<?php echo esc_attr( $a['image_alt'] ); ?>" fetchpriority="high">
                </figure>
            </section>
        </div>
    </div>
    <?php
}

/**
 * La capa de estilo de los Labs: el contenido sigue escrito con Tailwind en cada plantilla, y esto lo pasa
 * al aspecto de las cuatro puertas sin reescribirlo. Solo en pantalla: el PDF del FM-1 Lab sale de
 * imprimir la página y se queda como estaba. Va acotado a .atk-lab y con html[data-theme] delante
 * para ganar a dark.css, que fuerza fondos y colores con !important.
 */
function animatek_labs_skin(): void {
    static $done = false;
    if ( $done ) {
        return;
    }
    $done = true;
    ?>
    <style id="animatek-labs-skin">
    @media screen{
    html[data-theme] .atk-lab{background:#070B14!important;color:#E5E7EB;padding-bottom:40px}
    html[data-theme] .atk-lab #locked-content{font-size:18px;line-height:1.6;max-width:1200px;margin:0 auto}
    html[data-theme] .atk-lab #locked-content > .absolute{background:linear-gradient(rgba(7,11,20,0),#070B14)!important}

    /* Las secciones dejan de ser cajas: una línea arriba y aire */
    html[data-theme] .atk-lab section[id^="seccion-"],html[data-theme] .atk-lab section#descargas{max-width:1200px;padding-left:24px;padding-right:24px;margin-bottom:0!important}
    html[data-theme] .atk-lab #locked-content section[id^="seccion-"] > div.rounded-\[1\.75rem\],
    html[data-theme] .atk-lab #locked-content section#descargas > div.rounded-\[1\.75rem\],
    html[data-theme] .atk-lab #locked-content > section > .grid > article{background:transparent!important;border:0!important;border-top:1px solid #1E293B!important;border-radius:0!important;box-shadow:none!important;padding:56px 0!important;overflow:visible!important}
    html[data-theme] .atk-lab #locked-content > section{padding-top:0!important;padding-bottom:0!important}

    /* Títulos en blanco y más grandes */
    html[data-theme] .atk-lab h2{color:#fff!important;font-weight:900!important;letter-spacing:-.02em;font-size:clamp(28px,3.4vw,36px)!important;line-height:1.15!important}
    html[data-theme] .atk-lab h3,html[data-theme] .atk-lab h4{color:#fff!important}

    /* Tarjetas de dentro, con los colores de las puertas */
    html[data-theme] .atk-lab #locked-content .bg-white,
    html[data-theme] .atk-lab #locked-content .bg-slate-50,
    html[data-theme] .atk-lab #locked-content .bg-slate-100,
    html[data-theme] .atk-lab #locked-content .dark\:bg-slate-800\/40,
    html[data-theme] .atk-lab #locked-content .dark\:bg-slate-900,
    html[data-theme] .atk-lab #locked-content .dark\:bg-slate-800{background-color:#0F172A!important}
    html[data-theme] .atk-lab #locked-content [class*="border-slate-"],html[data-theme] .atk-lab #locked-content [class*="dark:border-white"],html[data-theme] .atk-lab #locked-content [class*="dark:border-slate"]{border-color:#1E293B!important}
    html[data-theme] .atk-lab #locked-content .rounded-xl,html[data-theme] .atk-lab #locked-content .rounded-2xl{border-radius:16px}

    /* Letra: más grande y más clara */
    html[data-theme] .atk-lab #locked-content .text-sm{font-size:16px!important;line-height:1.55!important}
    html[data-theme] .atk-lab #locked-content .text-xs{font-size:14px!important;line-height:1.5!important}
    html[data-theme] .atk-lab #locked-content .text-slate-600,html[data-theme] .atk-lab #locked-content .text-slate-700,html[data-theme] .atk-lab #locked-content .dark\:text-slate-300,html[data-theme] .atk-lab #locked-content .text-gray-600{color:#CBD5E1!important}
    html[data-theme] .atk-lab #locked-content .text-slate-500,html[data-theme] .atk-lab #locked-content .dark\:text-slate-400{color:#94A3B8!important}
    html[data-theme] .atk-lab #locked-content .text-slate-900,html[data-theme] .atk-lab #locked-content .text-slate-800{color:#fff!important}

    /* El formulario del bloqueo, centrado sobre el fondo */
    html[data-theme] .atk-lab #locker-gate{margin-top:8px}
    .atk-sw .sw-split.sw-lab{grid-template-columns:minmax(0,1.15fr) minmax(0,.85fr)}
    .atk-sw .sw-split.sw-lab h1{font-size:clamp(40px,5vw,60px)}
    @media (max-width:1000px){.atk-sw .sw-split.sw-lab{grid-template-columns:minmax(0,1fr)}}
    @media (max-width:640px){html[data-theme] .atk-lab #locked-content section[id^="seccion-"] > div.rounded-\[1\.75rem\],html[data-theme] .atk-lab #locked-content > section > .grid > article{padding:40px 0!important}}
    }
    </style>
    <?php
}
