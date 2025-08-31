<?php
/**
 * Funciones para el tema hijo Limpio - VERSIÓN FINAL Y COMPLETA
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Salir si se accede directamente.
}

/**
 * Carga todos los archivos de funciones modulares del tema desde la carpeta /inc.
 */
$archivos_inc = array(
    '/inc/post-types.php',      // Define los Tipos de Post y Taxonomías.
    '/inc/helpers.php',         // Contiene la lógica principal de creación de números.
    '/inc/comment-functions.php', // Personaliza el formulario y la lista de comentarios.
    '/inc/template-functions.php', // Contiene las funciones de ayuda para las plantillas.
    '/inc/enqueue.php',         // Carga los scripts y estilos.
    '/inc/widgets.php',         // Registra los widgets personalizados.
    '/inc/customizer.php',      // Añade opciones al Personalizador de Temas.
);

foreach ( $archivos_inc as $archivo ) {
    if ( file_exists( get_stylesheet_directory() . $archivo ) ) {
        require_once get_stylesheet_directory() . $archivo;
    }
}

/**
 * Registra y procesa el shortcode del buscador en el Hero.
 * Muestra el formulario y los resultados en la misma página.
 */
add_shortcode( 'buscador_hero', 'mi_buscador_del_hero' );

function mi_buscador_del_hero() {
    ob_start();

    // El diccionario de prefijos completo y definitivo
    $diccionario_prefijos = [
        '91' => ['tipo'=>'Fijo', 'provincia'=>'Madrid', 'compania'=>null], '81' => ['tipo'=>'Fijo', 'provincia'=>'Madrid', 'compania'=>null],
        '93' => ['tipo'=>'Fijo', 'provincia'=>'Barcelona', 'compania'=>null], '83' => ['tipo'=>'Fijo', 'provincia'=>'Barcelona', 'compania'=>null],
        '96' => ['tipo'=>'Fijo', 'provincia'=>'Valencia', 'compania'=>null], '86' => ['tipo'=>'Fijo', 'provincia'=>'Valencia', 'compania'=>null],
        '954' => ['tipo'=>'Fijo', 'provincia'=>'Sevilla', 'compania'=>null], '955' => ['tipo'=>'Fijo', 'provincia'=>'Sevilla', 'compania'=>null], '854' => ['tipo'=>'Fijo', 'provincia'=>'Sevilla', 'compania'=>null],
        '976' => ['tipo'=>'Fijo', 'provincia'=>'Zaragoza', 'compania'=>null], '876' => ['tipo'=>'Fijo', 'provincia'=>'Zaragoza', 'compania'=>null],
        '95' => ['tipo'=>'Fijo', 'provincia'=>'Málaga', 'compania'=>null], '85' => ['tipo'=>'Fijo', 'provincia'=>'Málaga', 'compania'=>null],
        '968' => ['tipo'=>'Fijo', 'provincia'=>'Murcia', 'compania'=>null], '868' => ['tipo'=>'Fijo', 'provincia'=>'Murcia', 'compania'=>null],
        '928' => ['tipo'=>'Fijo', 'provincia'=>'Las Palmas', 'compania'=>null], '828' => ['tipo'=>'Fijo', 'provincia'=>'Las Palmas', 'compania'=>null],
        '971' => ['tipo'=>'Fijo', 'provincia'=>'Baleares', 'compania'=>null], '871' => ['tipo'=>'Fijo', 'provincia'=>'Baleares', 'compania'=>null],
        '94' => ['tipo'=>'Fijo', 'provincia'=>'Bizkaia', 'compania'=>null], '846' => ['tipo'=>'Fijo', 'provincia'=>'Bizkaia', 'compania'=>null],
        '965' => ['tipo'=>'Fijo', 'provincia'=>'Alicante', 'compania'=>null], '966' => ['tipo'=>'Fijo', 'provincia'=>'Alicante', 'compania'=>null], '865' => ['tipo'=>'Fijo', 'provincia'=>'Alicante', 'compania'=>null],
        '981' => ['tipo'=>'Fijo', 'provincia'=>'A Coruña', 'compania'=>null], '881' => ['tipo'=>'Fijo', 'provincia'=>'A Coruña', 'compania'=>null],
        '945' => ['tipo'=>'Fijo', 'provincia'=>'Álava', 'compania'=>null], '845' => ['tipo'=>'Fijo', 'provincia'=>'Álava', 'compania'=>null],
        '967' => ['tipo'=>'Fijo', 'provincia'=>'Albacete', 'compania'=>null], '867' => ['tipo'=>'Fijo', 'provincia'=>'Albacete', 'compania'=>null],
        '950' => ['tipo'=>'Fijo', 'provincia'=>'Almería', 'compania'=>null], '850' => ['tipo'=>'Fijo', 'provincia'=>'Almería', 'compania'=>null],
        '98' => ['tipo'=>'Fijo', 'provincia'=>'Asturias', 'compania'=>null], '984' => ['tipo'=>'Fijo', 'provincia'=>'Asturias', 'compania'=>null], '985' => ['tipo'=>'Fijo', 'provincia'=>'Asturias', 'compania'=>null], '884' => ['tipo'=>'Fijo', 'provincia'=>'Asturias', 'compania'=>null],
        '920' => ['tipo'=>'Fijo', 'provincia'=>'Ávila', 'compania'=>null], '820' => ['tipo'=>'Fijo', 'provincia'=>'Ávila', 'compania'=>null],
        '924' => ['tipo'=>'Fijo', 'provincia'=>'Badajoz', 'compania'=>null], '824' => ['tipo'=>'Fijo', 'provincia'=>'Badajoz', 'compania'=>null],
        '947' => ['tipo'=>'Fijo', 'provincia'=>'Burgos', 'compania'=>null], '847' => ['tipo'=>'Fijo', 'provincia'=>'Burgos', 'compania'=>null],
        '927' => ['tipo'=>'Fijo', 'provincia'=>'Cáceres', 'compania'=>null], '827' => ['tipo'=>'Fijo', 'provincia'=>'Cáceres', 'compania'=>null],
        '956' => ['tipo'=>'Fijo', 'provincia'=>'Cádiz', 'compania'=>null], '856' => ['tipo'=>'Fijo', 'provincia'=>'Cádiz', 'compania'=>null],
        '942' => ['tipo'=>'Fijo', 'provincia'=>'Cantabria', 'compania'=>null], '842' => ['tipo'=>'Fijo', 'provincia'=>'Cantabria', 'compania'=>null],
        '964' => ['tipo'=>'Fijo', 'provincia'=>'Castellón', 'compania'=>null], '864' => ['tipo'=>'Fijo', 'provincia'=>'Castellón', 'compania'=>null],
        '926' => ['tipo'=>'Fijo', 'provincia'=>'Ciudad Real', 'compania'=>null], '826' => ['tipo'=>'Fijo', 'provincia'=>'Ciudad Real', 'compania'=>null],
        '957' => ['tipo'=>'Fijo', 'provincia'=>'Córdoba', 'compania'=>null], '857' => ['tipo'=>'Fijo', 'provincia'=>'Córdoba', 'compania'=>null],
        '969' => ['tipo'=>'Fijo', 'provincia'=>'Cuenca', 'compania'=>null], '869' => ['tipo'=>'Fijo', 'provincia'=>'Cuenca', 'compania'=>null],
        '972' => ['tipo'=>'Fijo', 'provincia'=>'Girona', 'compania'=>null], '872' => ['tipo'=>'Fijo', 'provincia'=>'Girona', 'compania'=>null],
        '958' => ['tipo'=>'Fijo', 'provincia'=>'Granada', 'compania'=>null], '858' => ['tipo'=>'Fijo', 'provincia'=>'Granada', 'compania'=>null],
        '949' => ['tipo'=>'Fijo', 'provincia'=>'Guadalajara', 'compania'=>null], '849' => ['tipo'=>'Fijo', 'provincia'=>'Guadalajara', 'compania'=>null],
        '943' => ['tipo'=>'Fijo', 'provincia'=>'Gipuzkoa', 'compania'=>null], '843' => ['tipo'=>'Fijo', 'provincia'=>'Gipuzkoa', 'compania'=>null],
        '959' => ['tipo'=>'Fijo', 'provincia'=>'Huelva', 'compania'=>null], '859' => ['tipo'=>'Fijo', 'provincia'=>'Huelva', 'compania'=>null],
        '974' => ['tipo'=>'Fijo', 'provincia'=>'Huesca', 'compania'=>null], '874' => ['tipo'=>'Fijo', 'provincia'=>'Huesca', 'compania'=>null],
        '953' => ['tipo'=>'Fijo', 'provincia'=>'Jaén', 'compania'=>null], '853' => ['tipo'=>'Fijo', 'provincia'=>'Jaén', 'compania'=>null],
        '941' => ['tipo'=>'Fijo', 'provincia'=>'La Rioja', 'compania'=>null], '841' => ['tipo'=>'Fijo', 'provincia'=>'La Rioja', 'compania'=>null],
        '987' => ['tipo'=>'Fijo', 'provincia'=>'León', 'compania'=>null], '887' => ['tipo'=>'Fijo', 'provincia'=>'León', 'compania'=>null],
        '973' => ['tipo'=>'Fijo', 'provincia'=>'Lleida', 'compania'=>null], '873' => ['tipo'=>'Fijo', 'provincia'=>'Lleida', 'compania'=>null],
        '982' => ['tipo'=>'Fijo', 'provincia'=>'Lugo', 'compania'=>null], '882' => ['tipo'=>'Fijo', 'provincia'=>'Lugo', 'compania'=>null],
        '948' => ['tipo'=>'Fijo', 'provincia'=>'Navarra', 'compania'=>null], '848' => ['tipo'=>'Fijo', 'provincia'=>'Navarra', 'compania'=>null],
        '988' => ['tipo'=>'Fijo', 'provincia'=>'Ourense', 'compania'=>null], '888' => ['tipo'=>'Fijo', 'provincia'=>'Ourense', 'compania'=>null],
        '979' => ['tipo'=>'Fijo', 'provincia'=>'Palencia', 'compania'=>null], '879' => ['tipo'=>'Fijo', 'provincia'=>'Palencia', 'compania'=>null],
        '986' => ['tipo'=>'Fijo', 'provincia'=>'Pontevedra', 'compania'=>null], '886' => ['tipo'=>'Fijo', 'provincia'=>'Pontevedra', 'compania'=>null],
        '923' => ['tipo'=>'Fijo', 'provincia'=>'Salamanca', 'compania'=>null], '823' => ['tipo'=>'Fijo', 'provincia'=>'Salamanca', 'compania'=>null],
        '922' => ['tipo'=>'Fijo', 'provincia'=>'Santa Cruz de Tenerife', 'compania'=>null], '822' => ['tipo'=>'Fijo', 'provincia'=>'Santa Cruz de Tenerife', 'compania'=>null],
        '921' => ['tipo'=>'Fijo', 'provincia'=>'Segovia', 'compania'=>null], '821' => ['tipo'=>'Fijo', 'provincia'=>'Segovia', 'compania'=>null],
        '975' => ['tipo'=>'Fijo', 'provincia'=>'Soria', 'compania'=>null], '875' => ['tipo'=>'Fijo', 'provincia'=>'Soria', 'compania'=>null],
        '977' => ['tipo'=>'Fijo', 'provincia'=>'Tarragona', 'compania'=>null], '877' => ['tipo'=>'Fijo', 'provincia'=>'Tarragona', 'compania'=>null],
        '978' => ['tipo'=>'Fijo', 'provincia'=>'Teruel', 'compania'=>null], '878' => ['tipo'=>'Fijo', 'provincia'=>'Teruel', 'compania'=>null],
        '925' => ['tipo'=>'Fijo', 'provincia'=>'Toledo', 'compania'=>null], '825' => ['tipo'=>'Fijo', 'provincia'=>'Toledo', 'compania'=>null],
        '983' => ['tipo'=>'Fijo', 'provincia'=>'Valladolid', 'compania'=>null], '883' => ['tipo'=>'Fijo', 'provincia'=>'Valladolid', 'compania'=>null],
        '980' => ['tipo'=>'Fijo', 'provincia'=>'Zamora', 'compania'=>null], '880' => ['tipo'=>'Fijo', 'provincia'=>'Zamora', 'compania'=>null],
        '600' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Vodafone'], '601' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Vodafone'],
        '602' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Yoigo'], '603' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Yoigo'],
        '605' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Orange'], '606' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'],
        '607' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Vodafone'], '608' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'],
        '609' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'], '610' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'],
        '611' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Vodafone'], '612' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'],
        '613' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'], '615' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Orange'],
        '616' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'], '617' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Vodafone'],
        '618' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'], '619' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'],
        '620' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'], '621' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'],
        '622' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Yoigo'], '623' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'],
        '624' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'], '625' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Orange'],
        '626' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'], '627' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Vodafone'],
        '628' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'], '629' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'],
        '630' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'], '632' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Orange'],
        '633' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Yoigo'], '634' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Vodafone'],
        '635' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Orange'], '636' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'],
        '638' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'], '639' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'],
        '640' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Yoigo'], '641' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Orange'],
        '642' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Orange'], '643' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Orange'],
        '644' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Vodafone'], '645' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Orange'],
        '646' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'], '647' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Vodafone'],
        '648' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'], '649' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'],
        '650' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'], '651' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'],
        '652' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Orange'], '653' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Orange'],
        '654' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Orange'], '655' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Orange'],
        '656' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Orange'], '657' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Orange'],
        '658' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Orange'], '659' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'],
        '660' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'], '661' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Vodafone'],
        '662' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Vodafone'], '663' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Vodafone'],
        '664' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Vodafone'], '665' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Orange'],
        '666' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Vodafone'], '667' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Vodafone'],
        '668' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Orange'], '669' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'],
        '670' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Vodafone'], '671' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Vodafone'],
        '672' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Vodafone'], '673' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Orange'],
        '674' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Vodafone'], '675' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Orange'],
        '676' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Vodafone'], '677' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Vodafone'],
        '678' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Vodafone'], '679' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'],
        '680' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'], '681' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'],
        '682' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'], '683' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'],
        '684' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Orange'], '685' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Orange'],
        '686' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Vodafone'], '687' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Vodafone'],
        '688' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Orange'], '689' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'],
        '690' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'], '691' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'],
        '692' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'], '693' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Orange'],
        '694' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Vodafone'], '695' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Orange'],
        '696' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'], '697' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Vodafone'],
        '698' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Vodafone'], '699' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Movistar'],
        '711' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Vodafone'], '717' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Orange'],
        '722' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Yoigo'], '724' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Vodafone'],
        '727' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Orange'], '728' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Orange'],
        '733' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Vodafone'], '744' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Vodafone'],
        '747' => ['tipo'=>'Móvil', 'provincia'=>null, 'compania'=>'Orange'],
    ];

    $resultados_html = '';
    
    // Procesa el formulario solo si se ha enviado.
    if (isset($_POST['submit_busqueda_hero']) && !empty($_POST['numero_a_buscar'])) {
        $numero_usuario = sanitize_text_field($_POST['numero_a_buscar']);
        $numero_limpio = preg_replace('/[^0-9]/', '', $numero_usuario);
        $info_prefijo = null;

        if (strlen($numero_limpio) >= 9) {
            
            $prefijo_buscado = '';
            // Lógica para encontrar el prefijo más largo posible
            if (isset($diccionario_prefijos[substr($numero_limpio, 0, 3)])) {
                $prefijo_buscado = substr($numero_limpio, 0, 3);
            } elseif (isset($diccionario_prefijos[substr($numero_limpio, 0, 2)])) {
                $prefijo_buscado = substr($numero_limpio, 0, 2);
            }
            
            if ($prefijo_buscado) {
                $info_prefijo = $diccionario_prefijos[$prefijo_buscado];
            }

            $resultados_html .= '<h2>Resultados para: ' . esc_html($numero_usuario) . '</h2>';

            if ($info_prefijo) {
                $resultados_html .= '<div class="resultado-info">';
                if ($info_prefijo['tipo'] == 'Fijo') {
                    $resultados_html .= '<strong>Tipo:</strong> Número Fijo 📞<br>';
                    $resultados_html .= '<strong>Provincia:</strong> ' . esc_html($info_prefijo['provincia']);
                } elseif ($info_prefijo['tipo'] == 'Móvil') {
                    $resultados_html .= '<strong>Tipo:</strong> Número Móvil 📱<br>';
                    $resultados_html .= '<strong>Compañía de Origen:</strong> ' . esc_html($info_prefijo['compania']);
                }
                $resultados_html .= '</div>';
            } else {
                $resultados_html .= '<p>No se ha encontrado información para este prefijo.</p>';
            }
        } else {
            $resultados_html .= '<p>Por favor, introduce un número de teléfono válido.</p>';
        }
    }
    ?>

    <div class="mi-buscador-contenedor">
        <form action="" method="post">
            <input type="text" name="numero_a_buscar" placeholder="Introduce el número a consultar" size="30" value="<?php echo isset($_POST['numero_a_buscar']) ? esc_attr($_POST['numero_a_buscar']) : ''; ?>" required>
            <input type="submit" name="submit_busqueda_hero" value="Consultar Número">
        </form>
        <div class="mi-buscador-resultados">
            <?php echo $resultados_html; ?>
        </div>
    </div>

    <?php
    return ob_get_clean();
}

/**
 * Modifica la consulta de búsqueda principal de WordPress para incluir
 * nuestro tipo de contenido personalizado 'numero_telefonico'.
 */
function mi_tema_limpio_incluir_cpt_en_busqueda( $query ) {
    if ( ! is_admin() && $query->is_main_query() && $query->is_search() ) {
        $query->set( 'post_type', array( 'post', 'page', 'numero_telefonico' ) );
    }
}
add_action( 'pre_get_posts', 'mi_tema_limpio_incluir_cpt_en_busqueda' );

/**
 * Intercepta y procesa las búsquedas personalizadas de 'telefono_search'.
 */
function mi_tema_limpio_handle_custom_search_redirect() {
    if ( isset( $_GET['telefono_search'] ) && ! empty( $_GET['telefono_search'] ) ) {
        $numero_buscado = sanitize_text_field( $_GET['telefono_search'] );

        // Paso 1: Limpiamos el número de cualquier carácter no deseado.
        $numero_limpio = preg_replace('/[^0-9]/', '', $numero_buscado);
        
        // Paso 2: Eliminamos el prefijo '34' si existe.
        if (strpos($numero_limpio, '34') === 0) {
            $numero_limpio = substr($numero_limpio, 2);
        }

        // Paso 3: Validamos el número LIMPIO con la expresión regular.
        // Se aceptan números que empiezan con 6, 7, 8 o 9 y tienen 8 dígitos más.
        $es_numero_valido = preg_match('/^[6789]\d{8}$/', $numero_limpio);
        
        if ( $es_numero_valido ) {
            $url_destino = home_url( '/numero/' . $numero_limpio . '/' );
            wp_safe_redirect( $url_destino, 301 );
            exit();
        } else {
            // Manejamos números no válidos de forma más amigable
            $url_destino = add_query_arg( 'error', 'invalid_phone_number', home_url( '/' ) );
            wp_safe_redirect( $url_destino, 301 );
            exit();
        }
    }
}
add_action( 'template_redirect', 'mi_tema_limpio_handle_custom_search_redirect', 1 );


/**
 * Inyecta el CSS crítico del Hero para evitar el FOUC (chispazo).
 *
 * @hook wp_head
 */
function mi_tema_limpio_solucion_fouc_hero() {
    // Solo se ejecuta en la página de inicio para máxima eficiencia
    if ( is_front_page() || is_home() ) {
        $critical_css = '
            .home-hero-custom-style {
                background-color: #0d6efd;
                color: #fff;
                padding: 60px 0;
            }
            .home-hero-custom-style .hero-logo {
                margin-bottom: 30px;
                display: block;
            }
            .home-hero-custom-style .hero-title {
                color: #fff;
                font-size: 44px;
                text-align: center;
            }
            .search-form-hero-custom {
                max-width: 600px;
                margin: 0 auto;
            }
            .search-form-hero-custom .search-field-hero-custom {
                height: 55px;
                font-size: 18px;
            }
            .search-form-hero-custom .search-submit-hero-custom {
                background: #fff;
                border: none;
            }
        ';
        echo '<style id="fouc-hero-fix">' . $critical_css . '</style>';
    }
}
add_action( 'wp_head', 'mi_tema_limpio_solucion_fouc_hero', 1 );


/**
 * Registra la nueva barra lateral para el blog.
 */
function mi_tema_limpio_widgets_init() {
    register_sidebar( array(
        'name'          => 'Sidebar del Blog',
        'id'            => 'sidebar-blog',
        'description'   => 'Widgets para las entradas del blog.',
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ) );
}
add_action( 'widgets_init', 'mi_tema_limpio_widgets_init' );


function register_custom_taxonomies() {
    // Taxonomía para Compañía
    $labels_compania = array(
        'name'                       => _x( 'Compañías', 'taxonomy general name' ),
        'singular_name'              => _x( 'Compañía', 'taxonomy singular name' ),
        'menu_name'                  => __( 'Compañías' ),
        'all_items'                  => __( 'Todas las Compañías' ),
        'parent_item'                => __( 'Compañía Padre' ),
        'parent_item_colon'          => __( 'Compañía Padre:' ),
        'new_item_name'              => __( 'Nueva Compañía' ),
        'add_new_item'               => __( 'Añadir Nueva Compañía' ),
        'edit_item'                  => __( 'Editar Compañía' ),
        'update_item'                => __( 'Actualizar Compañía' ),
        'view_item'                  => __( 'Ver Compañía' ),
        'separate_items_with_commas' => __( 'Separar compañías con comas' ),
        'add_or_remove_items'        => __( 'Añadir o eliminar compañías' ),
        'choose_from_most_used'      => __( 'Elegir de las más usadas' ),
        'popular_items'              => __( 'Compañías Populares' ),
        'search_items'               => __( 'Buscar Compañías' ),
        'not_found'                  => __( 'No se encontró' ),
        'back_to_items'              => __( '← Volver a las Compañías' ),
    );
    $args_compania = array(
        'labels'             => $labels_compania,
        'hierarchical'       => false,
        'public'             => true,
        'show_ui'            => true,
        'show_admin_column'  => true,
        'query_var'          => true,
        'rewrite'            => array( 'slug' => 'compania' ), // La URL será /compania/yoigo/
    );
    register_taxonomy( 'compania', array( 'numero_telefonico' ), $args_compania );

    // Taxonomía para Tipo de Teléfono
    $labels_tipo = array(
        'name'                       => _x( 'Tipos de Teléfono', 'taxonomy general name' ),
        'singular_name'              => _x( 'Tipo de Teléfono', 'taxonomy singular name' ),
        'menu_name'                  => __( 'Tipos' ),
        'all_items'                  => __( 'Todos los Tipos' ),
        'parent_item'                => __( 'Tipo Padre' ),
        'parent_item_colon'          => __( 'Tipo Padre:' ),
        'new_item_name'              => __( 'Nuevo Tipo' ),
        'add_new_item'               => __( 'Añadir Nuevo Tipo' ),
        'edit_item'                  => __( 'Editar Tipo' ),
        'update_item'                => __( 'Actualizar Tipo' ),
        'view_item'                  => __( 'Ver Tipo' ),
        'separate_items_with_commas' => __( 'Separar tipos con comas' ),
        'add_or_remove_items'        => __( 'Añadir o eliminar tipos' ),
        'choose_from_most_used'      => __( 'Elegir de los más usadas' ),
        'popular_items'              => __( 'Tipos Populares' ),
        'search_items'               => __( 'Buscar Tipos' ),
        'not_found'                  => __( 'No se encontró' ),
        'back_to_items'              => __( '← Volver a los Tipos' ),
    );
    $args_tipo = array(
        'labels'             => $labels_tipo,
        'hierarchical'       => false,
        'public'             => true,
        'show_ui'            => true,
        'show_admin_column'  => true,
        'query_var'          => true,
        'rewrite'            => array( 'slug' => 'tipo' ), // La URL será /tipo/movil/
    );
    register_taxonomy( 'tipo', array( 'numero_telefonico' ), $args_tipo );
}
add_action( 'init', 'register_custom_taxonomies' );


add_action( 'wp_enqueue_scripts', 'load_dashicons_frontend' );
function load_dashicons_frontend() {
    wp_enqueue_style( 'dashicons' );
}

/**
 * Personaliza el título del sitio para el tema hijo.
 *
 * @package GeneratePress Child
 */

// Elimina la función de título original de GeneratePress.
function remove_generatepress_site_title() {
    remove_action( 'generate_site_title', 'generate_construct_site_title' );
}
add_action( 'after_setup_theme', 'remove_generatepress_site_title' );

// Añade tu propio título con el formato deseado.
function generate_child_site_title() {
    ?>

    <?php
}
add_action( 'generate_site_title', 'generate_child_site_title' );

// Asegúrate de que no haya un logo si estás usando el título en texto.
function remove_generatepress_site_logo() {
    remove_action( 'generate_site_title', 'generate_construct_site_logo' );
}
add_action( 'after_setup_theme', 'remove_generatepress_site_logo' );




/**
 * Asigna automáticamente el Tipo de Teléfono (Fijo/Móvil) basado en el prefijo.
 * Se ejecuta al guardar un post del tipo 'numero_telefonico'.
 */
function auto_asignar_tipo_por_prefijo( $post_id, $post, $update ) {

    // Solo ejecutar para nuestro tipo de contenido y si no es un autoguardado.
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }
    if ( $post->post_type != 'numero_telefonico' ) {
        return;
    }

    // 1. Obtener los términos de la taxonomía 'prefijo' asignados a este post.
    $prefijo_terms = get_the_terms( $post_id, 'prefijo' );

    // 2. Si se encontró un prefijo...
    if ( ! is_wp_error( $prefijo_terms ) && ! empty( $prefijo_terms ) ) {
        
        // Tomamos el primer prefijo asignado.
        $prefijo_term = array_shift( $prefijo_terms );

        // 3. Obtener el valor del campo ACF 'tipo_de_prefijo' de ESE término de prefijo.
        // Asegúrate de que el nombre del campo sea exactamente 'tipo_de_prefijo'.
        $tipo_valor = get_field( 'tipo_de_prefijo', $prefijo_term );

        // 4. Si obtuvimos un valor ('Fijo' o 'Móvil')...
        if ( $tipo_valor ) {
            
            // 5. Asignar el término correspondiente de la taxonomía 'tipo' al post.
            // La función se encarga de buscar o crear el término y asignarlo.
            // El 'false' al final indica que se reemplazarán los tipos anteriores,
            // lo cual es bueno si cambias el prefijo.
            wp_set_object_terms( $post_id, $tipo_valor, 'tipo', false );
        }
    }
}
// Enganchamos nuestra función al guardado de posts. El '10' es la prioridad y '3' el número de argumentos.
add_action( 'save_post', 'auto_asignar_tipo_por_prefijo', 10, 3 );




// CÓDIGO CORREGIDO PARA inc/comment-functions.php

function mi_tema_limpio_comment_callback( $comment, $args, $depth ) {
    $GLOBALS['comment'] = $comment;
    ?>
    
    <li <?php comment_class( 'comment-card' ); ?> id="li-comment-<?php comment_ID(); ?>">
        <article id="comment-<?php comment_ID(); ?>" class="comment-body">

            <header class="comment-card__header">
                <div class="comment-card__author-info">
                    <span class="author-icon"></span>
                    <span class="comment-card__author"><?php echo get_comment_author(); ?></span>
                </div>
                <div class="comment-card__time">
                    <a href="<?php echo htmlspecialchars( get_comment_link( $comment->comment_ID ) ); ?>">
                        <?php
                        printf(
                            esc_html__( '%s hace', 'text-domain' ),
                            human_time_diff( get_comment_time( 'U' ), current_time( 'U' ) )
                        );
                        ?>
                    </a>
                </div>
            </header>

            <div class="comment-card__content">
                <?php comment_text(); ?>
            </div>

            <?php
            $quien_era = get_comment_meta( get_comment_ID(), 'quien_era', true );
            $tipo_denuncia_nombre = get_comment_meta( get_comment_ID(), 'tipo_denuncia_nombre', true );

            if ( ! empty( $quien_era ) || ! empty( $tipo_denuncia_nombre ) ) :
            ?>
            <footer class="comment-card__meta">
                <?php if ( ! empty( $quien_era ) ) : ?>
                    <div class="comment-meta-field">
                        <span class="comment-label"><?php _e( 'REPORTADO COMO:', 'tema-denuncias-limpio' ); ?></span> 
                        <span class="comment-value"><?php echo esc_html( $quien_era ); ?></span>
                    </div>
                <?php endif; ?>

                <?php if ( ! empty( $tipo_denuncia_nombre ) ) : ?>
                    <div class="comment-meta-field">
                        <span class="comment-label"><?php _e( 'Tipo de denuncia:', 'tema-denuncias-limpio' ); ?></span> 
                        <span class="comment-value"><?php echo esc_html( $tipo_denuncia_nombre ); ?></span>
                    </div>
                <?php endif; ?>
            </footer>
            <?php endif; ?>

            <div class="comment-card__actions">
                <button class="action-like" title="Me gusta">👍</button>
                <button class="action-dislike" title="No me gusta">👎</button>
            </div>

        </article>
    <?php
}




?>