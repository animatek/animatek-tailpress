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
