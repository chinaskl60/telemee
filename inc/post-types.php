<?php
/**
 * Registrar Custom Post Types y Taxonomías personalizadas para el tema.
 * VERSIÓN FINAL UNIFICADA
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

/**
 * Registra todas las estructuras de contenido personalizadas en un solo lugar.
 */
function mi_tema_limpio_register_content_structures() {

    /**
     * Custom Post Type: Número Telefónico
     */
    $labels_cpt = array(
        'name'               => _x( 'Números Telefónicos', 'Post Type General Name', 'tema-denuncias-limpio' ),
        'singular_name'      => _x( 'Número Telefónico', 'Post Type Singular Name', 'tema-denuncias-limpio' ),
        'menu_name'          => __( 'Números Telefónicos', 'tema-denuncias-limpio' ),
        'name_admin_bar'     => __( 'Número Telefónico', 'tema-denuncias-limpio' ),
        'all_items'          => __( 'Todos los Números', 'tema-denuncias-limpio' ),
        'add_new_item'       => __( 'Añadir Nuevo Número', 'tema-denuncias-limpio' ),
        'add_new'            => __( 'Añadir Nuevo', 'tema-denuncias-limpio' ),
        'new_item'           => __( 'Nuevo Número', 'tema-denuncias-limpio' ),
        'edit_item'          => __( 'Editar Número Telefónico', 'tema-denuncias-limpio' ),
        'view_item'          => __( 'Ver Número', 'tema-denuncias-limpio' ),
        'search_items'       => __( 'Buscar Números', 'tema-denuncias-limpio' ),
        'not_found'          => __( 'No encontrado', 'tema-denuncias-limpio' ),
        'not_found_in_trash' => __( 'No encontrado en la papelera', 'tema-denuncias-limpio' ),
    );
    $args_cpt = array(
        'label'              => __( 'Número Telefónico', 'tema-denuncias-limpio' ),
        'labels'             => $labels_cpt,
        'supports'           => array( 'title', 'editor', 'comments', 'revisions', 'custom-fields' ),
        'hierarchical'       => false,
        'public'             => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'menu_position'      => 20,
        'menu_icon'          => 'dashicons-phone',
        'has_archive'        => 'numeros',
        'publicly_queryable' => true,
        'capability_type'    => 'post',
        'show_in_rest'       => true,
        'rewrite'            => array( 'slug' => 'numero', 'with_front' => false ),
    );
    register_post_type( 'numero_telefonico', $args_cpt );

    /**
     * Taxonomía: Prefijo
     */
    register_taxonomy( 'prefijo', array( 'numero_telefonico' ), array(
        'hierarchical'      => false,
        'labels'            => array( 'name' => _x( 'Prefijos', 'taxonomy general name', 'tema-denuncias-limpio' ), 'singular_name' => _x( 'Prefijo', 'taxonomy singular name', 'tema-denuncias-limpio' ) ),
        'show_ui'           => true,
        'show_admin_column' => true,
        'rewrite'           => array( 'slug' => 'prefijo' ),
    ) );

    /**
     * Taxonomía: Provincia
     */
    register_taxonomy( 'provincia', array( 'numero_telefonico' ), array(
        'hierarchical'      => true,
        'labels'            => array( 'name' => _x( 'Provincias', 'taxonomy general name', 'tema-denuncias-limpio' ), 'singular_name' => _x( 'Provincia', 'taxonomy singular name', 'tema-denuncias-limpio' ) ),
        'show_ui'           => true,
        'show_admin_column' => true,
        'rewrite'           => array( 'slug' => 'provincia', 'hierarchical' => true ),
    ) );

    /**
     * Taxonomía: Tipo de Denuncia
     */
    register_taxonomy( 'tipo_denuncia', array( 'numero_telefonico' ), array(
        'hierarchical'      => false,
        'labels'            => array( 'name' => _x( 'Tipos de Denuncia', 'taxonomy general name', 'tema-denuncias-limpio' ), 'singular_name' => _x( 'Tipo de Denuncia', 'taxonomy singular name', 'tema-denuncias-limpio' ) ),
        'show_ui'           => true,
        'show_admin_column' => true,
        'rewrite'           => array( 'slug' => 'denuncia' ),
    ) );

    /**
     * Taxonomía: Tipo (Móvil o Fijo) - AHORA DENTRO DE LA FUNCIÓN PRINCIPAL
     */
/*    register_taxonomy( 'tipo', array( 'numero_telefonico' ), array(
        'hierarchical'      => true,
        'labels'            => array( 
            'name' => _x( 'Tipos', 'taxonomy general name', 'tema-denuncias-limpio' ), 
            'singular_name' => _x( 'Tipo', 'taxonomy singular name', 'tema-denuncias-limpio' ) 
        ),
        'show_ui'           => true,
        'show_admin_column' => true,
        'rewrite'           => array( 'slug' => 'tipo' ),
    ) );

    /**
     * Taxonomía: Compañía - AÑADIDA AQUÍ
     */
  /*  register_taxonomy( 'compania', array( 'numero_telefonico' ), array(
        'hierarchical'      => false,
        'labels'            => array(
            'name'          => _x( 'Compañías', 'taxonomy general name', 'tema-denuncias-limpio' ),
            'singular_name' => _x( 'Compañía', 'taxonomy singular name', 'tema-denuncias-limpio' ),
            'menu_name'     => __( 'Compañías', 'tema-denuncias-limpio' ),
        ),
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array( 'slug' => 'compania' ),
    ) );*/

}
add_action( 'init', 'mi_tema_limpio_register_content_structures' );


/**
 * Crea los términos por defecto para la taxonomía 'tipo_denuncia' al activar el tema.
 */
add_action( 'after_switch_theme', 'mi_tema_limpio_crear_terminos_denuncia' );
function mi_tema_limpio_crear_terminos_denuncia() {
    $terminos = array(
        'Llamada perdida', 'Telemarketing', 'Cobro de deudas', 'Suplantación de identidad',  
        'Encuesta', 'Mensaje SMS', 'Presunta estafa', 'Presuntas amenazas',  
        'Llamada de broma', 'Recordatorio automático'
    );

    foreach ( $terminos as $termino ) {
        if ( ! term_exists( $termino, 'tipo_denuncia' ) ) {
            wp_insert_term( $termino, 'tipo_denuncia' );
        }
    }
}