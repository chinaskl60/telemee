<?php
/**
 * Plantilla de archivo universal para todas las taxonomías.
 *
 * @package Tema Denuncias Limpio
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

get_header(); ?>

<div id="primary" class="content-area">
    <main id="main" class="site-main">

        <?php
        $term = get_queried_object();
        $term_name = $term->name;
        ?>

        <div class="inside-article">
            <header class="page-header taxonomy-header">
                
                <h1 class="page-title">
                    <?php
                    if ( is_tax('provincia') ) {
                        printf( esc_html__('Teléfonos de Spam Reportados en %s', 'tema-denuncias-limpio'), esc_html($term_name) );
                    } elseif ( is_tax('compania') ) {
                        printf( esc_html__('Denuncias y Teléfonos de la Compañía %s', 'tema-denuncias-limpio'), esc_html($term_name) );
                    } elseif ( is_tax('prefijo') ) {
                        printf( esc_html__('Información del Prefijo Telefónico %s', 'tema-denuncias-limpio'), esc_html($term_name) );
                    } elseif ( is_tax('tipo_denuncia') ) {
                        printf( esc_html__('Números Denunciados por %s', 'tema-denuncias-limpio'), esc_html($term_name) );
                    } elseif ( is_tax('tipos') ) {
                        printf( esc_html__('Reportes sobre Llamadas de Tipo %s', 'tema-denuncias-limpio'), esc_html($term_name) );
                    } else {
                        // Título por defecto para cualquier otra taxonomía futura
                        printf( esc_html__('Información sobre %s', 'tema-denuncias-limpio'), esc_html($term_name) );
                    }
                    ?>
                </h1>
                
                <div class="taxonomy-description">
                    <?php
                    $term_description = term_description();
                    if ( ! empty($term_description) ) {
                        echo wp_kses_post($term_description);
                    } else {
                        printf( '<p>' . esc_html__('Aquí encontrarás toda la información, actividad spam y denuncias de usuarios relacionadas con %s.', 'tema-denuncias-limpio') . '</p>', esc_html($term_name) );
                    }
                    ?>
                </div>
            </header>

            <section class="spam-stats-box">
                <h2><?php printf( esc_html__('Actividad spam detectada en %s', 'tema-denuncias-limpio'), esc_html($term_name) ); ?></h2>
                <?php
                global $wpdb;
                $total_denuncias_termino = $wpdb->get_var( $wpdb->prepare(
                    "SELECT SUM(p.comment_count) FROM {$wpdb->posts} p INNER JOIN {$wpdb->term_relationships} tr ON (p.ID = tr.object_id) WHERE tr.term_taxonomy_id = %d AND p.post_type = 'numero_telefonico' AND p.post_status = 'publish'",
                    $term->term_taxonomy_id
                ) );
                ?>
                <div class="stats-item">
                    <span class="stats-label"><?php esc_html_e('Número total de denuncias registradas:', 'tema-denuncias-limpio'); ?></span>
                    <span class="stats-value"><?php echo esc_html( number_format_i18n( $total_denuncias_termino ? $total_denuncias_termino : 0 ) ); ?></span>
                </div>
            </section>
            
            <?php if ( have_posts() ) : ?>
                <section class="post-list-section">
                    <h2><?php printf( esc_html__('Últimos números denunciados relacionados con %s', 'tema-denuncias-limpio'), esc_html($term_name) ); ?></h2>
                    <div class="post-grid">
                        <?php while ( have_posts() ) : the_post(); ?>
                            <article id="post-<?php the_ID(); ?>" <?php post_class('post-card'); ?>>
                                <div class="post-card-left">
                                    <a class="post-card-title" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                    <div class="post-card-meta">
                                        <?php
                                        $comments_count = get_comments_number();
                                        printf(
                                            esc_html( _n( '%s denuncia', '%s denuncias', $comments_count, 'tema-denuncias-limpio' ) ),
                                            esc_html( number_format_i18n( $comments_count ) )
                                        );
                                        ?>
                                    </div>
                                </div>
                                <div class="post-card-right">
                                    <a href="<?php the_permalink(); ?>#respond" class="button denunciar-btn"><?php esc_html_e('Denunciar', 'tema-denuncias-limpio'); ?></a>
                                </div>
                            </article>
                        <?php endwhile; ?>
                    </div>
                    <?php
                    the_posts_navigation( array(
                        'prev_text' => __( '&larr; Página Anterior', 'tema-denuncias-limpio' ),
                        'next_text' => __( 'Página Siguiente &rarr;', 'tema-denuncias-limpio' ),
                    ) );
                    ?>
                </section>
            <?php else : ?>
                <section class="no-results not-found">
                    <div class="page-content">
                        <p><?php printf( esc_html__( 'Actualmente no hay números denunciados para %s.', 'tema-denuncias-limpio' ), esc_html($term_name) ); ?></p>
                    </div>
                </section>
            <?php endif; ?>

            <div class="intro-content-seo" style="padding: 20px;">
                <h2><?php printf( esc_html__('Información Relevante sobre %s', 'tema-denuncias-limpio'), esc_html($term_name) ); ?></h2>
                <?php
                if ( is_tax('provincia') ) {
                    printf( '<p>' . esc_html__('En la provincia de %s, la colaboración ciudadana es clave para combatir el spam telefónico. Esta sección recopila todas las denuncias y experiencias de los residentes locales, creando un mapa de la actividad de telemarketing no deseado en %s. Comparte tu reporte y contribuye a un entorno más seguro.', 'tema-denuncias-limpio') . '</p>', esc_html($term_name), esc_html($term_name) );
                } elseif ( is_tax('compania') ) {
                    printf( '<p>' . esc_html__('Analizamos el comportamiento de la compañía %s basándonos en miles de reportes de usuarios. Conoce sus métodos de contacto más comunes, los números que utiliza con más frecuencia y la valoración general de la comunidad sobre sus prácticas comerciales antes de interactuar con ellos.', 'tema-denuncias-limpio') . '</p>', esc_html($term_name) );
                } elseif ( is_tax('prefijo') ) {
                    printf( '<p>' . esc_html__('El prefijo telefónico %s identifica una zona geográfica o un tipo de servicio específico en España. Conocer el origen de las llamadas asociadas a este prefijo es el primer paso para determinar su legitimidad. Aquí analizamos los patrones de denuncias y la actividad reportada por la comunidad para ayudarte a decidir si contestar o bloquear.', 'tema-denuncias-limpio') . '</p>', esc_html($term_name) );
                } elseif ( is_tax('tipo_denuncia') ) {
                    printf( '<p>' . esc_html__("Las llamadas fraudulentas de tipo '%s' tienen características específicas que es importante aprender a reconocer. En esta sección, desglosamos cómo operan, qué buscan y cuáles son los números más utilizados para este tipo de estafa. La información es tu mejor defensa.", 'tema-denuncias-limpio') . '</p>', esc_html($term_name) );
                } elseif ( is_tax('tipos') ) {
                    printf( '<p>' . esc_html__("Las llamadas de tipo '%s' (comercial, encuesta, automática, etc.) pueden ser legítimas o una molestia. Aquí te ayudamos a diferenciar. Revisa qué números están realizando este tipo de llamadas y qué opinan otros usuarios para gestionar mejor las comunicaciones que recibes.", 'tema-denuncias-limpio') . '</p>', esc_html($term_name) );
                }
                ?>
            </div>

        </div></main></div><?php
get_sidebar();
get_footer();