<?php
/**
 * Funciones de ayuda y lógica principal de la plantilla.
 * Creación automática de posts 'numero_telefonico'.
 * VERSIÓN FINAL, LIMPIA Y CORREGIDA.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Salir si se accede directamente.
}

if ( ! function_exists( 'mi_tema_limpio_obtener_ubicacion_por_prefijo' ) ) {
    /**
     * Obtiene los datos de una compañía, provincia y tipo a partir del prefijo,
     * consultando la taxonomía 'prefijo'.
     *
     * @param string $numero_slug El número de teléfono limpio.
     * @return array Un array con los datos (IDs y slugs) de 'compania', 'provincia' y 'tipo'.
     */
    function mi_tema_limpio_obtener_ubicacion_por_prefijo($numero_slug) {
        $resultado = array(
            'compania'  => null,
            'provincia' => null,
            'tipo'      => null,
        );

        // 1. Extraer el prefijo de 3 dígitos del número
        $prefijo_3 = substr($numero_slug, 0, 3);
        
        // 2. Buscar el prefijo en la taxonomía 'prefijo' por su slug
        $prefijo_term = get_term_by('slug', $prefijo_3, 'prefijo');

        // 3. Si no se encuentra un término de 3 dígitos, probar con 2
        if ( !$prefijo_term ) {
            $prefijo_2 = substr($numero_slug, 0, 2);
            $prefijo_term = get_term_by('slug', $prefijo_2, 'prefijo');
        }

        // 4. Si se encuentra un término, obtener sus metadatos
        if ( $prefijo_term ) {
            $resultado['compania']  = get_term_meta($prefijo_term->term_id, 'compania_asociada', true);
            $resultado['provincia'] = get_term_meta($prefijo_term->term_id, 'provincia_asociada_al_prefijo', true);
            $resultado['tipo']      = get_term_meta($prefijo_term->term_id, 'tipo_de_prefijo', true);
        }
        
        return $resultado;
    }
}




/**
 * Lógica final y definitiva para la creación y actualización de posts.
 * VERSIÓN CORREGIDA
 */
function mi_tema_limpio_crear_numero_al_visitar() {
    if ( ! is_404() ) {
        return;
    }
    
    // Solo si el tipo de post en la URL es 'numero_telefonico'
    if ( get_query_var('post_type') !== 'numero_telefonico' ) {
        return;
    }

    $numero_slug = sanitize_title( get_query_var('name') );
    
    // La validación ahora solo comprueba que el prefijo exista en tu taxonomía
    $prefijo_term_check = get_term_by('slug', substr($numero_slug, 0, 3), 'prefijo') || get_term_by('slug', substr($numero_slug, 0, 2), 'prefijo');
    
    if ( ! $prefijo_term_check ) {
        wp_safe_redirect( home_url('/numero-no-valido/') );
        exit();
    }

    $existing_post = get_page_by_path( $numero_slug, OBJECT, 'numero_telefonico' );
    
    if ( $existing_post ) {
        return;
    }

    $new_post_id = wp_insert_post( array(
        'post_title'     => $numero_slug,
        'post_name'      => $numero_slug,
        'post_type'      => 'numero_telefonico',
        'post_status'    => 'publish',
        'post_author'    => 1,
        'comment_status' => 'open'
    ), true );

    if ( is_wp_error( $new_post_id ) ) {
        wp_redirect( home_url('/error/') );
        exit();
    }

    // --- INICIO: Asignación automática de taxonomías ---
    $ubicacion_data = mi_tema_limpio_obtener_ubicacion_por_prefijo($numero_slug);
    
    // Asignación del tipo de número (CORREGIDO)
    if ( !empty($ubicacion_data['tipo']) ) {
        // Eliminamos intval() para pasar el nombre del término (ej: "Móvil")
        wp_set_object_terms( $new_post_id, $ubicacion_data['tipo'], 'tipo' );
    }

    // Asignación de la compañía
    if ( !empty($ubicacion_data['compania']) ) {
        wp_set_object_terms($new_post_id, intval($ubicacion_data['compania']), 'compania' );
    }

    // Asignación del prefijo
    $prefijo = substr($numero_slug, 0, 3);
    $prefijo_term = get_term_by( 'slug', $prefijo, 'prefijo' );
    if ( !$prefijo_term ) {
        $prefijo = substr($numero_slug, 0, 2);
        $prefijo_term = get_term_by( 'slug', $prefijo, 'prefijo' );
    }
    if ( $prefijo_term ) {
        wp_set_object_terms($new_post_id, $prefijo_term->term_id, 'prefijo');
    }
    
    // Asignamos la provincia por su ID de término
    if ( !empty($ubicacion_data['provincia']) ) {
        wp_set_object_terms( $new_post_id, intval($ubicacion_data['provincia']), 'provincia' );
    }

    update_field('contador_de_visitas', 1, $new_post_id);
    do_action( 'litespeed_purge_post', $new_post_id );
    
    if ( ! headers_sent() ) {
        wp_safe_redirect( get_permalink( $new_post_id ) );
        exit();
    }
}






add_action( 'template_redirect', 'mi_tema_limpio_crear_numero_al_visitar', 5 );


/**
 * Lógica final y definitiva para la creación y actualización de posts.
 */
function mi_tema_limpio_actualizar_contador_en_visita() {
    if ( ! is_singular('numero_telefonico') ) {
        return;
    }

    $post_id = get_the_ID();
    $count_key = 'contador_de_visitas';
    $current_count = get_post_meta( $post_id, $count_key, true );
    $new_count = empty($current_count) ? 1 : intval($current_count) + 1;

    update_post_meta( $post_id, $count_key, $new_count );

    do_action( 'litespeed_purge_post', $post_id );
}
add_action( 'wp_head', 'mi_tema_limpio_actualizar_contador_en_visita' );