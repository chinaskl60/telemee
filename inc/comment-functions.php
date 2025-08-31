<?php
/**
 * Funciones para personalizar los comentarios (denuncias).
 * Versión final corregida y optimizada.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

/**
 * Agrega los campos personalizados al formulario de comentarios.
 */
add_filter( 'comment_form_fields', 'mi_tema_limpio_custom_fields_form' );
function mi_tema_limpio_custom_fields_form( $fields ) {
    if ( ! is_singular( 'numero_telefonico' ) ) {
        return $fields;
    }

    $commenter = wp_get_current_commenter();

    // Campos personalizados
    $custom_fields = array(
        'author' => '<p class="comment-form-author">' .
            '<label for="author">' . __( 'Tu nombre o Nickname', 'tema-denuncias-limpio' ) . '</label> ' .
            '<input id="author" name="author" type="text" value="' . esc_attr( $commenter['comment_author'] ) . '" size="30" placeholder="' . esc_attr__( 'Tu nombre (opcional)', 'tema-denuncias-limpio' ) . '" /></p>',

        'quien_era' => '<p class="comment-form-quien-era">' .
            '<label for="quien_era">' . __( '¿Quién era?', 'tema-denuncias-limpio' ) . '</label>' .
            '<input id="quien_era" name="quien_era" type="text" placeholder="' . esc_attr__( 'Ej: Banco, compañía de seguros...', 'tema-denuncias-limpio' ) . '" /></p>',

        'tipo_denuncia' => '<p class="comment-form-tipo-denuncia">' .
            '<label for="tipo_denuncia">' . __( 'Tipo de denuncia', 'tema-denuncias-limpio' ) . '</label>' .
            wp_dropdown_categories(
                array(
                    'taxonomy'         => 'tipo_denuncia',
                    'name'             => 'tipo_denuncia',
                    'id'               => 'tipo_denuncia',
                    'show_option_none' => __( '(Sin especificar)', 'tema-denuncias-limpio' ),
                    'hide_empty'       => 0,
                    'echo'             => 0,
                    'value_field'      => 'slug',
                )
            ) . '</p>',
    );

    // Reordenamos y eliminamos los campos por defecto para que queden solo los que queremos
    $comment_field = $fields['comment'];
    unset( $fields['comment'], $fields['author'], $fields['email'], $fields['url'], $fields['cookies'] );

    // Combinamos los campos personalizados y el de comentario
    $fields = $custom_fields + $fields;
    $fields['comment'] = $comment_field;
    
    return $fields;
}

/**
 * Guarda los metadatos de los campos personalizados del comentario.
 */
add_action( 'comment_post', 'mi_tema_limpio_save_comment_meta_data' );
function mi_tema_limpio_save_comment_meta_data( $comment_id ) {
    if ( ! isset( $_POST['comment_post_ID'] ) ) {
        return;
    }
    
    $post_id = intval( $_POST['comment_post_ID'] );
    $post = get_post( $post_id );
    
    // Verificamos si es un post de 'numero_telefonico'
    if ( $post && $post->post_type === 'numero_telefonico' ) {
    
        // --- Lógica para guardar 'quien_era' ---
        if ( isset( $_POST['quien_era'] ) ) {
            $quien_era = sanitize_text_field( $_POST['quien_era'] );
            add_comment_meta( $comment_id, 'quien_era', $quien_era, true );
        }

        // --- Lógica para guardar 'tipo_denuncia' y asignar taxonomía ---
        if ( isset( $_POST['tipo_denuncia'] ) && ! empty( $_POST['tipo_denuncia'] ) && $_POST['tipo_denuncia'] != '-1' ) {
            $tipo_denuncia_slug = sanitize_text_field( $_POST['tipo_denuncia'] );
            
            // Guardamos el metadato en el comentario
            add_comment_meta( $comment_id, 'tipo_denuncia_slug', $tipo_denuncia_slug, true );
            
            // Buscamos el término
            $term = get_term_by( 'slug', $tipo_denuncia_slug, 'tipo_denuncia' );
            if ( $term && ! is_wp_error( $term ) ) {
                // Asignamos la taxonomía al post de forma inmediata
                wp_set_post_terms( $post_id, array( $term->term_id ), 'tipo_denuncia', true );
            }
        }
    }
}



/**
 * Establece la plantilla para los comentarios.
 */
add_filter( 'wp_list_comments_args', 'mi_tema_limpio_comments_list_template' );
function mi_tema_limpio_comments_list_template( $args ) {
    $args['callback'] = 'mi_tema_limpio_comment_template';
    return $args;
}

/**
 * Callback para la plantilla de comentarios.
 * NOTA: La lógica de los botones de voto se ha simplificado para evitar errores de sintaxis.
 */


function mi_tema_limpio_comment_template( $comment, $args, $depth ) {
    $GLOBALS['comment'] = $comment;
    ?>
    <li <?php comment_class('denuncia-card'); ?> id="li-comment-<?php comment_ID(); ?>">
        <article id="comment-<?php comment_ID(); ?>" class="comment-body">
            
            <div class="comment-content">
                <?php
                // Primero, mostramos los metadatos personalizados si existen.
                $quien_era = get_comment_meta( get_comment_ID(), 'quien_era', true );
                // El slug se guarda en el meta del comentario, pero para mostrarlo, buscamos el nombre del término.
                $tipo_denuncia_slug = get_comment_meta( get_comment_ID(), 'tipo_denuncia_slug', true );
                $tipo_denuncia_nombre = '';
                if ( ! empty( $tipo_denuncia_slug ) ) {
                    $term = get_term_by( 'slug', $tipo_denuncia_slug, 'tipo_denuncia' );
                    if ( $term && ! is_wp_error( $term ) ) {
                        $tipo_denuncia_nombre = $term->name;
                    }
                }

                if ( ! empty( $quien_era ) || ! empty( $tipo_denuncia_nombre ) ) :
                ?>
                <div class="comment-meta-fields">
                    <?php if ( ! empty( $quien_era ) ) : ?>
                        <div class="comment-meta-field meta-quien-era"><span class="comment-label"><?php esc_html_e( 'Reportado como:', 'tema-denuncias-limpio' ); ?></span> <span class="comment-value"><?php echo esc_html( $quien_era ); ?></span></div>
                    <?php endif; ?>

                    <?php if ( ! empty( $tipo_denuncia_nombre ) ) : ?>
                        <div class="comment-meta-field meta-tipo-denuncia"><span class="comment-label"><?php esc_html_e( 'Tipo de denuncia:', 'tema-denuncias-limpio' ); ?></span> <span class="comment-value"><?php echo esc_html( $tipo_denuncia_nombre ); ?></span></div>
                    <?php endif; ?>
                </div>
                <?php
                endif;

                // Luego, mostramos el texto principal del comentario.
                comment_text();
                ?>
            </div>

            <footer class="comment-meta">
                <div class="comment-author-and-voting">
                    <div class="comment-metadata">
                        <span class="comment-time">
                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/clock-icon.svg" class="clock-icon" alt="" width="14" height="14" />
                        </span>
                        <span class="comment-author-time">
                            <?php
                            $author = get_comment_author();
                            if ( empty($author) ) {
                                $author = esc_html__('Anónimo', 'tema-denuncias-limpio');
                            }
                            printf(
                                esc_html__( 'Por %1$s - %2$s', 'tema-denuncias-limpio' ),
                                '<b class="fn">' . esc_html( $author ) . '</b>',
                                sprintf( esc_html__( 'hace %s', 'tema-denuncias-limpio' ), human_time_diff( strtotime($comment->comment_date), current_time( 'timestamp' ) ) )
                            );
                            ?>
                        </span>
                    </div>

                    <?php
                    $votes_meta = get_comment_meta( $comment->comment_ID, 'gp_denuncias_votes', true );
                    $votes_up = isset($votes_meta['up']) ? $votes_meta['up'] : 0;
                    $votes_down = isset($votes_meta['down']) ? $votes_meta['down'] : 0;
                    $nonce = wp_create_nonce( 'gp_denuncias_comment_vote_nonce' );
                    ?>
                    <div class="comment-voting">
                        <span class="vote-count-up"><?php echo esc_html( $votes_up ); ?></span>
                        <button class="vote-button vote-up" data-comment-id="<?php echo esc_attr( $comment->comment_ID ); ?>" data-vote-type="up" data-nonce="<?php echo esc_attr( $nonce ); ?>">👍</button>
                        
                        <span class="vote-count-down"><?php echo esc_html( $votes_down ); ?></span>
                        <button class="vote-button vote-down" data-comment-id="<?php echo esc_attr( $comment->comment_ID ); ?>" data-vote-type="down" data-nonce="<?php echo esc_attr( $nonce ); ?>">👎</button>
                    </div>
                </div>
            </footer>
        </article>
    <?php
}







/**
 * Elimina el campo de consentimiento de cookies del formulario de comentarios.
 */
add_filter( 'comment_form_default_fields', 'mi_tema_limpio_unset_comment_cookies_consent' );
function mi_tema_limpio_unset_comment_cookies_consent( $fields ) {
    if ( isset( $fields['cookies'] ) ) {
        unset( $fields['cookies'] );
    }
    return $fields;
}

/**
 * Procesa un voto a un comentario a través de AJAX.
 * Se activará para usuarios logueados y no logueados.
 */
add_action( 'wp_ajax_gp_denuncias_process_vote', 'gp_denuncias_process_vote_callback' );
add_action( 'wp_ajax_nopriv_gp_denuncias_process_vote', 'gp_denuncias_process_vote_callback' );



function gp_denuncias_process_vote_callback() {
    if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'gp_denuncias_comment_vote_nonce' ) ) {
        wp_send_json_error( array( 'message' => 'Nonce de seguridad inválido.' ) );
        wp_die();
    }

    $comment_id = intval( $_POST['comment_id'] );
    $vote_type = sanitize_text_field( $_POST['vote_type'] );

    if ( ! in_array( $vote_type, array( 'up', 'down' ) ) ) {
        wp_send_json_error( array( 'message' => 'Tipo de voto inválido.' ) );
        wp_die();
    }

    $votes = get_comment_meta( $comment_id, 'gp_denuncias_votes', true );
    if ( empty( $votes ) || ! is_array( $votes ) ) {
        $votes = array( 'up' => 0, 'down' => 0 );
    }

    $votes[$vote_type]++;
    update_comment_meta( $comment_id, 'gp_denuncias_votes', $votes );

    $comment = get_comment( $comment_id );
    $post_id = $comment->comment_post_ID;

    $all_comments = get_comments( array(
        'post_id' => $post_id,
        'status'  => 'approve'
    ));

    $total_votos_up = 0;
    $total_votos_down = 0;

    foreach( $all_comments as $c ) {
        $comment_votes = get_comment_meta( $c->comment_ID, 'gp_denuncias_votes', true );
        if( is_array($comment_votes) ) {
            $total_votos_up += $comment_votes['up'];
            $total_votos_down += $comment_votes['down'];
        }
    }
    
    $total_votos_general = $total_votos_up + $total_votos_down;
    $puntuacion_calculada = ( $total_votos_general > 0 ) ? ( ($total_votos_up - $total_votos_down) / $total_votos_general ) * 100 : 0;

    update_field( 'gp_denuncias_review_count', $total_votos_general, $post_id );
    update_field( 'gp_denuncias_rating_value', $puntuacion_calculada, $post_id );
	
	
// AÑADE ESTA LÍNEA AQUÍ para purgar el caché de la página
do_action( 'litespeed_purge_post', $post_id );


	
	

    wp_send_json_success( array( 
        'new_count' => $votes[$vote_type],
        'total_votos' => $total_votos_general,
        'puntuacion_calculada' => $puntuacion_calculada,
    ) );
}