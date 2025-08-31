<?php
/**
 * Template Name: Buscador de Números (Versión Definitiva)
 * Este archivo contiene la lógica del buscador y también registra el shortcode [mi_buscador].
 */

// 1. REGISTRAMOS EL SHORTCODE
add_shortcode( 'mi_buscador', 'funcion_del_buscador_definitivo' );

// 2. TODA LA LÓGICA VA DENTRO DE ESTA FUNCIÓN
function funcion_del_buscador_definitivo() {
    
    ob_start();

    // EL DICCIONARIO DE PREFIJOS COMPLETO Y DEFINITIVO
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
    
    if (isset($_POST['submit_busqueda']) && !empty($_POST['numero_a_buscar'])) {
        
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
            } elseif (isset($diccionario_prefijos[substr($numero_limpio, 0, 1)])) {
                // Esto es principalmente para el prefijo '9' de Asturias/Bizkaia, etc.
                $prefijo_buscado = substr($numero_limpio, 0, 1);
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
            <input type="submit" name="submit_busqueda" value="Consultar Número">
        </form>
        <div class="mi-buscador-resultados">
            <?php echo $resultados_html; ?>
        </div>
    </div>

    <?php
    return ob_get_clean();
}


// Si este archivo es una plantilla de página, necesitas cargar el header y footer.
// Si solo lo usas para el shortcode, no es necesario.
// Por seguridad y flexibilidad, asumimos que puede ser usado como plantilla.
if ( ! function_exists('get_header') ) {
    // No hacer nada si estamos en un contexto donde no existen las funciones de tema.
} else {
    // Si la función get_header existe, y el archivo actual es el que se está mostrando...
    global $post;
    if ( is_page() && $post->post_name == 'buscador-de-numeros' ) { // Cambia 'buscador-de-numeros' al slug de tu página
        get_header();
        echo do_shortcode('[mi_buscador]');
        get_footer();
    }
}