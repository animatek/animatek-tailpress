<?php
/**
 * Páginas legales: textos en template-parts/legal/, con la dirección que ya tenían publicada.
 * El NIF y el domicilio se escriben en Ajustes → Generales: ni van en el código ni se dejan huecos a la vista.
 *
 * Portado de animatek-2027, que usa las mismas opciones, el mismo tipo de contenido y las mismas
 * direcciones: al cambiar de tema no se pierde nada.
 *
 * @package Animatek
 */

defined( 'ABSPATH' ) || exit;

const ANIMATEK_LEGAL_CORREO = 'javiermelgar@animatek.net';

function animatek_legales(): array {
    return [
        'condiciones-y-contratacion' => [ 'archivo' => 'condiciones', 'titulo' => 'Condiciones de compra', 'corto' => 'Condiciones' ],
        'reembolso_devoluciones'     => [ 'archivo' => 'devoluciones', 'titulo' => 'Devoluciones', 'corto' => 'Devoluciones' ],
        'politica-privacidad'        => [ 'archivo' => 'privacidad', 'titulo' => 'Aviso legal, privacidad y cookies', 'corto' => 'Aviso legal, privacidad y cookies' ],
    ];
}

function animatek_legal_actual(): array {
    $slug = is_page() ? get_post_field( 'post_name', get_queried_object_id() ) : '';
    return animatek_legales()[ $slug ] ?? [];
}

add_filter( 'template_include', static fn( $plantilla ) => animatek_legal_actual() ? get_theme_file_path( 'template-parts/legal/pagina.php' ) : $plantilla, 99 );
add_filter( 'document_title_parts', static fn( $partes ) => animatek_legal_actual() ? array_merge( $partes, [ 'title' => animatek_legal_actual()['titulo'] ] ) : $partes );
add_filter( 'rank_math/frontend/title', static fn( $titulo ) => animatek_legal_actual() ? animatek_legal_actual()['titulo'] . ' · Animatek' : $titulo );

function animatek_legal_correo(): string {
    return '<a href="mailto:' . ANIMATEK_LEGAL_CORREO . '">' . ANIMATEK_LEGAL_CORREO . '</a>';
}

/** Quién responde de la web. Los datos sin rellenar no se pintan. */
function animatek_legal_titular(): string {
    $datos = array_filter( [
        'Titular'            => 'Javier García Melgar',
        'NIF'                => get_option( 'animatek_titular_nif' ),
        'Domicilio'          => get_option( 'animatek_titular_domicilio' ),
        'Actividad'          => 'formación en producción musical y síntesis, y venta de productos digitales',
    ] );
    $html = '';
    foreach ( $datos as $campo => $valor ) {
        $html .= '<li><strong>' . esc_html( $campo ) . ':</strong> ' . esc_html( $valor ) . '</li>';
    }
    return "<ul>$html<li><strong>Correo:</strong> " . animatek_legal_correo() . '</li></ul>';
}

add_action( 'admin_init', static function () {
    foreach ( [ 'animatek_titular_nif' => 'NIF (aviso legal)', 'animatek_titular_domicilio' => 'Domicilio (aviso legal)' ] as $opcion => $rotulo ) {
        register_setting( 'general', $opcion, [ 'type' => 'string', 'sanitize_callback' => 'sanitize_text_field', 'default' => '' ] );
        add_settings_field( $opcion, $rotulo, static function () use ( $opcion ) {
            printf( '<input name="%1$s" id="%1$s" type="text" class="regular-text" value="%2$s"><p class="description">Se publica en el aviso legal, las condiciones y la privacidad.</p>', esc_attr( $opcion ), esc_attr( get_option( $opcion ) ) );
        }, 'general', 'default', [ 'label_for' => $opcion ] );
    }
} );

/*
 * En el pago: sin este consentimiento expreso, quien compra un curso o una descarga conserva 14 días para
 * devolverlo aunque ya lo haya usado (art. 103.m del RDL 1/2007). Queda guardado en el pedido de SureCart.
 */
add_filter( 'render_block_surecart/submit', static function ( $html ) {
    return '<sc-checkbox class="atk-pago__acepto" name="acceso_inmediato" value="Acepta el acceso inmediato y que pierde el desistimiento del contenido digital" required>'
        . 'Quiero acceder ya a los cursos y descargas, y sé que así pierdo los 14 días para devolverlos.</sc-checkbox>'
        . '<p class="atk-pago__legal">Las clases que aún no hemos dado sí se pueden devolver. Al comprar aceptas las <a href="' . esc_url( home_url( '/condiciones-y-contratacion/' ) ) . '" target="_blank">condiciones</a> y la <a href="' . esc_url( home_url( '/politica-privacidad/#politica-de-privacidad' ) ) . '" target="_blank">privacidad</a>.</p>'
        . $html;
} );

// La ficha del curso no carga YouTube (ni sus cookies) hasta que alguien pulsa el vídeo. Se cambia el bloque
// entero: si queda dentro la caja de Plyr, Tutor intenta arrancar el reproductor sobre la portada.
add_filter( 'tutor_course/single/video', static function ( $html ) {
    if ( ! is_singular( 'courses' ) || ! preg_match( '#youtube(?:-nocookie)?\.com/embed/([\w-]{6,20})#', (string) $html, $m ) ) {
        return $html;
    }
    return sprintf(
        '<div class="atk-yt-marco"><button type="button" class="atk-yt" data-yt="%1$s" aria-label="Ver el vídeo del curso"><img src="https://i.ytimg.com/vi/%1$s/maxresdefault.jpg" alt="" width="1280" height="720"><span aria-hidden="true"></span></button></div>',
        esc_attr( $m[1] )
    );
} );

/* === Desistir de una compra (art. 106 bis del RDL 1/2007, obligatorio desde el 25/01/2027) === */

// El servidor de correo descarta sin avisar los remitentes que no son @animatek.net: por eso va fijo.
const ANIMATEK_LEGAL_REMITE = 'Animatek <javiermelgar@animatek.net>';

add_action( 'init', static function () {
    $solo = 'manage_options';
    register_post_type( 'animatek_cita', [
        'labels'          => [ 'name' => 'Desistimientos', 'singular_name' => 'Desistimiento', 'all_items' => 'Todos', 'edit_item' => 'Desistimiento', 'not_found' => 'No hay ninguno.' ],
        'public'          => false,
        'show_ui'         => true,
        'show_in_rest'    => false,
        'menu_icon'       => 'dashicons-undo',
        'menu_position'   => 26,
        'supports'        => [ 'title', 'editor' ],
        'map_meta_cap'    => false,
        'capabilities'    => [
            'edit_post' => $solo, 'read_post' => $solo, 'delete_post' => $solo, 'edit_posts' => $solo, 'delete_posts' => $solo,
            'edit_others_posts' => $solo, 'publish_posts' => $solo, 'read_private_posts' => $solo, 'create_posts' => 'do_not_allow',
        ],
    ] );
} );

add_filter( 'manage_animatek_cita_posts_columns', static fn( $c ) => [ 'cb' => $c['cb'], 'title' => 'Petición', 'compra' => 'Compra', 'correo' => 'Correo', 'avisos' => 'Correos', 'date' => 'Recibida' ] );
add_action( 'manage_animatek_cita_posts_custom_column', static function ( $columna, $id ) {
    if ( 'compra' === $columna ) {
        echo esc_html( get_post_meta( $id, '_cita_cuando', true ) );
    } elseif ( 'correo' === $columna ) {
        $correo = get_post_meta( $id, '_cita_correo', true );
        printf( '<a href="%s">%s</a>', esc_url( 'mailto:' . $correo ), esc_html( $correo ) );
    } elseif ( 'avisos' === $columna ) {
        echo 'si' === get_post_meta( $id, '_cita_acuse', true ) ? 'Justificante enviado' : '⚠ El justificante falló: mándaselo a mano';
        echo 'no' === get_post_meta( $id, '_cita_aviso', true ) ? '<br>⚠ El aviso para ti falló' : '';
    }
}, 10, 2 );

add_action( 'rest_api_init', static function () {
    register_rest_route( 'animatek/v1', '/desistir', [
        'methods'             => 'POST',
        'callback'            => 'animatek_desistir_recibir',
        // Pública y sin nonce: la página va en caché (LiteSpeed y Cloudflare) y un nonce caducaría dentro.
        'permission_callback' => '__return_true',
    ] );
} );

function animatek_desistir_recibir( WP_REST_Request $r ): WP_REST_Response {
    $texto  = static fn( string $c, int $max ): string => is_string( $r[ $c ] ) ? mb_substr( sanitize_text_field( $r[ $c ] ), 0, $max ) : '';
    $nombre = $texto( 'nombre', 80 );
    $pedido = $texto( 'pedido', 160 );
    $correo = is_string( $r['correo'] ) ? sanitize_email( $r['correo'] ) : '';

    // El campo trampa no se ve: solo lo rellenan los robots. Se les dice que sí y no se guarda nada.
    if ( '' !== $texto( 'web', 50 ) ) {
        return animatek_desistir_responder( $r, 200, 'Desistimiento recibido.' );
    }
    $falta = array_filter( [ '' === $nombre ? 'tu nombre' : '', is_email( $correo ) ? '' : 'un correo válido', '' === $pedido ? 'qué compraste' : '' ] );
    if ( $falta ) {
        return animatek_desistir_responder( $r, 400, 'Falta ' . wp_sprintf_l( '%l', $falta ) . '.' );
    }
    $clave = 'atk_cita_' . md5( wp_salt() . strtolower( $correo ) );
    if ( (int) get_transient( $clave ) >= 3 || (int) get_transient( 'atk_cita_hora' ) >= 30 ) {
        return animatek_desistir_responder( $r, 429, 'Ya he recibido varias peticiones. Escríbeme a ' . ANIMATEK_LEGAL_CORREO . ' y vale igual.' );
    }
    set_transient( $clave, (int) get_transient( $clave ) + 1, HOUR_IN_SECONDS );
    set_transient( 'atk_cita_hora', (int) get_transient( 'atk_cita_hora' ) + 1, HOUR_IN_SECONDS );

    $fecha  = wp_date( 'd/m/Y H:i' ) . ' (' . wp_timezone_string() . ')';
    $cuerpo = "Nombre: $nombre\nCorreo: $correo\nCompra: $pedido\nPresentado: $fecha\n";
    $id     = wp_insert_post( wp_slash( [
        'post_type'    => 'animatek_cita',
        'post_status'  => 'pending',
        'post_title'   => 'Desistimiento: ' . $nombre,
        'post_content' => esc_html( $cuerpo ),
        'meta_input'   => [ '_cita_correo' => $correo, '_cita_cuando' => $pedido ],
    ] ) );

    $destino = get_option( 'admin_email' );
    $aviso   = wp_mail(
        $destino,
        'Desistimiento: ' . $nombre,
        $cuerpo . "\nTienes 14 días desde hoy para devolver el dinero, si le corresponde.\n" . ( $id ? 'Ficha: ' . admin_url( "post.php?post=$id&action=edit" ) : 'OJO: no se ha podido guardar en WordPress.' ),
        [ 'From: ' . ANIMATEK_LEGAL_REMITE, 'Reply-To: ' . $correo ]
    );
    if ( ! $id && ! $aviso ) {
        return animatek_desistir_responder( $r, 500, 'No se ha podido enviar. Escríbeme a ' . ANIMATEK_LEGAL_CORREO . ' y vale igual.' );
    }

    // La ley pide que el justificante lleve el contenido, la fecha y la hora. Los enlaces se quitan
    // para que el formulario no sirva para mandar publicidad a terceros.
    $limpio = static fn( string $t ): string => trim( preg_replace( '#(https?:|www\.)\S*|\S+\.\w{2,}/\S*#i', '', $t ) );
    $acuse  = wp_mail(
        $correo,
        'He recibido tu desistimiento',
        "¡Hola!\n\nHe recibido tu declaración de desistimiento. Guarda este correo como justificante.\n\nPresentada: $fecha\nNombre: {$limpio( $nombre )}\nCompra: {$limpio( $pedido )}\nCorreo: $correo\n\nLa reviso y te contesto por aquí. Si te corresponde la devolución, tendrás el dinero en un máximo de 14 días.\n\nSi no has sido tú, contesta a este correo.\n\nJavi · Animatek\n",
        [ 'From: ' . ANIMATEK_LEGAL_REMITE, 'Reply-To: ' . $destino ]
    );
    if ( $id ) {
        update_post_meta( $id, '_cita_aviso', $aviso ? 'si' : 'no' );
        update_post_meta( $id, '_cita_acuse', $acuse ? 'si' : 'no' );
    }
    return animatek_desistir_responder( $r, 200, 'Desistimiento recibido.' );
}

/** Con JavaScript, JSON. Sin él, vuelta a la página con el resultado en la URL. */
function animatek_desistir_responder( WP_REST_Request $r, int $codigo, string $mensaje ): WP_REST_Response {
    if ( str_contains( (string) $r->get_header( 'accept' ), 'application/json' ) ) {
        return new WP_REST_Response( [ 'ok' => 200 === $codigo, 'mensaje' => $mensaje ], $codigo );
    }
    return new WP_REST_Response( null, 303, [ 'Location' => add_query_arg( 'desistir', 200 === $codigo ? 'ok' : 'error', home_url( '/reembolso_devoluciones/' ) ) . '#formulario' ] );
}

/* === Estilos y guiones: van aquí para no tocar el CSS compilado del tema === */

add_action( 'wp_head', static function () {
    ?>
<style id="atk-legal">
.atk-pago__acepto { display: block; margin: 1.25rem 0 0; }
.atk-pago__acepto::part(label) { font-size: 1rem; line-height: 1.45; white-space: normal; }
.atk-pago__legal { margin: .75rem 0 1.25rem; font-size: 1rem; line-height: 1.5; color: #475569; }
.atk-pago__legal a { color: #1d4ed8; text-decoration: underline; }
<?php if ( is_singular( 'courses' ) ) : ?>
.atk-yt-marco { position: relative; aspect-ratio: 16/9; overflow: hidden; border-radius: .75rem; background: #000; }
.atk-yt-marco iframe, .atk-yt { position: absolute; inset: 0; width: 100%; height: 100%; padding: 0; border: 0; background: #000; }
.atk-yt { display: block; cursor: pointer; }
.atk-yt img { width: 100%; height: 100%; object-fit: cover; }
.atk-yt span { position: absolute; inset: 0; margin: auto; width: 4.5rem; height: 4.5rem; border-radius: 50%; background: #2C7FFF; }
.atk-yt span::after { content: ""; position: absolute; left: 1.75rem; top: 1.35rem; border: .9rem solid transparent; border-left: 1.45rem solid #fff; border-right: 0; }
.atk-yt:focus-visible { outline: 3px solid #fff; outline-offset: -6px; }
<?php endif; if ( animatek_legal_actual() ) : ?>
.atk-legal { padding: 4rem 1.5rem 5rem; background: #0f172a; color: #e2e8f0; }
.atk-legal article { max-width: 50rem; margin: 0 auto; }
.atk-legal h1 { margin: 0 0 1.25rem; font-size: clamp(2.1rem, 5vw, 3.25rem); font-weight: 800; line-height: 1.08; letter-spacing: -.03em; color: #fff; }
.atk-legal__menu { display: flex; flex-wrap: wrap; gap: .25rem 1.5rem; margin-bottom: 2.5rem; border-bottom: 1px solid #334155; }
.atk-legal__menu a { padding: .75rem 0; font-size: 1.0625rem; font-weight: 600; color: #cbd5e1; text-decoration: none; }
.atk-legal__menu a[aria-current] { color: #fff; box-shadow: inset 0 -2px #2C7FFF; }
.atk-legal__texto { font-size: 1.125rem; line-height: 1.65; }
.atk-legal__texto > * { margin: 0 0 1.1em; }
.atk-legal__texto h2 { margin: 2em 0 .5em; font-size: clamp(1.5rem, 3vw, 1.85rem); font-weight: 800; line-height: 1.2; letter-spacing: -.02em; color: #fff; scroll-margin-top: 2rem; }
.atk-legal__texto > h2:first-child { margin-top: 0; }
.atk-legal__texto h3 { margin: 1.5em 0 .4em; font-size: 1.25rem; font-weight: 700; color: #fff; }
.atk-legal__texto :is(ul, ol) { padding-left: 1.3em; list-style: disc; }
.atk-legal__texto ol { list-style: decimal; }
.atk-legal__texto li { padding: .2em 0; }
.atk-legal__texto strong { color: #fff; }
.atk-legal__texto a { color: #8ab8ff; text-decoration: underline; text-underline-offset: .2em; }
.atk-legal__texto .atk-legal__indice { display: flex; flex-wrap: wrap; gap: .25rem 1.5rem; padding: 0; list-style: none; }
.atk-legal__texto table { width: 100%; border-collapse: collapse; font-size: 1.0625rem; line-height: 1.5; text-align: left; }
.atk-legal__texto :is(th, td) { padding: .75rem 1.25rem .75rem 0; border-top: 1px solid #334155; vertical-align: top; }
.atk-legal__texto th { font-weight: 700; color: #fff; }
.atk-legal .atk-nota { margin-top: 2.5rem; font-size: 1rem; color: #a9b6c9; }
.atk-desistir { outline: none; }
.atk-desistir__trampa { position: absolute; left: -9999px; }
.atk-desistir__datos { display: grid; grid-template-columns: repeat(auto-fit, minmax(14rem, 1fr)); gap: 0 1rem; }
.atk-desistir label { display: block; margin-top: 1rem; font-weight: 600; color: #fff; }
.atk-desistir input { display: block; width: 100%; min-height: 3.1rem; margin-top: .4rem; padding: .6rem .85rem; border: 1.5px solid #7d8ca3; border-radius: .5rem; background: #1e293b; color: #fff; font: inherit; font-weight: 400; }
.atk-desistir input:focus { outline: 2px solid #8ab8ff; outline-offset: 1px; }
.atk-desistir .atk-boton { min-height: 3.1rem; margin-top: 1rem; padding: .6rem 1.5rem; border: 0; border-radius: 9999px; background: #1f6ae0; color: #fff; font: inherit; font-weight: 700; cursor: pointer; }
.atk-desistir .atk-boton:hover { background: #1a5bc2; }
.atk-desistir .atk-boton:disabled { opacity: .7; }
.atk-desistir__error { margin: .75rem 0 0; font-weight: 600; color: #ffb4ab; }
.atk-desistir__error:empty { display: none; }
@media (max-width: 40rem) {
    .atk-legal { padding: 2.5rem 1.25rem 3.5rem; }
    .atk-legal thead { display: none; }
    .atk-legal :is(table, tbody, tr, td) { display: block; }
    .atk-legal tr { padding: .9rem 0; border-top: 1px solid #334155; }
    .atk-legal__texto td { padding: .15rem 0; border: 0; }
    .atk-legal td:first-child { font-weight: 700; color: #fff; }
}
<?php endif; ?>
</style>
    <?php
}, 99 );

add_action( 'wp_footer', static function () {
    if ( is_singular( 'courses' ) ) :
        ?>
<script>
document.addEventListener('click', function (e) {
    var boton = e.target.closest && e.target.closest('[data-yt]');
    if (!boton || !/^[\w-]{6,20}$/.test(boton.dataset.yt)) return;
    var marco = document.createElement('iframe');
    marco.src = 'https://www.youtube-nocookie.com/embed/' + boton.dataset.yt + '?autoplay=1&rel=0';
    marco.title = 'Vídeo del curso';
    marco.allow = 'autoplay; encrypted-media; fullscreen; picture-in-picture';
    marco.allowFullscreen = true;
    boton.replaceWith(marco);
    marco.focus();
});
</script>
        <?php
    elseif ( 'devoluciones' === ( animatek_legal_actual()['archivo'] ?? '' ) ) :
        ?>
<script>
(function () {
    var caja = document.getElementById('formulario'), form = caja && caja.querySelector('form');
    if (!form) return;
    var error = form.querySelector('.atk-desistir__error'), boton = form.querySelector('button'), texto = boton.textContent;
    form.addEventListener('submit', function (e) {
        e.preventDefault();
        error.textContent = '';
        boton.disabled = true;
        boton.textContent = 'Enviando…';
        fetch(form.action, { method: 'POST', body: new FormData(form), headers: { Accept: 'application/json' } })
            .then(function (r) { return r.json(); })
            .then(function (d) {
                if (!d.ok) { error.textContent = d.mensaje || 'No se ha podido enviar.'; return; }
                form.hidden = true;
                caja.querySelector('.atk-desistir__hecho').hidden = false;
                caja.focus();
            })
            .catch(function () { error.textContent = 'No se ha podido enviar. Prueba otra vez o escríbeme por correo.'; })
            .then(function () { boton.disabled = false; boton.textContent = texto; });
    });
})();
</script>
        <?php
    endif;
} );
