<?php
/**
 * Plantilla para la Página Principal (Front Page).
 * Versión final y modular.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

get_header(); ?>

<meta name="theme-color" content="#027BFF">


<div id="primary" class="content-area">
	<main id="main" class="site-main">

		<?php
        /**
         * Esta única función, que vive en inc/template-functions.php,
         * se encarga de "dibujar" todas las secciones de la portada en orden.
         * Esto mantiene nuestra plantilla principal limpia y fácil de leer.
         */
		if ( function_exists( 'mi_tema_limpio_render_homepage_sections' ) ) {
			mi_tema_limpio_render_homepage_sections();
		} else {
            // Mensaje de respaldo por si la función no se encuentra.
            echo '<div class="container grid-container" style="padding: 40px 10px;">';
            echo '<p>Error: No se ha podido cargar el contenido de la portada. La función <strong>mi_tema_limpio_render_homepage_sections</strong> no está disponible.</p>';
            echo '</div>';
        }
		?>
			
	</main>
</div>

<?php
get_footer();
?>
