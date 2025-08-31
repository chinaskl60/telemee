<?php
/**
 * Plantilla para mostrar un solo "Número Telefónico" en el tema limpio.
 * VERSIÓN FINAL - Muestra el tipo (Móvil/Fijo) y la compañía desde la taxonomía guardada.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header(); ?>



<div id="primary" class="content-area">
    <main id="main" class="site-main">
        <?php while ( have_posts() ) : the_post(); ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class('numero-telefonico-single-article'); ?>>
                <div class="inside-article">

                    <header class="entry-header entry-header-custom">
                        <h1 class="entry-title entry-title-custom">
                            <?php echo sprintf(
                                esc_html__( '¿Quién me llama del %s?', 'tema-denuncias-limpio' ),
                                '<strong>' . get_the_title() . '</strong>'
                            ); ?>
                        </h1>
                    </header>

                    <?php // --- Caja de Alerta de Denuncias ---
                    $numero_denuncias = get_comments_number();
                    if ( $numero_denuncias > 0 ) {
                        echo '<div class="number-alert-box alert-danger">';
                        echo '<span class="alert-icon">⚠️</span>';
                        echo '<span>' . sprintf( esc_html__('Cuidado, este número tiene %d denuncias. Descubre quién te llama antes de contestar.', 'tema-denuncias-limpio'), $numero_denuncias ) . '</span>';
                        echo '</div>';
                    } else {
                        echo '<div class="number-alert-box alert-info">';
                        echo '<span class="alert-icon">ℹ️</span>';
                        echo '<span>' . esc_html__('Este número aún no tiene denuncias. ¡Sé el primero en compartir tu experiencia!', 'tema-denuncias-limpio') . '</span>';
                        echo '</div>';
                    }
                    ?>

                    <div class="number-meta-row">
                        <div class="reputation-badge-wrapper">
                            <?php 
                            $score_data = mi_tema_limpio_get_numero_score_data(); 
                            ?>
                            <div class="number-reputation-badge <?php echo esc_attr( $score_data['class'] ); ?>">
                                <?php echo esc_html( $score_data['icon'] ); ?>
                            </div>
                        </div>

                        <div class="number-meta-tags-wrapper">
                            <?php 
                            // --- CÓDIGO CORREGIDO PARA HACER COMPAÑÍA Y TIPO DE TELÉFONO CLICABLES ---
                            $companias = get_the_terms( get_the_ID(), 'compania' );
                            if ( $companias && ! is_wp_error( $companias ) ) {
                                $compania = array_shift( $companias );
                                $link_compania = get_term_link( $compania, 'compania' );
                                if ( ! is_wp_error( $link_compania ) ) {
                                    echo '<a href="' . esc_url( $link_compania ) . '" class="number-meta-badge company-badge">' . esc_html( strtoupper($compania->name) ) . '</a>';
                                }
                            }

                            $tipos = get_the_terms( get_the_ID(), 'tipo' );
                            if ( $tipos && ! is_wp_error( $tipos ) ) {
                                $tipo = array_shift( $tipos );
                                $link_tipo = get_term_link( $tipo, 'tipo' );
                                if ( ! is_wp_error( $link_tipo ) ) {
                                    echo '<a href="' . esc_url( $link_tipo ) . '" class="number-meta-badge type-badge">' . esc_html( 'TELÉFONO ' . strtoupper($tipo->name) ) . '</a>';
                                }
                            }
                            ?>
                        </div>
                    </div>

                    <section class="number-stats-grid">
                        <div class="stat-card">
                            <label><?php esc_html_e( 'BÚSQUEDAS', 'tema-denuncias-limpio' ); ?></label>
                           
<div class="result"><?php mi_tema_limpio_update_and_get_view_count( get_the_ID() ); ?></div>							
							
                        </div>
                        <div class="stat-card">
                            <label><?php esc_html_e( 'ÚLTIMA BÚSQUEDA', 'tema-denuncias-limpio' ); ?></label>
                            <div class="result">
                                <?php echo sprintf( esc_html__( 'hace %s', 'tema-denuncias-limpio' ), human_time_diff( get_the_modified_time('U'), current_time('timestamp') ) ); ?>
                            </div>
                        </div>
                        <div class="stat-card">
                            <label><?php esc_html_e( 'DENUNCIAS', 'tema-denuncias-limpio' ); ?></label>
                            <div class="result"><a href="#comments"><?php echo esc_html( $numero_denuncias ); ?></a></div>
                        </div>
                    </section>
					
					
					
					
					<div class="data_location">
    <img src="<?php echo get_stylesheet_directory_uri() . '/images/flag-es.png'; ?>" width="20" height="15" alt="es" />
    <span>
  
		
		<?php
// Obtener los términos de la taxonomía 'provincia' del post actual
$provincias = get_the_terms( get_the_ID(), 'provincia' );
$provincia_output = '';

if ( $provincias && ! is_wp_error( $provincias ) ) {
    $provincia_term = array_shift( $provincias );
    $provincia_output = esc_html($provincia_term->name);
}

// Obtener los términos de la taxonomía 'prefijo'
$prefijos = get_the_terms( get_the_ID(), 'prefijo' );
$prefijo_output = '';
if ( $prefijos && ! is_wp_error( $prefijos ) ) {
    $prefijo_term = array_shift( $prefijos );
    $link_prefijo = get_term_link( $prefijo_term, 'prefijo' );
    if ( ! is_wp_error( $link_prefijo ) ) {
        $prefijo_output = '<a href="' . esc_url( $link_prefijo ) . '">' . sprintf(esc_html__('Prefijo %s', 'tema-denuncias-limpio'), esc_html($prefijo_term->name)) . '</a>';
    }
}

// Mostrar los resultados en el formato solicitado
if ( $provincia_output ) echo '<span>' . $provincia_output . '</span>';
if ( $provincia_output && $prefijo_output ) echo ' - ';
if ( $prefijo_output ) echo '<span>' . $prefijo_output . '</span>';
if ( empty($provincia_output) && empty($prefijo_output) ) echo esc_html__('Ubicación no especificada', 'tema-denuncias-limpio');
?>
		
		
    </span>
</div>
					
					
					

					
					
					
					
					
                    <?php mi_tema_limpio_show_most_used_words( get_the_ID() ); ?>

                    <div class="add_comment">
                        <a href="#respond" class="denunciar-este-numero-btn-listaspam">
                            <img width="20" height="20" src="<?php echo get_stylesheet_directory_uri(); ?>/images/warning-icon-white.svg" alt="warning">
                            <?php esc_html_e('Denunciar este teléfono', 'tema-denuncias-limpio'); ?>
                        </a>
                    </div>

                    <div class="auto-content-box">
						
						
<h2 class="auto-content-title">
    <?php
    // Obtenemos el título (el número) de la publicación actual.
    $numero_telefono = get_the_title();

    // Mostramos el texto base y luego el número de forma segura.
    echo esc_html('Denuncia las llamadas indeseadas del número: ') . esc_html($numero_telefono);
    ?>
</h2>
						
						
                        
                        <div class="auto-content-text">
                            <?php the_content(); ?>
                        </div>
                    </div>
                </div>
            </article>
            <?php
            comments_template();
            mi_tema_limpio_related_numbers_section();
            ?>
        <?php endwhile; // Fin del bucle de WordPress. ?>
    </main>
</div>
<?php
get_sidebar();
get_footer();
?>