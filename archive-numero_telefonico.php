<?php
/**
 * Plantilla para el archivo principal del CPT "Número Telefónico".
 * Muestra una lista paginada de todos los números.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

get_header(); ?>

<div id="primary" class="content-area">
    <main id="main" class="site-main">

        <div class="inside-article">
            <?php if ( have_posts() ) : ?>
                <header class="page-header taxonomy-header">
                    <h1 class="page-title">
                        <?php post_type_archive_title(); ?>
                    </h1>
                    <div class="taxonomy-description">
                        <p><?php esc_html_e( 'Explora la lista completa de números de teléfono denunciados por la comunidad. Usa el buscador para encontrar un número específico.', 'tema-denuncias-limpio' ); ?></p>
                    </div>
                </header>

                <section class="post-list-section">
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
                        // Paginación de la lista
                        the_posts_navigation(array(
                            'prev_text' => __( '&larr; Anteriores', 'tema-denuncias-limpio' ),
                            'next_text' => __( 'Siguientes &rarr;', 'tema-denuncias-limpio' ),
                        )); 
                    ?>
                </section>
            <?php else : ?>
                <section class="no-results not-found">
                     <header class="page-header">
                        <h1 class="page-title"><?php esc_html_e( 'Aún no hay números', 'tema-denuncias-limpio' ); ?></h1>
                    </header>
                    <div class="page-content">
                        <p><?php esc_html_e( 'Parece que todavía no se ha denunciado ningún número. ¡Sé el primero en hacerlo usando el buscador!', 'tema-denuncias-limpio' ); ?></p>
                    </div>
                </section>
            <?php endif; ?>
        </div></main>
</div>

<?php
get_sidebar();
get_footer();