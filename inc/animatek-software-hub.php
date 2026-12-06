<?php
/**
 * /software/ y /software-eng/: cuatro puertas, una por instrumento, y lo último publicado.
 * VCV Rack lleva a su categoría (/software/vcv-rack/); las demás van directas al producto
 * mientras tengan uno o dos. Cada producto sale una sola vez.
 */
function animatek_software_hub_render( string $locale = 'es' ): void {
    if ( ! function_exists( 'animatek_vcv_modules_data' ) ) {
        require_once get_theme_file_path( 'inc/animatek-vcv-module-template.php' );
    }

    $is_en   = 'en' === $locale;
    $suffix  = $is_en ? '-eng' : '';
    $t       = static fn( string $es, string $en ): string => $is_en ? $en : $es;
    $catalog = animatek_vcv_catalog();
    $modules = animatek_vcv_modules_data();
    $vcv_url = animatek_vcv_category_url( $is_en );

    $nme_url = home_url( '/animatek-nme' . $suffix . '/' );
    $g1_url  = home_url( '/g1-emu' . $suffix . '/' );
    $fm1_url = home_url( '/atek303-fm1' . $suffix . '/' );
    $uzz_url = home_url( '/ultimate-ztep-zequencer' . $suffix . '/' );

    $doors = [
        [
            'url'   => $nme_url,
            'image' => 'https://animatek.net/wp-content/uploads/2026/11/ANME-26.webp',
            'meta'  => $t( 'Editor y emulador', 'Editor and emulator' ),
            'title' => 'Nord Modular G1',
            'text'  => $t( 'Animatek NME, el editor moderno (19 €).', 'Animatek NME, the modern editor (€19).' ),
            'also'  => [ $g1_url, $t( 'G1-Emu, el emulador (gratis) →', 'G1-Emu, the emulator (free) →' ) ],
        ],
        [
            'url'   => $vcv_url,
            'mods'  => [ 'eclipse', 'eclipse-pitch', 'atek303', 'adsrtek', 'filtertek', 'cap' ],
            'meta'  => sprintf( $t( '%d módulos · gratis', '%d modules · free' ), count( $catalog ) ),
            'title' => 'VCV Rack',
            'text'  => $t( 'Secuenciadores, sonido, MIDI a CV y paneles.', 'Sequencers, sound, MIDI to CV and panels.' ),
        ],
        [
            'url'   => $fm1_url,
            'image' => get_theme_file_uri( 'images/atek303-fm1-seq.png' ),
            'meta'  => $t( 'Firmware · gratis', 'Firmware · free' ),
            'title' => 'M-VAVE FM-1',
            'text'  => $t( 'ATEK303: voz acid y patrones dentro del FM-1.', 'ATEK303: an acid voice and patterns inside the FM-1.' ),
        ],
        [
            'url'   => $uzz_url,
            'image' => 'https://animatek.net/wp-content/uploads/2017/08/screenshot.png',
            'meta'  => $t( 'Max for Live · 10 €', 'Max for Live · €10' ),
            'title' => 'Ableton Live',
            'text'  => $t( 'UZZ: 16 pasos con matriz de modulación.', 'UZZ: 16 steps with a modulation matrix.' ),
        ],
    ];

    // Lo último publicado: se cambia a mano al sacar algo nuevo.
    $latest = [
        [ $nme_url, 'https://animatek.net/wp-content/uploads/2026/11/ANME-26.webp', false, 'Animatek NME 0.29', $t( 'Aspecto limpio y atajos a tu gusto · 6 dic', 'A cleaner look and your own shortcuts · 6 Dec' ) ],
        [ animatek_vcv_module_url( $modules['eclipse'], $is_en ), $catalog['eclipse']['shot'], true, 'ECLIPSE ' . $t( 'y', 'and' ) . ' ECLIPSE PITCH', $t( 'Nuevos en VCV Rack', 'New in VCV Rack' ) . ' · ' . animatek_vcv_plugin_version() ],
        [ $fm1_url, get_theme_file_uri( 'images/atek303-fm1-seq.png' ), false, $t( 'ATEK303 para FM-1', 'ATEK303 for FM-1' ) . ' 1.6.1', $t( 'Editor web y CUTOFF MIN · 1 dic', 'Web editor and CUTOFF MIN · 1 Dec' ) ],
    ];

    animatek_software_styles();
    ?>
    <main id="primary" class="atk-sw">
        <div class="sw-wrap">
            <div class="sw-top">
                <span></span>
                <a class="sw-lang" href="<?php echo esc_url( home_url( $is_en ? '/software/' : '/software-eng/' ) ); ?>" hreflang="<?php echo $is_en ? 'es' : 'en'; ?>"><?php echo $is_en ? 'ES' : 'EN'; ?></a>
            </div>

            <section class="sw-head">
                <span class="sw-kicker">Animatek · Software</span>
                <h1>Software</h1>
                <p><?php echo esc_html( $t( 'Secuenciadores, módulos, editores y emuladores creados por Animatek, para VCV Rack, Ableton Live, el Clavia Nord Modular G1 y el M-VAVE FM-1.', 'Sequencers, modules, editors and emulators made by Animatek, for VCV Rack, Ableton Live, the Clavia Nord Modular G1 and the M-VAVE FM-1.' ) ); ?></p>
            </section>

            <section class="sw-puertas">
                <?php foreach ( $doors as $door ) : ?>
                    <div class="sw-pu">
                        <?php if ( ! empty( $door['mods'] ) ) : ?>
                            <div class="sw-mods" aria-hidden="true">
                                <?php foreach ( $door['mods'] as $key ) : ?><img src="<?php echo esc_url( $catalog[ $key ]['shot'] ); ?>" alt=""><?php endforeach; ?>
                            </div>
                        <?php else : ?>
                            <img src="<?php echo esc_url( $door['image'] ); ?>" alt="" loading="lazy">
                        <?php endif; ?>
                        <a class="sw-stretch" href="<?php echo esc_url( $door['url'] ); ?>" aria-label="<?php echo esc_attr( $door['title'] ); ?>"></a>
                        <div class="sw-tx">
                            <small><?php echo esc_html( $door['meta'] ); ?></small>
                            <h2><?php echo esc_html( $door['title'] ); ?></h2>
                            <p><?php echo esc_html( $door['text'] ); ?></p>
                            <?php if ( ! empty( $door['also'] ) ) : ?>
                                <a class="sw-also" href="<?php echo esc_url( $door['also'][0] ); ?>"><?php echo esc_html( $door['also'][1] ); ?></a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </section>

            <section class="sw-ult">
                <h2><?php echo esc_html( $t( 'Lo último', 'Latest' ) ); ?></h2>
                <div class="sw-g">
                    <?php foreach ( $latest as [ $url, $image, $is_module, $title, $text ] ) : ?>
                        <a href="<?php echo esc_url( $url ); ?>"<?php echo $is_module ? ' class="m"' : ''; ?>>
                            <img src="<?php echo esc_url( $image ); ?>" alt="" loading="lazy">
                            <div><b><?php echo esc_html( $title ); ?></b><span><?php echo esc_html( $text ); ?></span></div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </section>
        </div>
    </main>
    <script>
    // Las anclas de la página anterior siguen llevando a su sitio.
    (function () {
        var destinos = <?php echo wp_json_encode( [ 'vcv-rack' => $vcv_url, 'animatek-nme' => $nme_url, 'max-for-live' => $uzz_url ] ); ?>;
        var ancla = window.location.hash.replace('#', '');
        if (destinos[ancla]) { window.location.replace(destinos[ancla]); }
    })();
    </script>
    <?php
}
