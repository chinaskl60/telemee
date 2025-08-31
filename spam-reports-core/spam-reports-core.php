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
 * Obtiene el prefijo de la taxonomía 'prefijo' que coincide con el inicio de un número.
 * Comprueba primero los prefijos más largos para mayor especificidad.
 *
 * @param string $numero_telefono El número de teléfono completo.
 * @return string|false El nombre/slug del término de prefijo encontrado, o false si no hay coincidencia.
 */
function gp_denuncias_obtener_prefijo_registrado( $numero_telefono ) {
    if ( empty( $numero_telefono ) ) {
        return false;
    }

    $numero_limpio = preg_replace( '/[^0-9]/', '', $numero_telefono );
    if ( empty( $numero_limpio ) ) {
        return false;
    }

    $terminos_prefijo = get_terms( array(
        'taxonomy'   => 'prefijo',
        'hide_empty' => false,
    ) );

    if ( empty( $terminos_prefijo ) || is_wp_error( $terminos_prefijo ) ) {
        return false;
    }

    // Ordenar los términos por la longitud de su nombre/slug (prefijo) en orden descendente
    usort( $terminos_prefijo, function( $a, $b ) {
        return strlen( $b->name ) - strlen( $a->name ); // Asume que $term->name es el prefijo numérico
    });

    foreach ( $terminos_prefijo as $term_prefijo ) {
        $prefijo_actual = $term_prefijo->name; // Asumimos que el nombre del término es el prefijo numérico
                                            // Si usas el slug como prefijo numérico, cambia a $term_prefijo->slug

        if ( strpos( $numero_limpio, $prefijo_actual ) === 0 ) { // Comprueba si el número comienza con este prefijo
            return $prefijo_actual; // Devuelve el primer prefijo coincidente (el más largo)
        }
    }

    return false; // No se encontró ningún prefijo registrado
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
 * Función de ayuda para asignar prefijo y provincia a un post de número telefónico.
 *
 * @param int    $post_id ID del post a actualizar.
 * @param string $numero  El número de teléfono limpio.
 */
function gp_denuncias_asignar_taxonomias_a_numero( $post_id, $numero ) {
    // 1. Asignar Prefijo
    $prefijo_encontrado = gp_denuncias_obtener_prefijo_registrado( $numero );

    if ( ! $prefijo_encontrado ) {
        error_log( "GP Denuncias Info: No se encontró un prefijo registrado para el número '{$numero}' (Post ID: {$post_id})." );
        return; // No podemos continuar si no hay prefijo.
    }
    
    wp_set_object_terms( $post_id, $prefijo_encontrado, 'prefijo', false );

    // 2. Asignar Provincia (basado en el prefijo)
    
    // Primero, verificar que ACF (Advanced Custom Fields) está activo.
    if ( ! function_exists( 'get_field' ) ) {
        error_log( "GP Denuncias Warning: La función get_field() de ACF no existe. No se puede asignar provincia al Post ID {$post_id}." );
        return;
    }

    $term_prefijo = get_term_by( 'name', $prefijo_encontrado, 'prefijo' );
    if ( ! $term_prefijo || is_wp_error( $term_prefijo ) ) {
        error_log( "GP Denuncias Error: Se encontró el prefijo '{$prefijo_encontrado}' pero no se pudo obtener su objeto de término (Post ID: {$post_id})." );
        return;
    }

    // Nombre del campo ACF que relaciona el prefijo con la provincia.
    $nombre_campo_acf = 'provincia_asociada_al_prefijo';
    $provincia_term_obj = get_field( $nombre_campo_acf, 'prefijo_' . $term_prefijo->term_id );

    if ( empty( $provincia_term_obj ) ) {
        error_log( "GP Denuncias Info: El prefijo '{$prefijo_encontrado}' (Term ID: {$term_prefijo->term_id}) no tiene una provincia asociada en el campo ACF '{$nombre_campo_acf}' (Post ID: {$post_id})." );
        return;
    }

    $nombre_provincia = '';
    // ACF puede devolver un objeto de término o un array.
    if ( is_object( $provincia_term_obj ) && isset( $provincia_term_obj->name ) ) {
        $nombre_provincia = $provincia_term_obj->name;
    } elseif ( is_array( $provincia_term_obj ) && isset( $provincia_term_obj['name'] ) ) {
        $nombre_provincia = $provincia_term_obj['name'];
    } elseif ( is_string( $provincia_term_obj ) ) {
        $nombre_provincia = $provincia_term_obj;
    }

    if ( ! empty( $nombre_provincia ) ) {
        // Verificar que el término de provincia realmente existe antes de asignarlo.
        if ( term_exists( $nombre_provincia, 'provincia' ) ) {
            wp_set_object_terms( $post_id, $nombre_provincia, 'provincia', false );
        } else {
            error_log( "GP Denuncias Error: Se intentó asignar la provincia '{$nombre_provincia}' pero no existe como término en la taxonomía 'provincia' (Post ID: {$post_id})." );
        }
    } else {
        error_log( "GP Denuncias Warning: Se obtuvo un valor para el campo '{$nombre_campo_acf}' pero no se pudo extraer un nombre de provincia válido. Valor recibido: " . print_r( $provincia_term_obj, true ) );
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

/**
 * Muestra los metadatos adicionales en el contenido del comentario.
 */
function gp_denuncias_display_comment_meta_data( $comment_text ) {
    $quien_era = get_comment_meta( get_comment_ID(), 'quien_era', true );
    $tipo_de_llamada = get_comment_meta( get_comment_ID(), 'tipo_de_llamada', true );

    $meta_html = '';
    if ( ! empty( $quien_era ) ) {
        $meta_html .= '<p><strong>' . esc_html__( '¿Quién era?', 'spam-reports-core' ) . '</strong> ' . esc_html( $quien_era ) . '</p>';
    }
    if ( ! empty( $tipo_de_llamada ) ) {
        $meta_html .= '<p><strong>' . esc_html__( 'Tipo de llamada:', 'spam-reports-core' ) . '</strong> ' . esc_html( $tipo_de_llamada ) . '</p>';
    }

    $tipo_denuncia_nombre = get_comment_meta( get_comment_ID(), 'tipo_denuncia_nombre', true );
    if ( ! empty( $tipo_denuncia_nombre ) ) {
        $meta_html .= '<p><strong>' . esc_html__( 'Tipo de denuncia:', 'spam-reports-core' ) . '</strong> ' . esc_html( $tipo_denuncia_nombre ) . '</p>';
    }

    return $meta_html . $comment_text;
}
add_filter( 'comment_text', 'gp_denuncias_display_comment_meta_data' );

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
