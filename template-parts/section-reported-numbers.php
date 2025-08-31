<?php
$top_spam_query = new WP_Query( array(
    'post_type'      => 'numero_telefonico',
    'posts_per_page' => 5,
    'orderby'        => 'comment_count',
    'order'          => 'DESC',
) );

$recent_comments = get_comments(array('number' => 20, 'status' => 'approve', 'post_type' => 'numero_telefonico'));
$recent_posts_ids = array();
if($recent_comments){
    foreach($recent_comments as $comment){
        if( count($recent_posts_ids) < 5 && !in_array($comment->comment_post_ID, $recent_posts_ids) ){
            $recent_posts_ids[] = $comment->comment_post_ID;
        }
    }
}

$recent_query = new WP_Query(array(
    'post_type'      => 'numero_telefonico',
    'post__in'       => $recent_posts_ids,
    'orderby'        => 'post__in',
    'posts_per_page' => 5,
));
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
                <h3 class="reported-column-title"><?php esc_html_e( 'Top Spam', 'tema-denuncias-limpio' ); ?></h3>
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