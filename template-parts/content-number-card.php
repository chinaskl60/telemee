<?php
$post_id = get_the_ID();
$latest_comment_array = get_comments(array('number' => 1, 'post_id' => $post_id, 'status' => 'approve'));
$latest_comment = $latest_comment_array ? $latest_comment_array[0] : null;

// Obtenemos la fecha del último comentario
$latest_comment_time = '';
if ($latest_comment) {
    $comment_timestamp = strtotime($latest_comment->comment_date_gmt);
    $latest_comment_time = sprintf(
        /* translators: %s: Human-readable time difference. */
        __('hace %s', 'tema-denuncias-limpio'),
        human_time_diff($comment_timestamp, current_time('timestamp', 1))
    );
}

// Obtenemos el tipo de denuncia (suponiendo que es el contenido del comentario)
$latest_comment_content = $latest_comment ? wp_trim_words($latest_comment->comment_content, 10, '...') : __('Sin comentarios recientes.', 'tema-denuncias-limpio');
$tipo_denuncia = $latest_comment ? wp_trim_words($latest_comment->comment_content, 2, '') : 'Sin especificar'; // Tomamos las primeras dos palabras para el tipo

// Obtenemos el tipo de número
$post_title = get_the_title();
$first_digit = substr($post_title, 0, 1);
$second_digit = substr($post_title, 1, 1);
$number_type = 'LÍNEA FIJA O MÓVIL';
if (preg_match('/^[67]\d{8}$/', $post_title) || preg_match('/^[67]\d{9}$/', $post_title)) {
    $number_type = 'TELÉFONO MÓVIL';
} else if (preg_match('/^[89]\d{8}$/', $post_title) || preg_match('/^[89]\d{9}$/', $post_title)) {
    $number_type = 'TELÉFONO FIJO';
}

// Obtenemos la ubicación
$provincias = get_the_terms($post_id, 'provincia');
$provincia_nombre = ($provincias && !is_wp_error($provincias)) ? $provincias[0]->name : 'Ubicación desconocida';

?>
<article class="number-card-custom-style">
    <a href="<?php the_permalink(); ?>" class="number-card-link-custom">
        <div class="card-header-info">
            <?php if ($latest_comment_time): ?>
                <span class="card-time-report"><?php echo esc_html( $latest_comment_time ); ?></span>
            <?php endif; ?>
            <span class="card-number-type"><?php echo esc_html( $number_type ); ?></span>
        </div>
        
        <h4 class="card-number-title"><?php the_title(); ?></h4>
        
        <p class="card-comment-excerpt"><?php echo esc_html( $latest_comment_content ); ?></p>
        
        <div class="card-footer-info">
            <?php if (get_comments_number() > 0): ?>
                <div class="card-denounce-info">
                    <span class="denounce-count"><?php echo esc_html( get_comments_number() ); ?> denuncias</span>
                </div>
            <?php endif; ?>
            <span class="card-location"><?php echo esc_html( $provincia_nombre ); ?></span>
        </div>
        
    </a>
</article>