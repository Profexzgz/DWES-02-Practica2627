<?php

define('PROVEEDOR_CARLOS', 'Tech Store Carlos');

$GLOBALS['extensiones_cargadas'][] = [
    'autor' => 'Carlos Javier Ferrer',
    'proveedor' => PROVEEDOR_CARLOS,
    'fecha_actualizacion' => date('d/m/Y H:i')
];

$catalogo_carlos = [
    [
        'id' => 'CAR-01',
        'nombre' => 'SSD NVMe 2TB',
        'categoria' => 'Almacenamiento',
        'precio_base' => 119.99,
        'stock' => 4,
        'destacado' => true
    ],
    [
        'id' => 'CAR-02',
        'nombre' => 'Router WiFi 6',
        'categoria' => 'Redes',
        'precio_base' => 79.95,
        'stock' => 8,
        'destacado' => false
    ],
    [
        'id' => 'CAR-03',
        'nombre' => 'Libro Java para DAW',
        'categoria' => 'Libros',
        'precio_base' => 19.95,
        'stock' => 2,
        'destacado' => false
    ],
    [
        'id' => 'CAR-04',
        'nombre' => 'Servidor Mini PC',
        'categoria' => 'Servidores',
        'precio_base' => 299.99,
        'stock' => 1,
        'destacado' => true
    ]
];

/**
 * Calculo del precio final aplicando el IVA y el descuento.
 */
function calcularPrecioFinalCarlos(float $precioBase, float $descuento = 0): float
{
    $precioConDescuento = $precioBase * (1 - $descuento);

    return round($precioConDescuento * (1 + IVA), 2);
}

/**
 * Aplico una oferta flash a un producto destacado.
 */
function aplicarOfertaFlashCarlos(array &$producto, float $porcentaje): void
{
    if ($producto['destacado'] && $producto['stock'] > 0) {
        $producto['precio_base'] =
            round($producto['precio_base'] * (1 - $porcentaje), 2);
    }
}

/**
 * Filtro productos por categoría.
 */
function filtrarProductosCarlos(array $productos, string $categoriaFiltro): array
{
    if (empty($categoriaFiltro) || $categoriaFiltro === 'TODAS') {
        return $productos;
    }

    $resultado = [];

    foreach ($productos as $producto) {
        if (strcasecmp($producto['categoria'], $categoriaFiltro) === 0) {
            $resultado[] = $producto;
        }
    }

    return $resultado;
}

/**
 * Genero las tarjetas HTML del catálogo.
 */
function renderizarCatalogoCarlos(array $productos): string
{
    global $alerta_stock_bajo, $descuento_global;

    $html = '';

    foreach ($productos as $item) {

        aplicarOfertaFlashCarlos($item, $descuento_global);

        $precioFinal = calcularPrecioFinalCarlos($item['precio_base']);

        $precioFormateado = sprintf('%.2f %s', $precioFinal, MONEDA);

        if ($item['stock'] <= 0) {

            $badgeStock = '<span class="badge badge-agotado">Agotado</span>';
            $botonDisabled = 'disabled';

        } elseif ($item['stock'] <= $alerta_stock_bajo) {

            $badgeStock = "<span class='badge badge-bajo'>¡Últimas {$item['stock']} uds!</span>";
            $botonDisabled = '';

        } else {

            $badgeStock = "<span class='badge badge-ok'>En stock ({$item['stock']})</span>";
            $botonDisabled = '';
        }

        switch ($item['categoria']) {

            case 'Servidores':
                $iconoCat = '🖥️';
                break;

            case 'Redes':
                $iconoCat = '🌐';
                break;

            case 'Libros':
                $iconoCat = '📚';
                break;

            default:
                $iconoCat = '💾';
                break;
        }

        $claseDestacado = $item['destacado'] ? 'card-destacada' : '';
        $etiquetaOferta = $item['destacado']
            ? '<span class="tag-oferta">OFERTA FLASH -5%</span>'
            : '';

        $actionUrl = htmlspecialchars($_SERVER['PHP_SELF']);

        $nombreProveedor = PROVEEDOR_CARLOS;

        $html .= <<<HTML

        <article class="card {$claseDestacado}">
            <div class="card-header">
                <span>{$iconoCat} {$item['categoria']}</span>
                {$etiquetaOferta}
            </div>

            <h3>{$item['nombre']}</h3>

            <p class="proveedor">
                Proveedor: <strong>{$nombreProveedor}</strong>
            </p>

            <div class="card-meta">
                {$badgeStock}
                <span class="precio">
                    {$precioFormateado}
                </span>
            </div>

            <form method="POST" action="{$actionUrl}">
                <input type="hidden" name="accion" value="agregar">
                <input type="hidden" name="prod_id" value="{$item['id']}">
                <input type="hidden" name="prod_nombre" value="{$item['nombre']}">
                <input type="hidden" name="prod_precio" value="{$precioFinal}">

                <button type="submit" {$botonDisabled}>
                    Añadir al carrito
                </button>
            </form>

        </article>

HTML;

    }

    return $html;
}
