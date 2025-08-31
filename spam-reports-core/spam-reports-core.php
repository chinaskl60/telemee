<?php
/**
 * Plugin Name:       Spam Reports Core
 * Description:       Core functionality for the spam reporting website. Handles Custom Post Types, taxonomies, and AJAX logic.
 * Version:           1.0.0
 * Author:            Jules
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       spam-reports-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Registrar Custom Post Type: Número Telefónico
 * Registrar Taxonomías: Prefijo, Provincia y Tipo de Denuncia
 */
add_action( 'init', 'gp_denuncias_register_cpt_tax' );
function gp_denuncias_register_cpt_tax() {

    /**
     * Custom Post Type: Número Telefónico
     */
    $labels_cpt = array(
        'name'                  => _x( 'Números Telefónicos', 'Post Type General Name', 'spam-reports-core' ),
        'singular_name'         => _x( 'Número Telefónico', 'Post Type Singular Name', 'spam-reports-core' ),
        'menu_name'             => __( 'Números Telefónicos', 'spam-reports-core' ),
        'name_admin_bar'        => __( 'Número Telefónico', 'spam-reports-core' ),
        'archives'              => __( 'Archivo de Números Telefónicos', 'spam-reports-core' ),
        'attributes'            => __( 'Atributos del Número Telefónico', 'spam-reports-core' ),
        'parent_item_colon'     => __( 'Número Telefónico Padre:', 'spam-reports-core' ),
        'all_items'             => __( 'Todos los Números', 'spam-reports-core' ),
        'add_new_item'          => __( 'Añadir Nuevo Número', 'spam-reports-core' ),
        'add_new'               => __( 'Añadir Nuevo', 'spam-reports-core' ),
        'new_item'              => __( 'Nuevo Número Telefónico', 'spam-reports-core' ),
        'edit_item'             => __( 'Editar Número Telefónico', 'spam-reports-core' ),
        'update_item'           => __( 'Actualizar Número Telefónico', 'spam-reports-core' ),
        'view_item'             => __( 'Ver Número Telefónico', 'spam-reports-core' ),
        'view_items'            => __( 'Ver Números Telefónicos', 'spam-reports-core' ),
        'search_items'          => __( 'Buscar Número Telefónico', 'spam-reports-core' ),
        'not_found'             => __( 'No encontrado', 'spam-reports-core' ),
        'not_found_in_trash'    => __( 'No encontrado en la papelera', 'spam-reports-core' ),
        'featured_image'        => __( 'Imagen Destacada', 'spam-reports-core' ),
        'set_featured_image'    => __( 'Establecer imagen destacada', 'spam-reports-core' ),
        'remove_featured_image' => __( 'Eliminar imagen destacada', 'spam-reports-core' ),
        'use_featured_image'    => __( 'Usar como imagen destacada', 'spam-reports-core' ),
        'insert_into_item'      => __( 'Insertar en Número Telefónico', 'spam-reports-core' ),
        'uploaded_to_this_item' => __( 'Subido a este Número Telefónico', 'spam-reports-core' ),
        'items_list'            => __( 'Lista de Números Telefónicos', 'spam-reports-core' ),
        'items_list_navigation' => __( 'Navegación de lista de Números Telefónicos', 'spam-reports-core' ),
        'filter_items_list'     => __( 'Filtrar lista de Números Telefónicos', 'spam-reports-core' ),
    );
    $args_cpt = array(
        'label'                 => __( 'Número Telefónico', 'spam-reports-core' ),
        'description'           => __( 'Para almacenar denuncias de números telefónicos.', 'spam-reports-core' ),
        'labels'                => $labels_cpt,
        'supports'              => array( 'title', 'editor', 'comments', 'revisions', 'custom-fields' ),
        'hierarchical'          => false,
        'public'                => true,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'menu_position'         => 20,
        'menu_icon'             => 'dashicons-phone',
        'show_in_admin_bar'     => true,
        'show_in_nav_menus'     => true,
        'can_export'            => true,
        'has_archive'           => 'numeros',
        'exclude_from_search'   => false,
        'publicly_queryable'    => true,
        'capability_type'       => 'post',
        'show_in_rest'          => true,
        'rewrite'               => array( 'slug' => 'numero', 'with_front' => true ),
    );
    register_post_type( 'numero_telefonico', $args_cpt );

    /**
     * Taxonomía: Prefijo
     */
    $labels_tax_prefijo = array(
        'name'              => _x( 'Prefijos', 'taxonomy general name', 'spam-reports-core' ),
        'singular_name'     => _x( 'Prefijo', 'taxonomy singular name', 'spam-reports-core' ),
        'search_items'      => __( 'Buscar Prefijos', 'spam-reports-core' ),
        'all_items'         => __( 'Todos los Prefijos', 'spam-reports-core' ),
        'parent_item'       => __( 'Prefijo Padre', 'spam-reports-core' ),
        'parent_item_colon' => __( 'Prefijo Padre:', 'spam-reports-core' ),
        'edit_item'         => __( 'Editar Prefijo', 'spam-reports-core' ),
        'update_item'       => __( 'Actualizar Prefijo', 'spam-reports-core' ),
        'add_new_item'      => __( 'Añadir Nuevo Prefijo', 'spam-reports-core' ),
        'new_item_name'     => __( 'Nuevo Nombre de Prefijo', 'spam-reports-core' ),
        'menu_name'         => __( 'Prefijos', 'spam-reports-core' ),
    );
    $args_tax_prefijo = array(
        'hierarchical'      => false,
        'labels'            => $labels_tax_prefijo,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'show_in_rest'      => true,
        'rewrite'           => array( 'slug' => 'prefijo' ),
    );
    register_taxonomy( 'prefijo', array( 'numero_telefonico' ), $args_tax_prefijo );

    /**
     * Taxonomía: Provincia (Jerárquica)
     */
    $labels_tax_provincia = array(
        'name'              => _x( 'Provincias', 'taxonomy general name', 'spam-reports-core' ),
        'singular_name'     => _x( 'Provincia', 'taxonomy singular name', 'spam-reports-core' ),
        'search_items'      => __( 'Buscar Provincias', 'spam-reports-core' ),
        'all_items'         => __( 'Todas las Provincias', 'spam-reports-core' ),
        'parent_item'       => __( 'Provincia Padre', 'spam-reports-core' ),
        'parent_item_colon' => __( 'Provincia Padre:', 'spam-reports-core' ),
        'edit_item'         => __( 'Editar Provincia', 'spam-reports-core' ),
        'update_item'       => __( 'Actualizar Provincia', 'spam-reports-core' ),
        'add_new_item'      => __( 'Añadir Nueva Provincia', 'spam-reports-core' ),
        'new_item_name'     => __( 'Nuevo Nombre de Provincia', 'spam-reports-core' ),
        'menu_name'         => __( 'Provincias', 'spam-reports-core' ),
        'separate_items_with_commas' => __( 'Separar provincias con comas', 'spam-reports-core' ),
        'add_or_remove_items'        => __( 'Añadir o eliminar provincias', 'spam-reports-core' ),
        'choose_from_most_used'      => __( 'Elegir de las provincias más usadas', 'spam-reports-core' ),
        'popular_items'              => __( 'Provincias populares', 'spam-reports-core' ),
        'not_found'                  => __( 'No se encontraron provincias.', 'spam-reports-core' ),
        'back_to_items'              => __( '← Volver a Provincias', 'spam-reports-core' ),
    );
    $args_tax_provincia = array(
        'hierarchical'      => true,
        'labels'            => $labels_tax_provincia,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'show_in_rest'      => true,
        'rewrite'           => array( 'slug' => 'provincia', 'hierarchical' => true ),
    );
    register_taxonomy( 'provincia', array( 'numero_telefonico' ), $args_tax_provincia );

    /**
     * Taxonomía: Tipo de Denuncia
     */
    $labels_tax_tipo_denuncia = array(
        'name'              => _x( 'Tipos de Denuncia', 'taxonomy general name', 'spam-reports-core' ),
        'singular_name'     => _x( 'Tipo de Denuncia', 'taxonomy singular name', 'spam-reports-core' ),
        'search_items'      => __( 'Buscar Tipos de Denuncia', 'spam-reports-core' ),
        'all_items'         => __( 'Todos los Tipos de Denuncia', 'spam-reports-core' ),
        'edit_item'         => __( 'Editar Tipo de Denuncia', 'spam-reports-core' ),
        'update_item'       => __( 'Actualizar Tipo de Denuncia', 'spam-reports-core' ),
        'add_new_item'      => __( 'Añadir Nuevo Tipo de Denuncia', 'spam-reports-core' ),
        'new_item_name'     => __( 'Nuevo Nombre de Tipo de Denuncia', 'spam-reports-core' ),
        'menu_name'         => __( 'Tipos de Denuncia', 'spam-reports-core' ),
    );
    $args_tax_tipo_denuncia = array(
        'hierarchical'      => false,
        'labels'            => $labels_tax_tipo_denuncia,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'show_in_rest'      => true,
        'rewrite'           => array( 'slug' => 'tipo-de-denuncia' ),
    );
    register_taxonomy( 'tipo_denuncia', array( 'numero_telefonico' ), $args_tax_tipo_denuncia );

    /**
     * Taxonomía: Compañía
     */
    $labels_compania = array(
        'name'                       => _x( 'Compañías', 'taxonomy general name', 'spam-reports-core' ),
        'singular_name'              => _x( 'Compañía', 'taxonomy singular name', 'spam-reports-core' ),
        'menu_name'                  => __( 'Compañías', 'spam-reports-core' ),
        'all_items'                  => __( 'Todas las Compañías', 'spam-reports-core' ),
        'parent_item'                => __( 'Compañía Padre', 'spam-reports-core' ),
        'parent_item_colon'          => __( 'Compañía Padre:', 'spam-reports-core' ),
        'new_item_name'              => __( 'Nueva Compañía', 'spam-reports-core' ),
        'add_new_item'               => __( 'Añadir Nueva Compañía', 'spam-reports-core' ),
        'edit_item'                  => __( 'Editar Compañía', 'spam-reports-core' ),
        'update_item'                => __( 'Actualizar Compañía', 'spam-reports-core' ),
        'view_item'                  => __( 'Ver Compañía', 'spam-reports-core' ),
        'separate_items_with_commas' => __( 'Separar compañías con comas', 'spam-reports-core' ),
        'add_or_remove_items'        => __( 'Añadir o eliminar compañías', 'spam-reports-core' ),
        'choose_from_most_used'      => __( 'Elegir de las más usadas', 'spam-reports-core' ),
        'popular_items'              => __( 'Compañías Populares', 'spam-reports-core' ),
        'search_items'               => __( 'Buscar Compañías', 'spam-reports-core' ),
        'not_found'                  => __( 'No se encontró', 'spam-reports-core' ),
        'back_to_items'              => __( '← Volver a las Compañías', 'spam-reports-core' ),
    );
    $args_compania = array(
        'labels'             => $labels_compania,
        'hierarchical'       => false,
        'public'             => true,
        'show_ui'            => true,
        'show_admin_column'  => true,
        'query_var'          => true,
        'show_in_rest'       => true,
        'rewrite'            => array( 'slug' => 'compania' ),
    );
    register_taxonomy( 'compania', array( 'numero_telefonico' ), $args_compania );

    /**
     * Taxonomía: Tipo de Teléfono (Móvil o Fijo)
     */
    $labels_tipo = array(
        'name'                       => _x( 'Tipos de Teléfono', 'taxonomy general name', 'spam-reports-core' ),
        'singular_name'              => _x( 'Tipo de Teléfono', 'taxonomy singular name', 'spam-reports-core' ),
        'menu_name'                  => __( 'Tipos', 'spam-reports-core' ),
        'all_items'                  => __( 'Todos los Tipos', 'spam-reports-core' ),
        'parent_item'                => __( 'Tipo Padre', 'spam-reports-core' ),
        'parent_item_colon'          => __( 'Tipo Padre:', 'spam-reports-core' ),
        'new_item_name'              => __( 'Nuevo Tipo', 'spam-reports-core' ),
        'add_new_item'               => __( 'Añadir Nuevo Tipo', 'spam-reports-core' ),
        'edit_item'                  => __( 'Editar Tipo', 'spam-reports-core' ),
        'update_item'                => __( 'Actualizar Tipo', 'spam-reports-core' ),
        'view_item'                  => __( 'Ver Tipo', 'spam-reports-core' ),
        'separate_items_with_commas' => __( 'Separar tipos con comas', 'spam-reports-core' ),
        'add_or_remove_items'        => __( 'Añadir o eliminar tipos', 'spam-reports-core' ),
        'choose_from_most_used'      => __( 'Elegir de los más usadas', 'spam-reports-core' ),
        'popular_items'              => __( 'Tipos Populares', 'spam-reports-core' ),
        'search_items'               => __( 'Buscar Tipos', 'spam-reports-core' ),
        'not_found'                  => __( 'No se encontró', 'spam-reports-core' ),
        'back_to_items'              => __( '← Volver a los Tipos', 'spam-reports-core' ),
    );
    $args_tipo = array(
        'labels'             => $labels_tipo,
        'hierarchical'       => false,
        'public'             => true,
        'show_ui'            => true,
        'show_admin_column'  => true,
        'query_var'          => true,
        'show_in_rest'       => true,
        'rewrite'            => array( 'slug' => 'tipo' ),
    );
    register_taxonomy( 'tipo', array( 'numero_telefonico' ), $args_tipo );
}

/**
 * Crea los términos por defecto para la taxonomía 'tipo_denuncia' si no existen.
 */
function gp_denuncias_crear_terminos_tipo_denuncia() {
    $terminos = array(
        'Llamada perdida',
        'Telemarketing',
        'Cobro de deudas',
        'Suplantación de identidad',
        'Encuesta',
        'Mensaje SMS',
        'Presunta estafa',
        'Presuntas amenazas',
        'Llamada de broma',
        'Recordatorio automático'
    );

    foreach ( $terminos as $termino ) {
        if ( ! term_exists( $termino, 'tipo_denuncia' ) ) {
            wp_insert_term( $termino, 'tipo_denuncia' );
        }
    }
}
add_action( 'init', 'gp_denuncias_crear_terminos_tipo_denuncia', 20 ); // Se ejecuta después de registrar la taxonomía

// --- Helper Functions ---

/**
 * Devuelve el diccionario de prefijos de España.
 *
 * @return array El diccionario de prefijos.
 */
function gp_denuncias_get_prefijo_dictionary() {
    return [
        '91' => ['tipo'=>'Fijo', 'provincia'=>'Madrid', 'compania'=>null], '81' => ['tipo'=>'Fijo', 'provincia'=>'Madrid', 'compania'=>null],
        '93' => ['tipo'=>'Fijo', 'provincia'=>'Barcelona', 'compania'=>null], '83' => ['tipo'=>'Fijo', 'provincia'=>'Barcelona', 'compania'=>null],
        '96' => ['tipo'=>'Fijo', 'provincia'=>'Valencia', 'compania'=>null], '86' => ['tipo'=>'Fijo', 'provincia'=>'Valencia', 'compania'=>null],
        '954' => ['tipo'=>'Fijo', 'provincia'=>'Sevilla', 'compania'=>null], '955' => ['tipo'=>'Fijo', 'provincia'=>'Sevilla', 'compania'=>null], '854' => ['tipo'=>'Fijo', 'provincia'=>'Sevilla', 'compania'=>null],
        '976' => ['tipo'=>'Fijo', 'provincia'=>'Zaragoza', 'compania'=>null], '876' => ['tipo'=>'Fijo', 'provincia'=>'Zaragoza', 'compania'=>null],
        '95' => ['tipo'=>'Fijo', 'provincia'=>'Málaga', 'compania'=>null], '85' => ['tipo'=>'Fijo', 'provincia'=>'Málaga', 'compania'=>null],
        '968' => ['tipo'=>'Fijo', 'provincia'=>'Murcia', 'compania'=>null], '868' => ['tipo'=>'Fijo', 'provincia'=>'Murcia', 'compania'=>null],
        '928' => ['tipo'=>'Fijo', 'provincia'=>'Las Palmas', 'compania'=>null], '828' => ['tipo'=>'Fijo', 'provincia'=>'Las Palmas', 'compania'=>null],
        '971' => ['tipo'=>'Fijo', 'provincia'=>'Baleares', 'compania'=>null], '871' => ['tipo'=>'Fijo', 'provincia'=>'Baleares', 'compania'=>null],
        '94' => ['tipo'=>'Fijo', 'provincia'=>'Bizkaia', 'compania'=>null], '846' => ['tipo'=>'Fijo', 'provincia'=>'Bizkaia', 'compania'=>null],
        '965' => ['tipo'=>'Fijo', 'provincia'=>'Alicante', 'compania'=>null], '966' => ['tipo'=>'Fijo', 'provincia'=>'Alicante', 'compania'=>null], '865' => ['tipo'=>'Fijo', 'provincia'=>'Alicante', 'compania'=>null],
        '981' => ['tipo'=>'Fijo', 'provincia'=>'A Coruña', 'compania'=>null], '881' => ['tipo'=>'Fijo', 'provincia'=>'A Coruña', 'compania'=>null],
        '945' => ['tipo'=>'Fijo', 'provincia'=>'Álava', 'compania'=>null], '845' => ['tipo'=>'Fijo', 'provincia'=>'Álava', 'compania'=>null],
        '967' => ['tipo'=>'Fijo', 'provincia'=>'Albacete', 'compania'=>null], '867' => ['tipo'=>'Fijo', 'provincia'=>'Albacete', 'compania'=>null],
        '950' => ['tipo'=>'Fijo', 'provincia'=>'Almería', 'compania'=>null], '850' => ['tipo'=>'Fijo', 'provincia'=>'Almería', 'compania'=>null],
        '98' => ['tipo'=>'Fijo', 'provincia'=>'Asturias', 'compania'=>null], '984' => ['tipo'=>'Fijo', 'provincia'=>'Asturias', 'compania'=>null], '985' => ['tipo'=>'Fijo', 'provincia'=>'Asturias', 'compania'=>null], '884' => ['tipo'=>'Fijo', 'provincia'=>'Asturias', 'compania'=>null],
        '920' => ['tipo'=>'Fijo', 'provincia'=>'Ávila', 'compania'=>null], '820' => ['tipo'=>'Fijo', 'provincia'=>'Ávila', 'compania'=>null],
        '924' => ['tipo'=>'Fijo', 'provincia'=>'Badajoz', 'compania'=>null], '824' => ['tipo'=>'Fijo', 'provincia'=>'Badajoz', 'compania'=>null],
        '947' => ['tipo'=>'Fijo', 'provincia'=>'Burgos', 'compania'=>null], '847' => ['tipo'=>'Fijo', 'provincia'=>'Burgos', 'compania'=>null],
        '927' => ['tipo'=>'Fijo', 'provincia'=>'Cáceres', 'compania'=>null], '827' => ['tipo'=>'Fijo', 'provincia'=>'Cáceres', 'compania'=>null],
        '956' => ['tipo'=>'Fijo', 'provincia'=>'Cádiz', 'compania'=>null], '856' => ['tipo'=>'Fijo', 'provincia'=>'Cádiz', 'compania'=>null],
        '942' => ['tipo'=>'Fijo', 'provincia'=>'Cantabria', 'compania'=>null], '842' => ['tipo'=>'Fijo', 'provincia'=>'Cantabria', 'compania'=>null],
        '964' => ['tipo'=>'Fijo', 'provincia'=>'Castellón', 'compania'=>null], '864' => ['tipo'=>'Fijo', 'provincia'=>'Castellón', 'compania'=>null],
        '926' => ['tipo'=>'Fijo', 'provincia'=>'Ciudad Real', 'compania'=>null], '826' => ['tipo'=>'Fijo', 'provincia'=>'Ciudad Real', 'compania'=>null],
        '957' => ['tipo'=>'Fijo', 'provincia'=>'Córdoba', 'compania'=>null], '857' => ['tipo'=>'Fijo', 'provincia'=>'Córdoba', 'compania'=>null],
        '969' => ['tipo'=>'Fijo', 'provincia'=>'Cuenca', 'compania'=>null], '869' => ['tipo'=>'Fijo', 'provincia'=>'Cuenca', 'compania'=>null],
        '972' => ['tipo'=>'Fijo', 'provincia'=>'Girona', 'compania'=>null], '872' => ['tipo'=>'Fijo', 'provincia'=>'Girona', 'compania'=>null],
        '958' => ['tipo'=>'Fijo', 'provincia'=>'Granada', 'compania'=>null], '858' => ['tipo'=>'Fijo', 'provincia'=>'Granada', 'compania'=>null],
        '949' => ['tipo'=>'Fijo', 'provincia'=>'Guadalajara', 'compania'=>null], '849' => ['tipo'=>'Fijo', 'provincia'=>'Guadalajara', 'compania'=>null],
        '943' => ['tipo'=>'Fijo', 'provincia'=>'Gipuzkoa', 'compania'=>null], '843' => ['tipo'=>'Fijo', 'provincia'=>'Gipuzkoa', 'compania'=>null],
        '959' => ['tipo'=>'Fijo', 'provincia'=>'Huelva', 'compania'=>null], '859' => ['tipo'=>'Fijo', 'provincia'=>'Huelva', 'compania'=>null],
        '974' => ['tipo'=>'Fijo', 'provincia'=>'Huesca', 'compania'=>null], '874' => ['tipo'=>'Fijo', 'provincia'=>'Huesca', 'compania'=>null],
        '953' => ['tipo'=>'Fijo', 'provincia'=>'Jaén', 'compania'=>null], '853' => ['tipo'=>'Fijo', 'provincia'=>'Jaén', 'compania'=>null],
        '941' => ['tipo'=>'Fijo', 'provincia'=>'La Rioja', 'compania'=>null], '841' => ['tipo'=>'Fijo', 'provincia'=>'La Rioja', 'compania'=>null],
        '987' => ['tipo'=>'Fijo', 'provincia'=>'León', 'compania'=>null], '887' => ['tipo'=>'Fijo', 'provincia'=>'León', 'compania'=>null],
        '973' => ['tipo'=>'Fijo', 'provincia'=>'Lleida', 'compania'=>null], '873' => ['tipo'=>'Fijo', 'provincia'=>'Lleida', 'compania'=>null],
        '982' => ['tipo'=>'Fijo', 'provincia'=>'Lugo', 'compania'=>null], '882' => ['tipo'=>'Fijo', 'provincia'=>'Lugo', 'compania'=>null],
        '948' => ['tipo'=>'Fijo', 'provincia'=>'Navarra', 'compania'=>null], '848' => ['tipo'=>'Fijo', 'provincia'=>'Navarra', 'compania'=>null],
        '988' => ['tipo'=>'Fijo', 'provincia'=>'Ourense', 'compania'=>null], '888' => ['tipo'=>'Fijo', 'provincia'=>'Ourense', 'compania'=>null],
        '979' => ['tipo'=>'Fijo', 'provincia'=>'Palencia', 'compania'=>null], '879' => ['tipo'=>'Fijo', 'provincia'=>'Palencia', 'compania'=>null],
        '986' => ['tipo'=>'Fijo', 'provincia'=>'Pontevedra', 'compania'=>null], '886' => ['tipo'=>'Fijo', 'provincia'=>'Pontevedra', 'compania'=>null],
        '923' => ['tipo'=>'Fijo', 'provincia'=>'Salamanca', 'compania'=>null], '823' => ['tipo'=>'Fijo', 'provincia'=>'Salamanca', 'compania'=>null],
        '922' => ['tipo'=>'Fijo', 'provincia'=>'Santa Cruz de Tenerife', 'compania'=>null], '822' => ['tipo'=>'Fijo', 'provincia'=>'Santa Cruz de Tenerife', 'compania'=>null],
        '921' => ['tipo'=>'Fijo', 'provincia'=>'Segovia', 'compania'=>null], '821' => ['tipo'=>'Fijo', 'provincia'=>'Segovia', 'compania'=>null],
        '975' => ['tipo'=>'Fijo', 'provincia'=>'Soria', 'compania'=>null], '875' => ['tipo'=>'Fijo', 'provincia'=>'Soria', 'compania'=>null],
        '977' => ['tipo'=>'Fijo', 'provincia'=>'Tarragona', 'compania'=>null], '877' => ['tipo'=>'Fijo', 'provincia'=>'Tarragona', 'compania'=>null],
        '978' => ['tipo'=>'Fijo', 'provincia'=>'Teruel', 'compania'=>null], '878' => ['tipo'=>'Fijo', 'provincia'=>'Teruel', 'compania'=>null],
        '925' => ['tipo'=>'Fijo', 'provincia'=>'Toledo', 'compania'=>null], '825' => ['tipo'=>'Fijo', 'provincia'=>'Toledo', 'compania'=>null],
        '983' => ['tipo'=>'Fijo', 'provincia'=>'Valladolid', 'compania'=>null], '883' => ['tipo'=>'Fijo', 'provincia'=>'Valladolid', 'compania'=>null],
        '980' => ['tipo'=>'Fijo', 'provincia'=>'Zamora', 'compania'=>null], '880' => ['tipo'=>'Fijo', 'provincia'=>'Zamora', 'compania'=>null],
        '600' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Vodafone'], '601' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Vodafone'],
        '602' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Yoigo'], '603' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Yoigo'],
        '605' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Orange'], '606' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'],
        '607' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Vodafone'], '608' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'],
        '609' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'], '610' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'],
        '611' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Vodafone'], '612' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'],
        '613' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'], '615' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Orange'],
        '616' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'], '617' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Vodafone'],
        '618' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'], '619' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'],
        '620' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'], '621' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'],
        '622' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Yoigo'], '623' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'],
        '624' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'], '625' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Orange'],
        '626' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'], '627' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Vodafone'],
        '628' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'], '629' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'],
        '630' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'], '632' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Orange'],
        '633' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Yoigo'], '634' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Vodafone'],
        '635' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Orange'], '636' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'],
        '638' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'], '639' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'],
        '640' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Yoigo'], '641' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Orange'],
        '642' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Orange'], '643' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Orange'],
        '644' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Vodafone'], '645' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Orange'],
        '646' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'], '647' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Vodafone'],
        '648' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'], '649' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'],
        '650' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'], '651' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'],
        '652' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Orange'], '653' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Orange'],
        '654' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Orange'], '655' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Orange'],
        '656' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Orange'], '657' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Orange'],
        '658' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Orange'], '659' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'],
        '660' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'], '661' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Vodafone'],
        '662' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Vodafone'], '663' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Vodafone'],
        '664' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Vodafone'], '665' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Orange'],
        '666' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Vodafone'], '667' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Vodafone'],
        '668' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Orange'], '669' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'],
        '670' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Vodafone'], '671' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Vodafone'],
        '672' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Vodafone'], '673' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Orange'],
        '674' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Vodafone'], '675' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Orange'],
        '676' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Vodafone'], '677' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Vodafone'],
        '678' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Vodafone'], '679' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'],
        '680' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'], '681' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'],
        '682' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'], '683' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'],
        '684' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Orange'], '685' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Orange'],
        '686' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Vodafone'], '687' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Vodafone'],
        '688' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Orange'], '689' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'],
        '690' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'], '691' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'],
        '692' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'], '693' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Orange'],
        '694' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Vodafone'], '695' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Orange'],
        '696' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'], '697' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Vodafone'],
        '698' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Vodafone'], '699' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'],
        '711' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Vodafone'], '717' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Orange'],
        '722' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Yoigo'], '724' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Vodafone'],
        '727' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Orange'], '728' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Orange'],
        '733' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Vodafone'], '744' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Vodafone'],
        '747' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Orange'],
    ];
}

/**
 * Maneja la creación automática de CPT 'numero_telefonico' si no existe al acceder a su URL.
 * También asigna automáticamente prefijo y provincia. Esta versión está refactorizada para
 * mayor claridad, robustez y mejor registro de errores.
 */
add_action( 'template_redirect', 'gp_denuncias_crear_numero_al_visitar', 5 );

function gp_denuncias_crear_numero_al_visitar() {
    // Condiciones para ejecutar: es un 404, para nuestro CPT y tenemos un slug de número en la URL.
    if ( ! is_404() || get_query_var('post_type') !== 'numero_telefonico' || empty(get_query_var('name')) ) {
        return;
    }

    $numero_slug = sanitize_title( get_query_var('name') );
    
    // Comprobar si ya existe un post con ese slug para evitar duplicados.
    $existing_post = get_page_by_path( $numero_slug, OBJECT, 'numero_telefonico' );
    if ( $existing_post ) {
        // Si por alguna razón la URL da 404 pero el post existe, redirigimos a la URL correcta.
        // Esto puede pasar si las reglas de reescritura no están actualizadas.
        wp_safe_redirect( get_permalink( $existing_post->ID ) );
        exit();
    }

    // Limpiar el slug para obtener solo dígitos.
    $numero_limpio = preg_replace( '/[^0-9]/', '', $numero_slug );

    // Validar que el número limpio tiene una longitud razonable.
    if ( empty( $numero_limpio ) || strlen( $numero_limpio ) < 7 ) {
        // No es un número válido, no hacemos nada.
        return;
    }

    // Crear el nuevo post para el número de teléfono.
    $new_post_id = wp_insert_post( array(
        'post_title'    => $numero_limpio,
        'post_name'     => $numero_limpio,
        'post_type'     => 'numero_telefonico',
        'post_status'   => 'publish',
    ), true );

    if ( is_wp_error( $new_post_id ) ) {
        error_log( "GP Denuncias Error: No se pudo crear el CPT para el número '{$numero_limpio}'. Error: " . $new_post_id->get_error_message() );
        return;
    }

    // Asignar taxonomías (prefijo y provincia).
    gp_denuncias_asignar_taxonomias_a_numero( $new_post_id, $numero_limpio );

    // Redirigir a la URL del post recién creado.
    if ( ! headers_sent() ) {
        wp_safe_redirect( get_permalink( $new_post_id ) );
        exit();
    } else {
        error_log( "GP Denuncias Warning: No se pudo redirigir al nuevo post ID {$new_post_id} porque los encabezados ya fueron enviados." );
    }
}

/**
 * Función de ayuda para asignar TODAS las taxonomías a un post de número telefónico
 * usando el diccionario de prefijos centralizado.
 *
 * @param int    $post_id ID del post a actualizar.
 * @param string $numero  El número de teléfono limpio.
 */
function gp_denuncias_asignar_taxonomias_a_numero( $post_id, $numero ) {
    $diccionario = gp_denuncias_get_prefijo_dictionary();
    $info_prefijo = null;
    $prefijo_encontrado = '';

    // Lógica para encontrar el prefijo más largo posible (3 dígitos primero, luego 2)
    if ( strlen( $numero ) >= 9 ) {
        $prefijo_3_digitos = substr( $numero, 0, 3 );
        $prefijo_2_digitos = substr( $numero, 0, 2 );

        if ( isset( $diccionario[ $prefijo_3_digitos ] ) ) {
            $prefijo_encontrado = $prefijo_3_digitos;
            $info_prefijo = $diccionario[ $prefijo_3_digitos ];
        } elseif ( isset( $diccionario[ $prefijo_2_digitos ] ) ) {
            $prefijo_encontrado = $prefijo_2_digitos;
            $info_prefijo = $diccionario[ $prefijo_2_digitos ];
        }
    }

    // Si no encontramos información, no podemos asignar nada.
    if ( ! $info_prefijo ) {
        error_log( "GP Denuncias Info: No se encontró información de prefijo para el número '{$numero}' (Post ID: {$post_id})." );
        return;
    }

    // 1. Asignar Prefijo
    // Asegurarse de que el término de prefijo exista antes de asignarlo.
    if ( ! term_exists( $prefijo_encontrado, 'prefijo' ) ) {
        wp_insert_term( $prefijo_encontrado, 'prefijo' );
    }
    wp_set_object_terms( $post_id, $prefijo_encontrado, 'prefijo', false );

    // 2. Asignar Tipo de Teléfono (Móvil/Fijo)
    if ( ! empty( $info_prefijo['tipo'] ) ) {
        wp_set_object_terms( $post_id, $info_prefijo['tipo'], 'tipo', false );
    }

    // 3. Asignar Compañía
    if ( ! empty( $info_prefijo['compania'] ) ) {
        wp_set_object_terms( $post_id, $info_prefijo['compania'], 'compania', false );
    }

    // 4. Asignar Provincia (solo para fijos)
    if ( $info_prefijo['tipo'] === 'Fijo' && ! empty( $info_prefijo['provincia'] ) ) {
        wp_set_object_terms( $post_id, $info_prefijo['provincia'], 'provincia', false );
    }
}

/**
 * Incrementa y devuelve el contador de visitas para un post.
 * Utiliza un campo personalizado de ACF para almacenar las visitas.
 *
 * @param int $post_id ID del post.
 * @return int El número total de visitas actualizado.
 */
function gp_denuncias_get_and_update_view_count( $post_id ) {
    if ( !function_exists('get_field') || !function_exists('update_field') ) {
        return 0; // ACF no está disponible.
    }

    $count_key = 'contador_visitas';
    $count = (int) get_field( $count_key, $post_id );

    // Incrementar el contador solo para visitantes reales (no admins, bots, etc.)
    // y solo una vez por carga de página para evitar conteos múltiples.
    if ( !is_admin() && !is_robots() && !is_preview() && !defined('DOING_AJAX') && !defined('DOING_CRON') ) {
        static $counted_posts = array();
        if ( !isset( $counted_posts[$post_id] ) ) {
            $count++;
            update_field( $count_key, $count, $post_id );
            $counted_posts[$post_id] = true;
        }
    }

    return $count;
}


/**
 * Guarda los campos adicionales del formulario de comentarios como metadatos del comentario.
 */
function gp_denuncias_save_comment_meta_data( $comment_id ) {
    if ( isset( $_POST['quien_era'] ) ) {
        $quien_era = sanitize_text_field( $_POST['quien_era'] );
        add_comment_meta( $comment_id, 'quien_era', $quien_era );
    }

    // Guardar el tipo de denuncia y asignar la taxonomía al post
    if ( isset( $_POST['tipo_denuncia'] ) && $_POST['tipo_denuncia'] != '-1' ) {
        $term_slug = sanitize_text_field( $_POST['tipo_denuncia'] );
        $term = get_term_by( 'slug', $term_slug, 'tipo_denuncia' );

        if ( $term && ! is_wp_error( $term ) ) {
            // Guardamos el nombre del término para mostrarlo fácilmente.
            add_comment_meta( $comment_id, 'tipo_denuncia_nombre', $term->name );

            // Asignamos el término al post usando su nombre, no su ID.
            // Esto evita que WordPress cree términos numéricos si el ID no existe.
            $comment = get_comment( $comment_id );
            $post_id = $comment->comment_post_ID;
            wp_set_post_terms( $post_id, $term->name, 'tipo_denuncia', true ); // El 'true' es para añadir y no sobreescribir
        }
    }
}
add_action( 'comment_post', 'gp_denuncias_save_comment_meta_data' );

// La visualización de los metadatos de los comentarios ahora es manejada
// exclusivamente por la función de callback de comentarios del tema
// ('mi_tema_limpio_comment_template') para evitar la duplicación de contenido.
// La función 'gp_denuncias_display_comment_meta_data' y su filtro han sido eliminados.

/**
 * Asigna el valor del campo de autor personalizado al autor del comentario.
 */
add_filter( 'preprocess_comment', 'gp_denuncias_assign_custom_author' );
function gp_denuncias_assign_custom_author( $commentdata ) {
    if ( isset( $_POST['custom_author'] ) && ! empty( $_POST['custom_author'] ) ) {
        $commentdata['comment_author'] = sanitize_text_field( $_POST['custom_author'] );
    }
    return $commentdata;
}

/**
 * Modifica los campos del formulario de comentarios por defecto.
 * Hace que el autor y el email no sean requeridos y elimina los campos de email, url y cookies.
 */
add_filter( 'comment_form_default_fields', 'gp_denuncias_customize_comment_fields' );
function gp_denuncias_customize_comment_fields( $fields ) {
    // Hacemos que el campo de autor (nombre) no sea requerido
    if ( isset( $fields['author'] ) ) {
        $fields['author'] = str_replace( 'required="required"', '', $fields['author'] );
    }

    // Eliminamos completamente los campos de email, url y cookies
    unset( $fields['email'] );
    unset( $fields['url'] );
    unset( $fields['cookies'] );

    return $fields;
}

/**
 * Hace que el campo de texto del comentario no muestre el asterisco de "requerido"
 * aunque siga siéndolo, para mantener la estética.
 */
add_filter('comment_form_defaults', 'gp_denuncias_customize_comment_field_text');
function gp_denuncias_customize_comment_field_text( $defaults ) {
    $defaults['comment_field'] = str_replace( 'required="required"', '', $defaults['comment_field'] );
    return $defaults;
}

// --- AJAX Functionality ---

/**
 * Enqueue scripts for AJAX search.
 */
function spam_reports_enqueue_ajax_search_scripts() {
    if ( is_front_page() ) {
        // Use the theme's JS file path for simplicity, assuming the plugin is bundled with the theme.
        $script_path = get_stylesheet_directory_uri() . '/js/ajax-search.js';
        $script_asset_path = get_stylesheet_directory() . '/js/ajax-search.js';

        if ( file_exists( $script_asset_path ) ) {
            wp_enqueue_script(
                'spam-reports-ajax-search',
                $script_path,
                array(),
                filemtime( $script_asset_path ),
                true
            );

            wp_localize_script(
                'spam-reports-ajax-search',
                'spamReportsAjax',
                array(
                    'ajax_url'       => admin_url( 'admin-ajax.php' ),
                    'nonce'          => wp_create_nonce( 'spam_reports_search_nonce' ),
                    'original_title' => get_bloginfo( 'name' ) . ' - ' . get_bloginfo( 'description' ),
                    'i18n'           => array(
                        'invalidNumber' => __( 'Por favor, introduce un número de teléfono válido.', 'spam-reports-core' ),
                        'genericError'  => __( 'Ha ocurrido un error. Por favor, inténtalo de nuevo.', 'spam-reports-core' ),
                    ),
                )
            );
        }
    }
}
add_action( 'wp_enqueue_scripts', 'spam_reports_enqueue_ajax_search_scripts' );

/**
 * Handles the AJAX request for searching/creating a phone number post.
 * Returns the rendered HTML of the content part.
 */
function spam_reports_ajax_search_handler() {
    // 1. Security Check
    check_ajax_referer( 'spam_reports_search_nonce', 'nonce' );

    // 2. Get and Sanitize Input
    if ( ! isset( $_POST['phone_number'] ) ) {
        wp_send_json_error( array( 'message' => __( 'No se proporcionó ningún número.', 'spam-reports-core' ) ) );
    }
    $phone_number = sanitize_text_field( $_POST['phone_number'] );
    $numero_limpio = preg_replace( '/[^0-9]/', '', $phone_number );

    if ( strlen( $numero_limpio ) < 7 ) {
        wp_send_json_error( array( 'message' => __( 'El número de teléfono parece ser inválido.', 'spam-reports-core' ) ) );
    }

    // 3. Look for existing post
    $post = get_page_by_title( $numero_limpio, OBJECT, 'numero_telefonico' );

    if ( ! $post ) {
        // 4. Post does not exist, create it
        $new_post_id = wp_insert_post( array(
            'post_title'    => $numero_limpio,
            'post_name'     => $numero_limpio,
            'post_type'     => 'numero_telefonico',
            'post_status'   => 'publish',
        ), true );

        if ( is_wp_error( $new_post_id ) ) {
            error_log( 'Spam Reports Core Error: Failed to create post for number ' . $numero_limpio . ' - ' . $new_post_id->get_error_message() );
            wp_send_json_error( array( 'message' => __( 'No se pudo crear el registro para este número.', 'spam-reports-core' ) ) );
        }

        // Assign taxonomies
        gp_denuncias_asignar_taxonomias_a_numero( $new_post_id, $numero_limpio );
        $post = get_post( $new_post_id );
    }
    
    // 5. Setup post data and render the template part to a variable
    global $post;
    setup_postdata( $post );

    ob_start();
    get_template_part( 'template-parts/content', 'numero' );
    $html_content = ob_get_clean();

    wp_reset_postdata();

    // 6. Send the response
    wp_send_json_success( array(
        'html'      => $html_content,
        'permalink' => get_permalink( $post->ID ),
        'title'     => get_the_title( $post->ID ),
    ) );
}
add_action( 'wp_ajax_nopriv_spam_reports_search', 'spam_reports_ajax_search_handler' );
add_action( 'wp_ajax_spam_reports_search', 'spam_reports_ajax_search_handler' );

/**
 * Enqueue scripts for lazy loading comments.
 */
function spam_reports_enqueue_lazy_load_scripts() {
    if ( is_singular( 'numero_telefonico' ) ) {
        $script_path = get_stylesheet_directory_uri() . '/js/lazy-load-comments.js';
        $script_asset_path = get_stylesheet_directory() . '/js/lazy-load-comments.js';

        if ( file_exists( $script_asset_path ) ) {
            wp_enqueue_script(
                'spam-reports-lazy-load',
                $script_path,
                array(),
                filemtime( $script_asset_path ),
                true
            );

            wp_localize_script(
                'spam-reports-lazy-load',
                'lazyLoadComments',
                array(
                    'ajax_url' => admin_url( 'admin-ajax.php' ),
                    'nonce'    => wp_create_nonce( 'spam_reports_load_more_nonce' ),
                    'post_id'  => get_the_ID(),
                )
            );
        }
    }
}
add_action( 'wp_enqueue_scripts', 'spam_reports_enqueue_lazy_load_scripts' );

/**
 * Handles the AJAX request for loading more comments.
 */
function spam_reports_load_more_comments_handler() {
    // 1. Security Check
    check_ajax_referer( 'spam_reports_load_more_nonce', 'nonce' );

    // 2. Get and Sanitize Input
    $post_id = isset( $_POST['post_id'] ) ? absint( $_POST['post_id'] ) : 0;
    $page = isset( $_POST['page'] ) ? absint( $_POST['page'] ) : 2;
    $comments_per_page = get_option( 'comments_per_page' ); // Standard WordPress setting

    if ( ! $post_id ) {
        wp_send_json_error( array( 'message' => 'Invalid Post ID.' ) );
    }

    // 3. Query Comments
    $comment_args = array(
        'post_id' => $post_id,
        'status'  => 'approve',
        'orderby' => 'comment_date_gmt',
        'order'   => 'ASC',
        'number'  => $comments_per_page,
        'paged'   => $page,
    );
    $comments_query = new WP_Comment_Query( $comment_args );
    $comments = $comments_query->comments;

    if ( ! $comments ) {
        wp_send_json_success( array( 'html' => '', 'has_more' => false ) );
        return;
    }

    // 4. Render HTML
    ob_start();
    wp_list_comments( array(
        'per_page'    => $comments_per_page,
        'page'        => $page,
        'style'       => 'ol',
        'short_ping'  => true,
        'avatar_size' => 0, // Assuming no avatars based on theme style
        'callback'    => 'gp_denuncias_comment_callback', // Use the same custom callback
    ), $comments );
    $html = ob_get_clean();

    // 5. Check if there are more comments for the next page
    $next_page_args = $comment_args;
    $next_page_args['paged'] = $page + 1;
    $next_page_query = new WP_Comment_Query( $next_page_args );
    $has_more = $next_page_query->comments ? true : false;
    
    wp_send_json_success( array( 'html' => $html, 'has_more' => $has_more ) );
}
add_action( 'wp_ajax_nopriv_spam_reports_load_more_comments', 'spam_reports_load_more_comments_handler' );
add_action( 'wp_ajax_spam_reports_load_more_comments', 'spam_reports_load_more_comments_handler' );
