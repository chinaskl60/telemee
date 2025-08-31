<?php
/**
 * Funciones de ayuda para las plantillas del tema - VERSIÓN FINAL UNIFICADA Y ACTUALIZADA
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

/**
 * Muestra la sección del hero usando el hook 'generate_after_header'.
 * Esto la coloca visualmente unida a la cabecera.
 */
add_action( 'generate_after_header', 'mi_tema_limpio_display_hero_after_header' );
function mi_tema_limpio_display_hero_after_header() {
    // Solo mostramos esta sección en la página de inicio.
    if ( is_front_page() || is_home() ) {
        mi_tema_limpio_front_page_hero_section();
    }
}


// ===============================================================
// FUNCIONES PARA LA PÁGINA DE NÚMERO INDIVIDUAL
// ===============================================================

/**
 * Muestra el contador de visitas y lo incrementa.
 */
function mi_tema_limpio_update_and_get_view_count( $post_id ) {
    if ( ! function_exists('get_field') || ! function_exists('update_field') ) {
        echo '0';
        return;
    }
    $count_key = 'contador_visitas';
    $count = (int) get_field( $count_key, $post_id );
    $count++;
    update_field( $count_key, $count, $post_id );
    echo esc_html( number_format_i18n( $count ) );
}


/**
 * Corrige palabras mal escritas importantes usando la distancia de Levenshtein.
 *
 * @param string $palabra_a_corregir La palabra del comentario a revisar.
 * @param array  $palabras_clave_correctas Un array de palabras clave correctas.
 * @param int    $umbral_distancia El umbral máximo de distancia para considerar una corrección.
 * @return string La palabra corregida o la original si no se encuentra una coincidencia cercana.
 */
function corregir_con_levenshtein( $palabra_a_corregir, $palabras_clave_correctas, $umbral_distancia = 2 ) {
    $min_distancia = -1;
    $palabra_corregida = $palabra_a_corregir;

    foreach ( $palabras_clave_correctas as $palabra_correcta ) {
        $distancia = levenshtein( $palabra_a_corregir, $palabra_correcta );

        if ( $distancia == 0 ) {
            return $palabra_correcta;
        }

        if ( $distancia <= $umbral_distancia && ($min_distancia == -1 || $distancia < $min_distancia) ) {
            $min_distancia = $distancia;
            $palabra_corregida = $palabra_correcta;
        }
    }

    return $palabra_corregida;
}

/**
 * Muestra las palabras más usadas en las denuncias, combinando palabras clave y otras palabras.
 *
 * @param int $post_id El ID de la publicación.
 */
function mi_tema_limpio_show_most_used_words( $post_id ) {
    $comments = get_comments( array(
        'post_id' => $post_id,
        'status'  => 'approve',
    ) );

    if ( empty( $comments ) ) {
        return;
    }

    // LISTA DE PALABRAS COMUNES A IGNORAR (REFORZADA).
    $stop_words = array(
        'a', 'al', 'algo', 'alguno', 'algunos', 'alguna', 'algunas', 'ante', 'antes', 'apenas', 'aquel', 'aquella',
        'aquello', 'aquellas', 'aquellos', 'aqui', 'aqui', 'aún', 'aunque', 'bajo', 'bastante', 'bien', 'cabe',
        'cada', 'casi', 'cierto', 'cierta', 'ciertos', 'ciertas', 'como', 'con', 'conmigo', 'conozco', 'consigo',
        'contigo', 'contra', 'cual', 'cuales', 'cualquier', 'cuando', 'cuanto', 'cuanta', 'cuantos', 'cuantas', 'de',
        'debe', 'deber', 'del', 'demás', 'demasiado', 'dentro', 'desde', 'donde', 'dos', 'durante', 'e', 'el', 'ella',
        'ello', 'ellos', 'ellas', 'en', 'encima', 'entonces', 'entre', 'es', 'esa', 'esas', 'ese', 'esos', 'esta',
        'estas', 'este', 'estos', 'estaba', 'estábamos', 'estaban', 'estoy', 'está', 'están', 'estábamos', 'etc',
        'excepto', 'fin', 'fue', 'fueron', 'ha', 'habia', 'habra', 'hace', 'hacen', 'hacer', 'haciendo', 'hacia',
        'hago', 'han', 'has', 'hasta', 'hay', 'he', 'hecho', 'hemos', 'hola', 'hoy', 'hubo', 'la', 'las', 'le',
        'les', 'lo', 'los', 'mañana', 'mas', 'más', 'me', 'media', 'mediante', 'mí', 'mía', 'mías', 'mío', 'míos',
        'mi', 'mis', 'mismo', 'mucho', 'muchos', 'muy', 'nada', 'ni', 'ningún', 'ninguna', 'ninguno', 'no', 'nos',
        'nuestra', 'nuestras', 'nuestro', 'nuestros', 'nunca', 'o', 'para', 'parece', 'pero', 'poco', 'por', 'porque',
        'posible', 'proximo', 'proxima', 'proximos', 'proximas', 'puede', 'pueden', 'puedo', 'puesto', 'que', 'quien',
        'quienes', 'quién', 'quiénes', 'quizá', 'quizás', 'salvo', 'se', 'según', 'ser', 'si', 'siempre', 'siendo',
        'sin', 'sino', 'so', 'sobre', 'solo', 'solos', 'solamente', 'son', 'soy', 'tal', 'tampoco', 'tan', 'tanto',
        'tanta', 'tantos', 'tantas', 'te', 'tenemos', 'tener', 'tengo', 'ti', 'tiene', 'tienen', 'todo', 'toda',
        'todos', 'todas', 'tras', 'tu', 'tus', 'tú', 'un', 'una', 'unos', 'unas', 'uno', 'verdad', 'varios',
        'varias', 'via', 'vuestra', 'vuestro', 'y', 'ya', 'yo', 'cómo', 'cuándo', 'dónde', 'llamando', 'llamada',
        'llamadas', 'llaman', 'llama', 'numero', 'número', 'teléfono', 'este', 'dicen', 'suelen', 'suele',
        'solicitan', 'saben', 'sabe', 'alguien', 'poder', 'decir', 'hacer', 'saber', 'parecer', 'siempre', 'nunca',
        'través', 'traves','trav','atención','atenci'
    );
    
    // Tu lista de palabras clave correctas para el algoritmo de Levenshtein.
    $palabras_clave_correctas = array(
        'spam', 'estafa', 'fraude', 'amenaza', 'acoso', 'extorsión', 'secuestro', 'cobranza', 'publicidad', 'silencio',
        'agresivo', 'ofensivo', 'amenazante', 'molesto', 'insistente', 'persistente', 'sospechoso', 'desconocido',
        'número', 'teléfono', 'llamada', 'llamadas', 'mensaje', 'whatsapp', 'sms', 'correo', 'electrónico',
        'banco', 'financiera', 'tarjeta', 'crédito', 'débito', 'préstamo', 'hipoteca', 'seguro', 'deudas', 'deuda',
        'compañía', 'empresa', 'operadora', 'gobierno', 'hacienda', 'institución', 'agente', 'representante',
        'premio', 'sorteo', 'lotería', 'regalo', 'ganador', 'promoción', 'oferta', 'descuento', 'paquete',
        'datos', 'personales', 'información', 'clave', 'seguridad', 'contraseña', 'verificación', 'confirmación',
        'pago', 'pagos', 'depósito', 'transferencia', 'factura', 'facturación', 'recibo', 'cuenta', 'saldo',
        'encuesta', 'sondeo', 'marketing', 'comercial', 'telemarketing', 'publicitario', 'ventas', 'compra', 'servicio',
        'descolgar', 'colgar', 'ignorar', 'bloquear', 'reportar', 'denunciar', 'denuncia', 'reclamar', 'reclamación',
        'lunes', 'martes', 'miércoles', 'jueves', 'viernes', 'sábado', 'domingo', 'mañana', 'tarde', 'noche',
        'madrugada', 'horario', 'horarios', 'recurrente', 'repetitivo', 'automático', 'grabación', 'máquina',
        'robo', 'identidad', 'suplantación', 'engaño', 'chantaje', 'chantajista', 'extorsionador', 'estafador',
        'negocio', 'inversión', 'oportunidad', 'criptomoneda', 'bitcoin', 'acciones', 'mercado', 'divisas',
        'extranjero', 'internacional', 'local', 'fijo', 'móvil', 'celular', 'concurso', 'falsedad', 'falso',
        'amenazar', 'amenazado', 'chantajear', 'hostigar', 'acosar', 'acosado', 'cobrar', 'cobrado', 'estafar',
        'phishing', 'smishing', 'vishing', 'malware', 'virus', 'troyano', 'hackear', 'hacker',
        'legal', 'abogado', 'judicial', 'policía', 'autoridad', 'denunciado', 'víctima', 'querella', 'investigación',
        'domicilio', 'dirección', 'residencia', 'casa', 'oficina', 'trabajo', 'familia', 'pariente', 'amigo',
        'tarjeta', 'de', 'crédito', 'bancaria', 'cuenta', 'corriente', 'ahorro', 'tarjetahabiente',
        'llamando', 'llamado', 'llamados', 'llaman', 'llama', 'llame', 'decir', 'dice', 'dicen',
        'solicitan', 'saben', 'sabe', 'alguien', 'quien', 'quienes', 'quién', 'quiénes',
        'razón', 'causa', 'motivo', 'propósito', 'mensaje', 'voz', 'contestador', 'grabadora'
    );

    $palabras_clave_contadas = array();
    $otras_palabras_contadas = array();
    $tipo_denuncia_contada = array();
    $umbral_distancia = 2;

    // Para una búsqueda más rápida, convertimos el array de stop words a un array asociativo.
    $stop_words_map = array_flip($stop_words);

    foreach ( $comments as $comment ) {
        $comment_words = str_word_count( strtolower( $comment->comment_content ), 1 );

        foreach ($comment_words as $word) {
            // Lógica de filtrado con la nueva regla para "sms".
            if ( ( strlen( $word ) <= 3 && $word !== 'sms' ) || isset( $stop_words_map[$word] ) ) {
                continue;
            }
            $word_corregida = corregir_con_levenshtein( $word, $palabras_clave_correctas, $umbral_distancia );

            if ( in_array( $word_corregida, $palabras_clave_correctas ) ) {
                $palabras_clave_contadas[ $word_corregida ] = ( $palabras_clave_contadas[ $word_corregida ] ?? 0 ) + 1;
            } else {
                $otras_palabras_contadas[ $word ] = ( $otras_palabras_contadas[ $word ] ?? 0 ) + 1;
            }
        }
        $tipo_denuncia_slug = get_comment_meta( $comment->comment_ID, 'tipo_denuncia_slug', true );
        if ( $tipo_denuncia_slug ) {
            $term = get_term_by('slug', $tipo_denuncia_slug, 'tipo_denuncia');
            if ( $term && !is_wp_error($term) ) {
                $term_name = $term->name;
                $tipo_denuncia_contada[$term_name] = ( $tipo_denuncia_contada[$term_name] ?? 0 ) + 1;
            }
        }
    }

    // 1. Obtener la palabra de la etiqueta de denuncia más frecuente.
    arsort( $tipo_denuncia_contada );
    $top_denuncia_tag = array_slice( $tipo_denuncia_contada, 0, 1 );

    // 2. Obtener las 7 palabras clave más frecuentes.
    arsort( $palabras_clave_contadas );
    $top_palabras_clave = array_slice( $palabras_clave_contadas, 0, 7 );

    // 3. Obtener las 2 "otras palabras" más frecuentes.
    arsort( $otras_palabras_contadas );
    $top_otras_palabras = array_slice( $otras_palabras_contadas, 0, 2 );

    // 4. Construir la lista final de forma explícita para garantizar la fórmula 1+7+2.
    $final_word_counts = array();
    foreach($top_denuncia_tag as $word => $count) { $final_word_counts[$word] = $count; }
    foreach($top_palabras_clave as $word => $count) { $final_word_counts[$word] = $count; }
    foreach($top_otras_palabras as $word => $count) { $final_word_counts[$word] = $count; }

    // 5. Ordenamos el resultado final por conteo.
    arsort( $final_word_counts );
    $top_words = $final_word_counts;

    if ( ! empty( $top_words ) ) {
        ?>
        <div class="words-and-classifications-box">
            <h4><?php esc_html_e('Las palabras más utilizadas por nuestros usuarios sobre este teléfono son:', 'tema-denuncias-limpio'); ?></h4>
            <div class="words-list">
                <?php foreach ( $top_words as $word => $count ) : ?>
                    <?php
                    $term = get_term_by('name', $word, 'tipo_denuncia');
                    if ($term && !is_wp_error($term)) : ?>
                        <a href="<?php echo esc_url( get_term_link($term) ); ?>" class="word-tag is-clickable">
                            <?php echo esc_html($word); ?> <span class="count"><?php echo esc_html($count); ?></span>
                        </a>
                    <?php else: ?>
                        <span class="word-tag">
                            <?php echo esc_html($word); ?> <span class="count"><?php echo esc_html($count); ?></span>
                        </span>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
        <?php
    }
}


/**
 * Muestra la insignia de la operadora del número.
 * Lee de la taxonomía 'compania' a través del campo ACF de la taxonomía 'prefijo'.
 */
function mi_tema_limpio_get_operadora_badge() {
    $prefijos = get_the_terms( get_the_ID(), 'prefijo' );

    if ( $prefijos && ! is_wp_error( $prefijos ) ) {
        $prefijo_term = array_shift( $prefijos );
        $term_id = $prefijo_term->term_id;

        if ( function_exists('get_field') ) {
            $compania_term = get_field('compania_asociada', 'prefijo_' . $term_id);

            if ( $compania_term && ! is_wp_error( $compania_term ) ) {
                $compania_nombre = esc_html( strtoupper($compania_term->name) );
                return '<span class="number-meta-badge company-badge">' . $compania_nombre . '</span>';
            }
        }
    }
    return '';
}

/**
 * Muestra la sección de números relacionados.
 */
function mi_tema_limpio_related_numbers_section() {
    $current_post_id = get_the_ID();
    $current_post_title = get_the_title();

    // Obtenemos los términos de la provincia y el prefijo del post actual.
    $provincias = get_the_terms( $current_post_id, 'provincia' );
    $prefijos = get_the_terms( $current_post_id, 'prefijo' );
    
    $related_numbers_args = array(
        'post_type'      => 'numero_telefonico',
        'posts_per_page' => 6,
        'post__not_in'   => array( $current_post_id ),
        'orderby'        => 'rand',
        'tax_query'      => array(
            'relation' => 'OR',
        ),
    );

    // Si tiene prefijo o provincia, lo usamos para la búsqueda.
    if ( $provincias || $prefijos ) {
        if ( $provincias ) {
            $related_numbers_args['tax_query'][] = array(
                'taxonomy' => 'provincia',
                'field'    => 'term_id',
                'terms'    => array_column( $provincias, 'term_id' ),
            );
        }
        if ( $prefijos ) {
            $related_numbers_args['tax_query'][] = array(
                'taxonomy' => 'prefijo',
                'field'    => 'term_id',
                'terms'    => array_column( $prefijos, 'term_id' ),
            );
        }
    } else {
        // Si no tiene términos, buscamos otros números aleatorios
        unset($related_numbers_args['tax_query']);
    }

    $related_query = new WP_Query( $related_numbers_args );

    if ( $related_query->have_posts() ) {
        ?>
        <div class="related-numbers-section">
            <div class="container grid-container">
                <h2 class="related-numbers-title"><?php esc_html_e('Otros números de teléfono peligrosos detectados en', 'tema-denuncias-limpio'); ?> <?php echo esc_html( $provincias ? $provincias[0]->name : 'España' ); ?></h2>
                <div class="related-numbers-grid">
                    <?php while ( $related_query->have_posts() ) : $related_query->the_post(); ?>
                        <a href="<?php the_permalink(); ?>" class="related-number-item">
                            <?php the_title(); ?>
                        </a>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>
        <?php
        wp_reset_postdata();
    }
}

/**
 * Muestra los widgets de la barra lateral.
 */
function mi_tema_limpio_sidebar_widgets() {
    if ( is_active_sidebar( 'sidebar-1' ) ) {
        dynamic_sidebar( 'sidebar-1' );
    }
}

// ===============================================================
// FUNCIONES PARA LA PORTADA (FRONT-PAGE.PHP)
// ===============================================================

/**
 * Renderiza todas las secciones de la página de inicio en orden.
 */
function mi_tema_limpio_render_homepage_sections() {
    mi_tema_limpio_front_page_intro_text();
    mi_tema_limpio_front_page_latest_news();
    mi_tema_limpio_front_page_reported_numbers();
    mi_tema_limpio_front_page_featured_areacodes();
    mi_tema_limpio_front_page_last_searches();
}


/**
 * Muestra la sección del hero con el buscador y el logo, con el nuevo estilo.
 */


function mi_tema_limpio_front_page_hero_section() {
    ?>
    <section class="home-hero-custom-style">
        <div class="container grid-container hero-container">
            
            <h1 class="hero-main-title"><?php esc_html_e( '¿Quién Me Ha Llamado?', 'tema-denuncias-limpio' ); ?></h1>
            
            <div class="search-form-hero-custom">
                <form role="search" method="get" id="searchform_telefonico_frontal" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
                    <label>
                        <span class="screen-reader-text"><?php echo esc_html_x( 'Buscar:', 'label', 'tema-denuncias-limpio' ); ?></span>
                        <input type="search" id="Telefono" class="search-field-hero-custom" name="telefono_search" placeholder="<?php echo esc_attr_e( 'Buscar teléfono...', 'placeholder', 'tema-denuncias-limpio' ); ?>" required />
                    </label>
                    <button type="submit" class="search-submit-hero-custom">
                        <span class="screen-reader-text"><?php echo esc_html_x( 'Buscar', 'submit button', 'tema-denuncias-limpio' ); ?></span>
                        <i class="dashicons dashicons-search"></i>
                    </button>
                </form>
            </div>
            <p class="hero-small-text">Escribe solo los números sin espacios</p>
        </div>
    </section>
    <?php
}






/**
 * Muestra la sección de texto introductorio.
 */
function mi_tema_limpio_front_page_intro_text() {
    $titulo = get_theme_mod( 'home_texto_titulo_setting', __( get_bloginfo('name') . ' Identifica una Llamada', 'tema-denuncias-limpio' ) );
    
    // Contenido por defecto modificado para cumplir con la lógica solicitada
    $contenido_default = '<p><strong>' . __( 'Bienvenidos', 'tema-denuncias-limpio' ) . '</strong> a la mayor comunidad de España para combatir el <b>spam telefónico</b>. Si alguna vez te has preguntado <b>quién me llama</b> desde un número desconocido o estás harto de las insistentes <b>llamadas comerciales</b>, has llegado al lugar correcto. </br> </br>Nuestra plataforma, <strong>' . get_bloginfo('name') . '</strong>, te permite consultar al instante miles de <b>números de teléfono spam</b> reportados por otros usuarios como tú. Averigua en segundos si esa llamada perdida era importante o simplemente un intento de <b>telemarketing agresivo</b> y ayuda a otros a evitar el fraude compartiendo tu propia experiencia de forma anónima.</br></br>

Aquí puedes <b>denunciar spam telefónico</b> y aprender a <b>bloquear llamadas</b> no deseadas de forma efectiva. Conocer tus derechos en materia de <b>protección de datos</b> es fundamental. Si el <b>acoso telefónico</b> persiste, recuerda que además de consultar nuestra comunidad, puedes inscribirte gratuitamente en la <b>Lista Robinson</b> o, en última instancia, presentar una reclamación formal ante la <b><a href="https://www.aepd.es/" rel="nofollow">Agencia Española de Protección de Datos</a> (AEPD)</b>, la máxima autoridad del gobierno que regula y sanciona estas prácticas en el país. ¡Únete a nosotros y recupera tu tranquilidad.</p>';
    
    $contenido = get_theme_mod( 'home_texto_contenido_setting', $contenido_default );

    echo '<section class="home-section home-intro-text">';
    echo '<div class="container grid-container">';
    echo '<h2 class="home-section-title">' . esc_html( $titulo ) . '</h2>';
    echo '<div class="home-section-content">' . wp_kses_post( $contenido ) . '</div>';
    echo '</div>';
    echo '</section>';
}

/**
 * Muestra la sección de últimas noticias.
 */
function mi_tema_limpio_front_page_latest_news() {
    $query_noticias = new WP_Query( array('post_type' => 'post', 'posts_per_page' => 3, 'ignore_sticky_posts' => 1) );

    if ( $query_noticias->have_posts() ) :
        echo '<section class="home-section home-latest-news">';
        echo '<div class="container grid-container">';
        echo '<h2 class="home-section-title">' . esc_html__( 'Últimas noticias', 'tema-denuncias-limpio' ) . '</h2>';
        echo '<div class="article-list">';
        while ( $query_noticias->have_posts() ) : $query_noticias->the_post();
            get_template_part('template-parts/content', 'news-card');
        endwhile;
        echo '</div>';
        echo '</div>';
        echo '</section>';
        wp_reset_postdata();
    endif;
}

/**
 * Muestra las secciones "Últimos números denunciados" y "Top Spam".
 */
function mi_tema_limpio_front_page_reported_numbers() {
    $top_spam_query = new WP_Query( array('post_type' => 'numero_telefonico', 'posts_per_page' => 5, 'orderby' => 'comment_count', 'order' => 'DESC') );
    $recent_comments = get_comments(array('number' => 20, 'status' => 'approve', 'post_type' => 'numero_telefonico'));
    $recent_posts_ids = array();
    if($recent_comments){
        foreach($recent_comments as $comment){
            if( count($recent_posts_ids) < 5 && !in_array($comment->comment_post_ID, $recent_posts_ids) ){
                $recent_posts_ids[] = $comment->comment_post_ID;
            }
        }
    }
    $recent_query = new WP_Query(array('post_type' => 'numero_telefonico', 'post__in' => $recent_posts_ids, 'orderby' => 'post__in', 'posts_per_page' => 5));
    ?>
    <section class="home-section home-reported-numbers">
        <div class="container grid-container">
            <div class="reported-columns">
                <div class="reported-column">
                    <h3 class="reported-column-title"><?php esc_html_e( 'Últimos números denunciados', 'tema-denuncias-limpio' ); ?></h3>
                    <div class="number-card-list">
                        <?php if ( $recent_query->have_posts() ) : while ( $recent_query->have_posts() ) : $recent_query->the_post(); ?>
                            <?php get_template_part('template-parts/content', 'number-card'); ?>
                        <?php endwhile; wp_reset_postdata(); else: ?>
                            <p><?php esc_html_e( 'No hay números denunciados recientemente.', 'tema-denuncias-limpio' ); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="reported-column">
                    <h3 class="reported-column-title"><?php esc_html_e( 'Top Spam', 'tema-denuncias-limpio' ) ; ?></h3>
                    <div class="number-card-list">
                        <?php if ( $top_spam_query->have_posts() ) : while ( $top_spam_query->have_posts() ) : $top_spam_query->the_post(); ?>
                            <?php get_template_part('template-parts/content', 'number-card'); ?>
                        <?php endwhile; wp_reset_postdata(); else: ?>
                            <p><?php esc_html_e( 'No hay suficientes datos para el top spam.', 'tema-denuncias-limpio' ); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php
}


/**
 * Muestra la sección de términos destacados con el nuevo diseño de lista.
 */
function mi_tema_limpio_front_page_featured_areacodes() {
    
    $taxonomies_to_query = array('prefijo', 'provincia', 'compania', 'tipo_denuncia');
    $all_terms = array();
    $limit_per_taxonomy = 5;

    foreach ($taxonomies_to_query as $taxonomy) {
        $terms = get_terms(array(
            'taxonomy'   => $taxonomy,
            'orderby'    => 'count',
            'order'      => 'DESC',
            'number'     => $limit_per_taxonomy,
            'hide_empty' => true,
        ));
        if (!is_wp_error($terms) && !empty($terms)) {
            $all_terms = array_merge($all_terms, $terms);
        }
    }

    if (empty($all_terms)) {
        return;
    }

    usort($all_terms, function($a, $b) {
        return $b->count <=> $a->count;
    });

    $display_limit = 7; // Mostramos 7 para que se parezca más a la imagen. ¡Puedes cambiarlo!
    $featured_terms = array_slice($all_terms, 0, $display_limit);

    echo '<section class="home-section home-featured-terms-list">'; // Nueva clase para la sección
    echo '<div class="container grid-container">';
    echo '<h2 class="home-section-title">' . esc_html__( 'Prefijos y zonas con mayor actividad spam', 'tema-denuncias-limpio' ) . '</h2>';
    echo '<div class="featured-terms-grid">'; // Nueva rejilla
    
    foreach ($featured_terms as $term) {
        $badge_text = $term->name; // Por defecto, la insignia es el nombre del término.
        $main_text = '';

        // Lógica para definir el texto principal
        if ($term->taxonomy === 'prefijo') {
            $main_text = get_field('provincia_asociada', $term);
            if(empty($main_text)) { $main_text = 'Móvil Genérico'; }
        } elseif ($term->taxonomy === 'provincia') {
            $badge_text = get_field('prefijo_principal_provincia', $term); // Asumimos que tienes un campo para el prefijo de la provincia
            $main_text = $term->name;
            if(empty($badge_text)) { $badge_text = 'i'; } // insignia de información si no hay prefijo
        } elseif ($term->taxonomy === 'compania') {
            $main_text = $term->name;
            $badge_text = 'i';
        } else {
            $main_text = $term->name;
            $badge_text = '!';
        }

        echo '<a href="' . esc_url(get_term_link($term)) . '" class="featured-term-item">';
        echo '<span class="term-prefix-badge">' . esc_html($badge_text) . '</span>';
        echo '<span class="term-name">' . esc_html($main_text) . '</span>';
        echo '</a>';
    }

    echo '</div>';
    echo '</div>';
    echo '</section>';
}


/**
 * Muestra la sección de últimas búsquedas.
 */
function mi_tema_limpio_front_page_last_searches() {
    $query_ultimas_busquedas = new WP_Query( array('post_type' => 'numero_telefonico', 'posts_per_page' => 12, 'orderby' => 'modified', 'order' => 'DESC') );
    if ( $query_ultimas_busquedas->have_posts() ) :
        echo '<section class="home-section home-last-searches">';
        echo '<div class="container grid-container">';
        echo '<h2 class="home-section-title">' . esc_html__( 'Últimas búsquedas de números de teléfono', 'tema-denuncias-limpio' ) . '</h2>';
        echo '<div class="last-searches-grid">';
        while ( $query_ultimas_busquedas->have_posts() ) : $query_ultimas_busquedas->the_post();
            echo '<a href="' . esc_url( get_permalink() ) . '" class="last-search-item">' . esc_html( get_the_title() ) . '</a>';
        endwhile;
        echo '</div>';
        echo '</div>';
        echo '</section>';
        wp_reset_postdata();
    endif;
}

/**
 * OBTIENE LOS DATOS DE VALORACIÓN (VOTOS).
 * Debes adaptar esta función a tu sistema de votos.
 *
 * @return array Un array con la clase CSS y el icono para la valoración.
 */
function mi_tema_limpio_get_numero_score_data() {
    // --- LÓGICA DE EJEMPLO ---
    // REEMPLAZA ESTO con tu propia función para obtener los votos.
    // Por ejemplo: $votos_positivos = get_post_meta( get_the_ID(), 'votos_positivos', true );
    //           $votos_negativos = get_post_meta( get_the_ID(), 'votos_negativos', true );
    //           $total_votos = $votos_positivos + $votos_negativos;
    
    $total_votos = 45; // <-- ¡VALOR DE EJEMPLO! CÁMBIALO POR TU LÓGICA REAL.

    $score_data = [
        'class' => 'score-green',
        'icon'  => '🛡️', // Icono por defecto (escudo verde)
    ];

    if ( $total_votos >= 100 ) {
        $score_data['class'] = 'score-red'; // Peligro
    } elseif ( $total_votos >= 40 ) {
        $score_data['class'] = 'score-orange'; // Advertencia alta
    } elseif ( $total_votos >= 20 ) {
        $score_data['class'] = 'score-yellow'; // Advertencia media
    }

    return $score_data;
}


