<?php
/**
 * Funciones para el tema hijo Limpio - VERSIÓN FINAL Y COMPLETA
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Salir si se accede directamente.
}

/**
 * Carga todos los archivos de funciones modulares del tema desde la carpeta /inc.
 */
$archivos_inc = array(
    '/inc/post-types.php',      // Define los Tipos de Post y Taxonomías.
    '/inc/helpers.php',         // Contiene la lógica principal de creación de números.
    '/inc/comment-functions.php', // Personaliza el formulario y la lista de comentarios.
    '/inc/template-functions.php', // Contiene las funciones de ayuda para las plantillas.
    '/inc/enqueue.php',         // Carga los scripts y estilos.
    '/inc/widgets.php',         // Registra los widgets personalizados.
    '/inc/customizer.php',      // Añade opciones al Personalizador de Temas.
);

foreach ( $archivos_inc as $archivo ) {
    if ( file_exists( get_stylesheet_directory() . $archivo ) ) {
        require_once get_stylesheet_directory() . $archivo;
    }
}

/**
 * Registra y procesa el shortcode del buscador en el Hero.
 * Muestra el formulario y los resultados en la misma página.
 */
// El shortcode [buscador_hero] y su lógica asociada han sido eliminados.
// La funcionalidad de búsqueda ahora es manejada por el sistema de redirección
// del tema y la creación de posts es gestionada por el plugin 'spam-reports-core',
// lo cual es una implementación más moderna y eficiente.

/**
 * Modifica la consulta de búsqueda principal de WordPress para incluir
 * nuestro tipo de contenido personalizado 'numero_telefonico'.
 */
function mi_tema_limpio_incluir_cpt_en_busqueda( $query ) {
    if ( ! is_admin() && $query->is_main_query() && $query->is_search() ) {
        $query->set( 'post_type', array( 'post', 'page', 'numero_telefonico' ) );
    }
}
add_action( 'pre_get_posts', 'mi_tema_limpio_incluir_cpt_en_busqueda' );

/**
 * Intercepta y procesa las búsquedas personalizadas de 'telefono_search'.
 */
function mi_tema_limpio_handle_custom_search_redirect() {
    if ( isset( $_GET['telefono_search'] ) && ! empty( $_GET['telefono_search'] ) ) {
        $numero_buscado = sanitize_text_field( $_GET['telefono_search'] );

        // Paso 1: Limpiamos el número de cualquier carácter no deseado.
        $numero_limpio = preg_replace('/[^0-9]/', '', $numero_buscado);
        
        // Paso 2: Eliminamos el prefijo '34' si existe.
        if (strpos($numero_limpio, '34') === 0) {
            $numero_limpio = substr($numero_limpio, 2);
        }

        // Paso 3: Validamos el número LIMPIO con la expresión regular.
        // Se aceptan números que empiezan con 6, 7, 8 o 9 y tienen 8 dígitos más.
        $es_numero_valido = preg_match('/^[6789]\d{8}$/', $numero_limpio);
        
        if ( $es_numero_valido ) {
            $url_destino = home_url( '/numero/' . $numero_limpio . '/' );
            wp_safe_redirect( $url_destino, 301 );
            exit();
        } else {
            // Manejamos números no válidos de forma más amigable
            $url_destino = add_query_arg( 'error', 'invalid_phone_number', home_url( '/' ) );
            wp_safe_redirect( $url_destino, 301 );
            exit();
        }
    }
}
add_action( 'template_redirect', 'mi_tema_limpio_handle_custom_search_redirect', 1 );


/**
 * Inyecta el CSS crítico del Hero para evitar el FOUC (chispazo).
 *
 * @hook wp_head
 */
function mi_tema_limpio_solucion_fouc_hero() {
    // Solo se ejecuta en la página de inicio para máxima eficiencia
    if ( is_front_page() || is_home() ) {
        $critical_css = '
            .home-hero-custom-style {
                background-color: #0d6efd;
                color: #fff;
                padding: 60px 0;
            }
            .home-hero-custom-style .hero-logo {
                margin-bottom: 30px;
                display: block;
            }
            .home-hero-custom-style .hero-title {
                color: #fff;
                font-size: 44px;
                text-align: center;
            }
            .search-form-hero-custom {
                max-width: 600px;
                margin: 0 auto;
            }
            .search-form-hero-custom .search-field-hero-custom {
                height: 55px;
                font-size: 18px;
            }
            .search-form-hero-custom .search-submit-hero-custom {
                background: #fff;
                border: none;
            }
        ';
        echo '<style id="fouc-hero-fix">' . $critical_css . '</style>';
    }
}
add_action( 'wp_head', 'mi_tema_limpio_solucion_fouc_hero', 1 );


/**
 * Registra la nueva barra lateral para el blog.
 */
function mi_tema_limpio_widgets_init() {
    register_sidebar( array(
        'name'          => 'Sidebar del Blog',
        'id'            => 'sidebar-blog',
        'description'   => 'Widgets para las entradas del blog.',
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ) );
}
add_action( 'widgets_init', 'mi_tema_limpio_widgets_init' );


// La registración de los Custom Post Types y Taxonomías ahora se maneja
// exclusivamente a través del plugin 'spam-reports-core' para mantener
// la funcionalidad separada de la presentación y mejorar la estabilidad.


add_action( 'wp_enqueue_scripts', 'load_dashicons_frontend' );
function load_dashicons_frontend() {
    wp_enqueue_style( 'dashicons' );
}

/**
 * Personaliza el título del sitio para el tema hijo.
 *
 * @package GeneratePress Child
 */

// Elimina la función de título original de GeneratePress.
function remove_generatepress_site_title() {
    remove_action( 'generate_site_title', 'generate_construct_site_title' );
}
add_action( 'after_setup_theme', 'remove_generatepress_site_title' );

// Añade tu propio título con el formato deseado.
function generate_child_site_title() {
    ?>

    <?php
}
add_action( 'generate_site_title', 'generate_child_site_title' );

// Asegúrate de que no haya un logo si estás usando el título en texto.
function remove_generatepress_site_logo() {
    remove_action( 'generate_site_title', 'generate_construct_site_logo' );
}
add_action( 'after_setup_theme', 'remove_generatepress_site_logo' );




// La función 'auto_asignar_tipo_por_prefijo' ha sido eliminada.
// La asignación de todas las taxonomías, incluido el 'tipo', ahora se gestiona
// de forma centralizada en la función 'gp_denuncias_asignar_taxonomias_a_numero'
// dentro del plugin 'spam-reports-core' para mayor eficiencia y claridad.




// El código de la función 'mi_tema_limpio_comment_callback' ha sido eliminado de aquí
// y su lógica se ha fusionado en la función 'mi_tema_limpio_comment_template'
// dentro del archivo /inc/comment-functions.php. Esto centraliza la lógica
// de visualización de comentarios en un solo lugar y corrige el error de visualización.




?>