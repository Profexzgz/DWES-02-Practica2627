<?php
/**
 * EXTENSIÓN DE MARÍA NAVARRO - Práctica DWES-02
 */

// Constante que identifica a mi proveedor
define('PROVEEDOR_MARIA', 'NavarroTech');

// Registro de mi módulo en el array global de extensiones
$GLOBALS['extensiones_cargadas'][] = [
    'autor' => 'María Navarro',
    'proveedor' => PROVEEDOR_MARIA,
    'fecha_actualizacion' => date('d/m/Y H:i')
];

// Catálogo: array multidimensional asociativo con mis productos
$catalogo_maria = [
    [
        'id' => 'MAR-01',
        'nombre' => 'Router WiFi 6',
        'categoria' => 'Redes',
        'precio_base' => 80.00,
        'stock' => 10,
        'destacado' => true
    ],

    [
        'id' => 'MAR-02',
        'nombre' => 'Guía práctica de JavaScript',
        'categoria' => 'Libros',
        'precio_base' => 29.95,
        'stock' => 2,
        'destacado' => false
    ],

    [
        'id' => 'MAR-03',
        'nombre' => 'Servidor NAS 2 bahías',
        'categoria' => 'Servidores',
        'precio_base' => 210.00,
        'stock' => 0,
        'destacado' => true
    ],

    [
        'id' => 'MAR-04',
        'nombre' => 'Disco SSD externo 1TB',
        'categoria' => 'Almacenamiento',
        'precio_base' => 75.50,
        'stock' => 6,
        'destacado' => false
    ],
];

/**
 * Calcula el precio final: resta el descuento opcional y suma el IVA.
 */
function calcularPrecioFinalMaria(float $precio, float $descuento = 0): float
{
    $precioRebajado = $precio * (1 - $descuento);
    return round($precioRebajado * (1 + IVA), 2);
}

/**
 * Rebaja el precio base si el producto es destacado y tiene stock.
 * Recibe el producto por referencia (&), así que modifica el original.
 */
function aplicarOfertaFlashMaria(array &$producto, float $porcentaje): void
{
    if ($producto['destacado'] && $producto['stock'] > 0) {
        $producto['precio_base'] = round($producto['precio_base'] * (1 - $porcentaje), 2);
    }
}

/**
 * Devuelve los productos de una categoría, o todos si se elige TODAS.
 */
function filtrarProductosMaria(array $productos, string $categoria): array
{
    if ($categoria === '' || $categoria === 'TODAS') {
        return $productos;
    }

    $filtrados = [];
    foreach ($productos as $producto) {
        if ($producto['categoria'] === $categoria) {
            $filtrados[] = $producto;
        }
    }
    return $filtrados;
}

/**
 * Genera el HTML de las tarjetas de mis productos.
 */
function renderizarCatalogoMaria(array $productos): string
{
    // Variables globales definidas en config.inc.php
    global $alerta_stock_bajo, $descuento_global;
    $html = '';

    foreach ($productos as $producto) {
        // Oferta flash (por referencia) y precio final con IVA
        aplicarOfertaFlashMaria($producto, $descuento_global);
        $precioFinal = calcularPrecioFinalMaria($producto['precio_base']);
        $precioTexto = sprintf('%.2f %s', $precioFinal, MONEDA);

        // Etiqueta según el stock
        $disabled = '';
        if ($producto['stock'] <= 0) {
            $etiquetaStock = '<span class="badge badge-agotado">Agotado</span>';
            $disabled = 'disabled';
        } elseif ($producto['stock'] <= $alerta_stock_bajo) {
            $etiquetaStock = '<span class="badge badge-bajo">Últimas unidades (' . $producto['stock'] . ')</span>';
        } else {
            $etiquetaStock = '<span class="badge badge-ok">En stock (' . $producto['stock'] . ')</span>';
        }

        // Icono según la categoría
        switch ($producto['categoria']) {
            case 'Servidores':
                $icono = '🖥️';
                break;
            case 'Redes':
                $icono = '🌐';
                break;
            case 'Libros':
                $icono = '📚';
                break;
            default:
                $icono = '💾';
                break;
        }

        // Solo hay oferta si es destacado y queda stock
        $claseCard = '';
        $etiquetaOferta = '';
        if ($producto['destacado'] && $producto['stock'] > 0) {
            $claseCard = 'card-destacada';
            $etiquetaOferta = '<span class="tag-oferta">OFERTA FLASH</span>';
        }

        // HEREDOC no lee constantes ni funciones: las guardo en variables
        $proveedor = PROVEEDOR_MARIA;
        $url = htmlspecialchars($_SERVER['PHP_SELF']);

        $html .= <<<HTML
        <article class="card {$claseCard}">
            <div class="card-header">
                <span>{$icono} {$producto['categoria']}</span>
                {$etiquetaOferta}
            </div>
            <h3>{$producto['nombre']}</h3>
            <p class="proveedor">Proveedor: <strong>{$proveedor}</strong></p>
            <div class="card-meta">
                {$etiquetaStock}
                <span class="precio">{$precioTexto} <small>(IVA incl.)</small></span>
            </div>
            <form method="POST" action="{$url}">
                <input type="hidden" name="accion" value="agregar">
                <input type="hidden" name="prod_id" value="{$producto['id']}">
                <input type="hidden" name="prod_nombre" value="{$producto['nombre']}">
                <input type="hidden" name="prod_precio" value="{$precioFinal}">
                <button type="submit" {$disabled}>Añadir al carrito</button>
            </form>
        </article>
HTML;
    }

    return $html;
}



