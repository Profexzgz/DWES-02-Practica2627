<?php
/**
 * Extensión de catálogo de CampusTech Store.
 * Autor: Ángel Santín Medina.
 * Los nombres propios llevan el sufijo Angel para evitar colisiones.
 */

// Identificación del proveedor y registro del módulo.
define('PROVEEDOR_ANGEL', 'ASM Tech Components');

$GLOBALS['extensiones_cargadas'][] = [
    'autor' => 'Ángel Santín Medina',
    'proveedor' => PROVEEDOR_ANGEL,
    'fecha_actualizacion' => date('d/m/Y H:i')
];

// Catálogo de hardware: un array por producto con sus claves asociativas.
$catalogo_angel = [
    [
        'id' => 'ASM-01',
        'nombre' => 'Mini PC Intel N100 para servidor doméstico',
        'categoria' => 'Servidores',
        'precio_base' => 189.90,
        'stock' => 4,
        'destacado' => true
    ],
    [
        'id' => 'ASM-02',
        'nombre' => 'Router Wi-Fi 6 AX3000',
        'categoria' => 'Redes',
        'precio_base' => 74.90,
        'stock' => 8,
        'destacado' => false
    ],
    [
        'id' => 'ASM-03',
        'nombre' => 'SSD SATA 2 TB',
        'categoria' => 'Almacenamiento',
        'precio_base' => 119.90,
        'stock' => 2,
        'destacado' => true
    ],
    [
        'id' => 'ASM-04',
        'nombre' => 'Adaptador de red USB-C 2,5 GbE',
        'categoria' => 'Redes',
        'precio_base' => 24.90,
        'stock' => 0,
        'destacado' => false
    ]
];

/**
 * Calcula el precio con el IVA de config.inc.php.
 * El descuento es opcional: 0.05 equivale al 5 %.
 */
function calcularPrecioFinalAngel(
    float $precio_base_angel,
    float $descuento_angel = 0
): float {
    $precio_rebajado_angel = $precio_base_angel * (1 - $descuento_angel);
    return round($precio_rebajado_angel * (1 + IVA), 2);
}

/**
 * Modifica por referencia el precio base si hay oferta y stock.
 * El símbolo & permite modificar el producto recibido por la función.
 */
function aplicarOfertaFlashAngel(
    array &$producto_angel,
    float $porcentaje_angel
): void {
    if ($producto_angel['destacado'] && $producto_angel['stock'] > 0) {
        $producto_angel['precio_base'] = round(
            $producto_angel['precio_base'] * (1 - $porcentaje_angel),
            2
        );
    }
}

/**
 * Devuelve los productos de la categoría seleccionada.
 * TODAS o un filtro vacío devuelven el catálogo completo.
 */
function filtrarProductosAngel(
    array $productos_angel,
    string $categoria_filtro_angel
): array {
    $resultado_angel = [];

    foreach ($productos_angel as $producto_angel) {
        if ($categoria_filtro_angel === 'TODAS'
            || $categoria_filtro_angel === ''
            || strcasecmp($producto_angel['categoria'], $categoria_filtro_angel) === 0) {
            $resultado_angel[] = $producto_angel;
        }
    }

    return $resultado_angel;
}

/**
 * Genera las tarjetas HTML manteniendo las clases CSS de la tienda.
 * Utiliza los valores globales de descuento y alerta de stock.
 */
function renderizarCatalogoAngel(array $productos_angel): string
{
    global $alerta_stock_bajo, $descuento_global;
    $html_angel = '';

    foreach ($productos_angel as $producto_angel) {
        // La variable del foreach es una copia: no se rebaja el catálogo original.
        aplicarOfertaFlashAngel($producto_angel, $descuento_global);
        $precio_final_angel = calcularPrecioFinalAngel($producto_angel['precio_base']);
        $precio_texto_angel = sprintf('%.2f %s', $precio_final_angel, MONEDA);

        // El precio del formulario siempre lleva punto decimal para is_numeric().
        $precio_post_angel = number_format($precio_final_angel, 2, '.', '');
        $stock_angel = $producto_angel['stock'];

        // Clasificación de stock y desactivación visual cuando está agotado.
        if ($stock_angel <= 0) {
            $estado_angel = '<span class="badge badge-agotado">Agotado</span>';
            $disabled_angel = 'disabled';
        } elseif ($stock_angel <= $alerta_stock_bajo) {
            $estado_angel = "<span class='badge badge-bajo'>¡Últimas {$stock_angel} uds!</span>";
            $disabled_angel = '';
        } else {
            $estado_angel = "<span class='badge badge-ok'>En stock ({$stock_angel})</span>";
            $disabled_angel = '';
        }

        // Icono según la categoría empleada por el filtro original de la tienda.
        switch ($producto_angel['categoria']) {
            case 'Servidores':
                $icono_angel = '🖥️';
                break;
            case 'Redes':
                $icono_angel = '🌐';
                break;
            case 'Almacenamiento':
                $icono_angel = '💾';
                break;
            default:
                $icono_angel = '📦';
                break;
        }

        $clase_angel = $producto_angel['destacado'] ? 'card-destacada' : '';
        $oferta_angel = '';
        if ($producto_angel['destacado'] && $stock_angel > 0) {
            $porcentaje_texto_angel = sprintf('%g', $descuento_global * 100);
            $oferta_angel = "<span class='tag-oferta'>OFERTA FLASH -{$porcentaje_texto_angel}%</span>";
        }

        // Escapa datos que se interpolarán en el HTML y en sus atributos.
        $id_angel = htmlspecialchars($producto_angel['id'], ENT_QUOTES, 'UTF-8');
        $nombre_angel = htmlspecialchars($producto_angel['nombre'], ENT_QUOTES, 'UTF-8');
        $categoria_angel = htmlspecialchars($producto_angel['categoria'], ENT_QUOTES, 'UTF-8');
        $proveedor_angel = htmlspecialchars(PROVEEDOR_ANGEL, ENT_QUOTES, 'UTF-8');
        $accion_angel = htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8');

        // HEREDOC: el formulario usa los campos POST que procesa index.php.
        $html_angel .= <<<HTML
        <article class="card {$clase_angel}">
            <div class="card-header">
                <span class="categoria">{$icono_angel} {$categoria_angel}</span>
                {$oferta_angel}
            </div>
            <h3>{$nombre_angel}</h3>
            <p class="proveedor">Proveedor: <strong>{$proveedor_angel}</strong></p>
            <div class="card-meta">
                {$estado_angel}
                <span class="precio">{$precio_texto_angel} <small>(IVA incl.)</small></span>
            </div>
            <form method="POST" action="{$accion_angel}" class="form-carrito">
                <input type="hidden" name="accion" value="agregar">
                <input type="hidden" name="prod_id" value="{$id_angel}">
                <input type="hidden" name="prod_nombre" value="{$nombre_angel}">
                <input type="hidden" name="prod_precio" value="{$precio_post_angel}">
                <button type="submit" {$disabled_angel}>Añadir al carrito</button>
            </form>
        </article>
HTML;
    }

    return $html_angel;
}
