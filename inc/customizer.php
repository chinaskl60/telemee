<?php
/**
 * Añade opciones de personalización al Personalizador de Temas de WordPress.
 *
 * @package GeneratePress Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Salir si se accede directamente.
}

/**
 * Registra las opciones del Personalizador.
 *
 * @param WP_Customize_Manager $wp_customize Objeto del Personalizador de WordPress.
 */
function mi_tema_customize_register( $wp_customize ) {

    // 1. Sección de Colores
    $wp_customize->add_section( 'mi_tema_colors_section', array(
        'title'    => __( 'Colores del Tema', 'tema-denuncias-limpio' ),
        'priority' => 30,
    ) );

    // 2. Setting para el Color Primario
    $wp_customize->add_setting( 'mi_tema_color_primario', array(
        'default'           => '#027BFF',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'refresh',
    ) );

    // 3. Control para el Color Primario
    $wp_customize->add_control(
        new WP_Customize_Color_Control(
            $wp_customize,
            'mi_tema_color_primario_control',
            array(
                'label'    => __( 'Color Primario', 'tema-denuncias-limpio' ),
                'description' => __( 'Afecta a enlaces, botones y otros elementos principales.', 'tema-denuncias-limpio' ),
                'section'  => 'mi_tema_colors_section',
                'settings' => 'mi_tema_color_primario',
            )
        )
    );

}
add_action( 'customize_register', 'mi_tema_customize_register' );

/**
 * Genera el CSS para las opciones del personalizador y lo inyecta en la cabecera.
 */
function mi_tema_customizer_css() {
	$color_primario = get_theme_mod( 'mi_tema_color_primario', '#027BFF' );

	// No es necesario imprimir si el color es el de por defecto.
	if ( $color_primario === '#027BFF' ) {
		return;
	}

	?>
	<style type="text/css" id="mi-tema-customizer-css">
		:root {
			--color-primario: <?php echo esc_attr( $color_primario ); ?>;
		}
	</style>
	<?php
}
add_action( 'wp_head', 'mi_tema_customizer_css' );
