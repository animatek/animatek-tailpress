<?php
/**
 * Cierra la inscripción sin pago en los cursos que cobra SureCart.
 *
 * @package Animatek
 */

defined( 'ABSPATH' ) || exit;

/** Los cobra SureCart: para Tutor son «gratis» y sin esto cualquiera con cuenta se apuntaría sin pagar. */
function animatek_curso_es_de_pago( int $id ): bool {
    static $memoria = array();
    if ( isset( $memoria[ $id ] ) ) {
        return $memoria[ $id ];
    }
    global $wpdb;
    $tabla   = $wpdb->prefix . 'surecart_integrations';
    $errores = $wpdb->suppress_errors();
    $pago    = (bool) $wpdb->get_var( $wpdb->prepare( "SELECT 1 FROM {$tabla} WHERE integration_id = %d AND provider = 'surecart/tutor-course' LIMIT 1", $id ) ); // phpcs:ignore WordPress.DB
    $wpdb->suppress_errors( $errores );
    require_once __DIR__ . '/animatek-cursos.php';
    foreach ( $pago ? array() : animatek_cursos() as $curso ) {
        $pago = $pago || ( null !== ( $curso['precio'] ?? null ) && get_post_field( 'post_name', $id ) === basename( untrailingslashit( $curso['url'] ?? '' ) ) );
    }
    return $memoria[ $id ] = $pago;
}

// Solo se cierran las vías por las que un alumno se apunta a sí mismo. SureCart, OttoKit y las
// matrículas a mano del panel no pasan por aquí: quien paga entra como siempre.
add_filter( 'tutor_allow_course_enrollment', function ( $permitido, $id ) {
    // phpcs:disable WordPress.Security.NonceVerification -- solo se mira qué se está pidiendo; el nonce lo comprueba Tutor.
    $formulario = '_tutor_course_enroll_now' === ( $_POST['tutor_course_action'] ?? '' );
    $ajax       = wp_doing_ajax() && in_array( $_REQUEST['action'] ?? '', array( 'tutor_course_enrollment', 'tutor_handle_api_calls' ), true );
    // phpcs:enable
    return ( $formulario || $ajax ) && animatek_curso_es_de_pago( (int) $id ) ? false : $permitido;
}, 20, 2 );
add_filter( 'tutor_allow_guest_attempt_enrollment', fn( $permitido, $id ) => animatek_curso_es_de_pago( (int) $id ) ? false : $permitido, 20, 2 );

// Si SureCart no contesta, Tutor enseñaría «Gratis» y «Inscribirse». Mejor decir lo que pasa.
add_filter( 'tutor/course/single/entry-box/free', function ( $html, $id ) {
    if ( ! str_contains( (string) $html, '_tutor_course_enroll_now' ) || ! animatek_curso_es_de_pago( (int) $id ) ) {
        return $html;
    }
    return '<p>La compra no responde ahora mismo. Prueba en unos minutos o <a href="' . esc_url( home_url( '/contacto/' ) ) . '">escríbeme</a>.</p>';
}, 99, 2 );
