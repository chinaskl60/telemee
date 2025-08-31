<?php
/**
 * Funciones para encolar estilos y scripts del tema.
 *
 * @package Limpio
 * @subpackage Theme2
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Salir si se accede directamente.
}

/**
 * Carga la hoja de estilos del tema padre (GeneratePress) y del tema hijo.
 * Esta función no se debe duplicar en functions.php.
 */
function mi_tema_limpio_enqueue_styles() {
	wp_enqueue_style( 'generatepress-style', get_template_directory_uri() . '/style.css' );
	wp_enqueue_style( 'mi-tema-hijo-style', get_stylesheet_uri(), array( 'generatepress-style' ) );
}
add_action( 'wp_enqueue_scripts', 'mi_tema_limpio_enqueue_styles' );

/**
 * Carga los archivos de JavaScript del tema.
 * Esta función no se debe duplicar en functions.php.
 */




if ( ! function_exists( 'mi_tema_limpio_enqueue_scripts' ) ) {
    function mi_tema_limpio_enqueue_scripts() {
        $theme_version = wp_get_theme()->get('Version');

        // Código para el script de votación
        if ( is_singular( 'numero_telefonico' ) ) {
            wp_enqueue_script(
                'gp-denuncias-vote',
                get_stylesheet_directory_uri() . '/js/vote.js',
                array('jquery'),
                $theme_version,
                true
            );
            
            wp_localize_script( 'gp-denuncias-vote', 'gpDenunciasVote', array(
                'ajax_url' => admin_url('admin-ajax.php'),
                'nonce' => wp_create_nonce('gp_denuncias_comment_vote_nonce'),
            ));
        }

        // ... otros scripts que pudieras tener ...
    }
    add_action( 'wp_enqueue_scripts', 'mi_tema_limpio_enqueue_scripts' );
}
