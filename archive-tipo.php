<?php
/**
 * Plantilla para la taxonomía 'Tipo'.
 * Muestra los posts (números de teléfono) asociados a un tipo de teléfono (móvil/fijo).
 * Reutiliza el estilo de las páginas de denuncia.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header(); ?>

<div id="primary" class="content-area">
    <main id="main" class="site-main">
        <header class="page-header">
            <?php the_archive_title('<h1 class="page-title">', '</h1>'); ?>
            <div class="archive-description">
                <?php the_archive_description(); ?>
            </div>
        </header>

        <?php if (have_posts()) : ?>
            <div class="listado-numeros">
                <?php while (have_posts()) : the_post();
                    // Utiliza el mismo template part para las tarjetas de números
                    get_template_part('template-parts/content', 'number-card');
                endwhile; ?>
            </div>
        <?php else : ?>
            <p><?php esc_html_e('No hay números de teléfono denunciados para este tipo.', 'tema-denuncias-limpio'); ?></p>
        <?php endif; ?>
        
        <?php the_posts_navigation(); ?>
        
    </main>
</div>

<?php get_sidebar(); ?>
<?php get_footer(); ?>