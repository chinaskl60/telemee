<article class="news-card">
    <?php if ( has_post_thumbnail() ) : ?>
        <div class="news-card-image">
            <a href="<?php echo esc_url( get_permalink() ); ?>"><?php the_post_thumbnail( 'medium' ); ?></a>
        </div>
    <?php endif; ?>
    <div class="news-card-content">
        <h3 class="news-card-title"><a href="<?php echo esc_url( get_permalink() ); ?>"><?php the_title(); ?></a></h3>
        <div class="news-card-excerpt"><?php the_excerpt(); ?></div>
    </div>
</article>