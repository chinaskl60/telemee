<?php
/**
 * Registrar los widgets personalizados del tema.
 * Este archivo contiene las clases para todos los widgets personalizados.
 *
 * @package TemaDenunciasLimpio
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

/**
 * Registra todos los widgets del tema.
 * Esta función ahora registra tanto el widget de Top Spam como el de Búsqueda.
 */
function mi_tema_limpio_register_widgets() {
    register_widget( 'Mi_Tema_Limpio_Top_Spam_Widget' );
    register_widget( 'Mi_Tema_Limpio_Search_Widget' );
}
add_action( 'widgets_init', 'mi_tema_limpio_register_widgets' );

// =========================================================================
// WIDGET 1: TOP NÚMEROS SPAM (VERSIÓN FINAL CON TÍTULO CORREGIDO)
// =========================================================================

/**
 * Clase del Widget personalizado para mostrar los números más denunciados.
 */
class Mi_Tema_Limpio_Top_Spam_Widget extends WP_Widget {

    /**
     * Constructor del widget.
     */
    public function __construct() {
        parent::__construct(
            'mi_tema_limpio_top_spam_widget',
            esc_html__( '(Tema Denuncias) Top Números Spam', 'tema-denuncias-limpio' ),
            array( 'description' => esc_html__( 'Muestra los números de teléfono más denunciados.', 'tema-denuncias-limpio' ) )
        );
    }

    /**
     * Muestra el contenido del widget en el frontend.
     */
    public function widget( $args, $instance ) {
        echo $args['before_widget'];

        // --- INICIO DE LA CORRECCIÓN ---
        // Comprobamos si el usuario ha guardado un título y lo mostramos.
        if ( ! empty( $instance['title'] ) ) {
            $title = apply_filters( 'widget_title', $instance['title'] );
            echo $args['before_title'] . $title . $args['after_title'];
        }
        // --- FIN DE LA CORRECCIÓN ---

        $query_args = array(
            'post_type'      => 'numero_telefonico',
            'posts_per_page' => 5,
            'orderby'        => 'comment_count',
            'order'          => 'DESC',
        );
        $top_posts_query = new WP_Query( $query_args );

        if ( $top_posts_query->have_posts() ) {
            echo '<ul>';
            while ( $top_posts_query->have_posts() ) {
                $top_posts_query->the_post();
                echo '<li>';
                echo '<a href="' . esc_url( get_permalink() ) . '">' . esc_html( get_the_title() ) . '</a>';
                echo '<span>(' . esc_html( get_comments_number() ) . ' ' . esc_html__( 'denuncias', 'tema-denuncias-limpio' ) . ')</span>';
                echo '</li>';
            }
            echo '</ul>';
            wp_reset_postdata();
        } else {
            echo '<p>' . esc_html__( 'No hay denuncias aún.', 'tema-denuncias-limpio' ) . '</p>';
        }

        echo $args['after_widget'];
    }

    /**
     * Muestra el formulario de ajustes del widget en el backend.
     */
    public function form( $instance ) {
        // --- INICIO DE LA CORRECCIÓN ---
        // Obtenemos el título guardado o usamos uno por defecto.
        $title = isset( $instance['title'] ) ? $instance['title'] : esc_html__( 'Top Teléfonos Denunciados', 'tema-denuncias-limpio' );
        ?>
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_html_e( 'Título:', 'tema-denuncias-limpio' ); ?></label>
            <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>">
        </p>
        <?php
        // --- FIN DE LA CORRECCIÓN ---
    }

    /**
     * Procesa y guarda los ajustes del widget.
     */
    public function update( $new_instance, $old_instance ) {
        $instance          = array();
        // --- INICIO DE LA CORRECCIÓN ---
        // Nos aseguramos de guardar el título de forma segura.
        $instance['title'] = ( ! empty( $new_instance['title'] ) ) ? sanitize_text_field( $new_instance['title'] ) : '';
        // --- FIN DE LA CORRECCIÓN ---
        return $instance;
    }
}


// =========================================================================
// WIDGET 2: BUSCADOR DE NÚMEROS (VERSIÓN FINAL)
// =========================================================================

/**
 * Clase del Widget personalizado para mostrar un formulario de búsqueda.
 */
class Mi_Tema_Limpio_Search_Widget extends WP_Widget {

    /**
     * Constructor del widget.
     */
    public function __construct() {
        parent::__construct(
            'mi_tema_limpio_search_widget',
            esc_html__( '(Tema Denuncias) Buscador de Números', 'tema-denuncias-limpio' ),
            array( 'description' => esc_html__( 'Muestra un formulario para buscar números de teléfono.', 'tema-denuncias-limpio' ) )
        );
    }

    /**
     * Muestra el contenido del widget en el frontend.
     * VERSIÓN FINAL: Usa el mecanismo de búsqueda personalizado del tema (telefono_search).
     */
    public function widget( $args, $instance ) {
        echo $args['before_widget'];

        if ( ! empty( $instance['title'] ) ) {
            $title = apply_filters( 'widget_title', $instance['title'] );
            echo $args['before_title'] . $title . $args['after_title'];
        }
        ?>
        <form role="search" method="get" class="search-form-widget" action="<?php echo esc_url( home_url( '/' ) ); ?>">
            <label class="screen-reader-text" for="search-field-widget-<?php echo esc_attr( $this->id ); ?>"><?php esc_html_e( 'Buscar:', 'tema-denuncias-limpio' ); ?></label>
            <input type="search" id="search-field-widget-<?php echo esc_attr( $this->id ); ?>" class="search-field" placeholder="<?php esc_attr_e( 'Introduce un número...', 'tema-denuncias-limpio' ); ?>" value="" name="telefono_search" required />
            <input type="submit" class="search-submit" value="<?php esc_attr_e( 'Buscar', 'tema-denuncias-limpio' ); ?>" />
        </form>
        <?php
        echo $args['after_widget'];
    }

    /**
     * Muestra el formulario de ajustes del widget en el backend.
     */
    public function form( $instance ) {
        $title = isset( $instance['title'] ) ? $instance['title'] : esc_html__( 'Buscar Número', 'tema-denuncias-limpio' );
        ?>
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_html_e( 'Título:', 'tema-denuncias-limpio' ); ?></label>
            <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>">
        </p>
        <?php
    }

    /**
     * Procesa y guarda los ajustes del widget.
     */
    public function update( $new_instance, $old_instance ) {
        $instance          = array();
        $instance['title'] = ( ! empty( $new_instance['title'] ) ) ? sanitize_text_field( $new_instance['title'] ) : '';
        return $instance;
    }
}