<?php
/**
 * Plantilla para mostrar los comentarios (denuncias) y el formulario.
 * Versión final y refactorizada para el tema limpio.
 */

if ( post_password_required() ) {
    return;
}
?>

<div id="comments" class="comments-area">

    <?php if ( have_comments() ) : ?>
        <h2 class="comments-title">
            <?php
            $comments_number = get_comments_number();
            printf(
                esc_html( _nx(
                    '%1$s denuncia para %2$s',
                    '%1$s denuncias para %2$s',
                    $comments_number,
                    'comments title',
                    'tema-denuncias-limpio'
                ) ),
                number_format_i18n( $comments_number ),
                '<strong>' . get_the_title() . '</strong>'
            );
            ?>
        </h2>

        <ol class="comment-list">
            <?php
            // WordPress usará automáticamente nuestro callback personalizado 'mi_tema_limpio_comment_callback'
            // que está definido en inc/comment-functions.php (si lo hemos migrado).
            // Si no, usará un formato estándar pero funcional.
            wp_list_comments( array(
                'style'       => 'ol',
                'short_ping'  => true,
                'avatar_size' => 0, // No mostramos avatares
                'callback'    => 'mi_tema_limpio_comment_template' // Especificamos nuestro callback
            ) );
            ?>
        </ol>

        <?php the_comments_navigation(); ?>

    <?php endif; // Fin de have_comments(). ?>

    <?php
    // Si los comentarios están cerrados y hay comentarios, muestra un mensaje.
    if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) :
    ?>
        <p class="no-comments"><?php esc_html_e( 'Las denuncias para este número están cerradas.', 'tema-denuncias-limpio' ); ?></p>
    <?php endif; ?>

	
	<?php if ( get_post_type() === 'numero_telefonico' ) : ?>
	
	
    <?php
    // --- INICIO: Bloque de texto de invitación a comentar ---
    if ( comments_open() ) :
        $numero_telefono = get_the_title();
    ?>
    <section class="comment-invitation">
        <h2 class="comment-invitation-title">
            <?php 
                echo esc_html( sprintf(
                    __( '¿Te ha llamado el %s?', 'tema-denuncias-limpio' ),
                    $numero_telefono
                ) );
            ?>
        </h2>
        <p>
            <?php 
                echo wp_kses_post( sprintf(
                    __( '¿Cómo ha sido tu experiencia con el número de teléfono %s? Al compartir esta información <strong>estarás ayudando a otros usuarios</strong> a saber quién les llama y si deben contestar o no. Con este simple gesto ayudarás a muchas personas a <strong>evitar posibles estafas telefónicas</strong>.', 'tema-denuncias-limpio' ),
                    '<strong>' . $numero_telefono . '</strong>'
                ) );
            ?>
        </p>
    </section>
	<?php endif; ?>
	
	
    <?php endif;
    // --- FIN: Bloque de texto de invitación a comentar ---
    
	
	
    // Mostramos el formulario de comentarios.
    // Usará automáticamente los campos personalizados definidos en inc/comment-functions.php
    comment_form(array(
        'title_reply'         => esc_html__('Denunciar este teléfono', 'tema-denuncias-limpio'),
        'title_reply_to'      => esc_html__('Responder a %s', 'tema-denuncias-limpio'),
        'comment_notes_after' => '',
        'class_form'          => 'comment-form form_content',
        'submit_button'       => '<button name="%1$s" type="submit" id="%2$s" class="%3$s">%4$s</button>',
        'submit_field'        => '<p class="form-submit">%1$s %2$s</p>',
    ));
    ?>

</div>
