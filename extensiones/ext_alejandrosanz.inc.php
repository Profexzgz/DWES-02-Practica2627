<?php

// Constante identificativa del proveedor para evitar colisiones en el catálogo común
define('PROVEEDOR_ALEJANDROSANZ', 'DWES - Alejandro Sanz');

// Registro de metadatos de la extensión en la superglobal $GLOBALS
$GLOBALS['extensiones_cargadas'][] = [
    'autor' => 'Alejandro Sanz',
    'proveedor' => PROVEEDOR_ALEJANDROSANZ,
    'fecha_actualizacion' => date('d/m/Y H:i')
];

// Catálogo propio de productos definido como array multidimensional asociativo
$catalogo_alejandrosanz = [
    [
        'id' => 'AS-01',
        'nombre' => 'Servidor Tower Dell PowerEdge T150',
        'categoria' => 'Servidores',
        'precio_base' => 3000.00,
        'stock' => 2,
        'destacado' => true
    ],
    [
        'id' => 'AS-02',
        'nombre' => 'Router WiFi 6 ASUS RT-AX58U',
        'categoria' => 'Redes',
        'precio_base' => 150.29,
        'stock' => 10,
        'destacado' => false
    ],
    [
        'id' => 'AS-03',
        'nombre' => 'Clean Code - Robert C. Martin',
        'categoria' => 'Libros',
        'precio_base' => 38.50,
        'stock' => 1,
        'destacado' => false
    ],
    [
        'id' => 'AS-04',
        'nombre' => 'Disco Duro NAS WD Red Plus 4TB',
        'categoria' => 'Almacenamiento',
        'precio_base' => 224.00,
        'stock' => 5,
        'destacado' => true
    ]
];

/**
 * 1. Calcula el precio final con IVA (21%) a partir del precio base,
 * aplicando de forma opcional un descuento si se recibe por parámetro.
 */
function calcularPrecioFinalAlejandroSanz(float $precioBase, float $descuento = 0): float
{
    $precioConDescuento = $precioBase * (1 - $descuento);
    return round($precioConDescuento * (1 + IVA), 2);
}

/**
 * 2. Modifica directamente el precio base del producto original (paso por referencia &)
 * aplicándole el porcentaje de oferta si está marcado como destacado y tiene stock.
 */
function aplicarOfertaFlashAlejandroSanz(array &$producto, float $porcentaje): void
{
    if ($producto['destacado'] && $producto['stock'] > 0) {
        $producto['precio_base'] = round($producto['precio_base'] * (1 - $porcentaje), 2);
    }
}

/**
 *3. Devuelve un subconjunto del catálogo con los productos cuya categoría coincide
 * con el filtro elegido por GET, o el listado completo si se selecciona 'TODAS'.
 */
function filtrarProductosAlejandroSanz(array $productos, string $categoriaFiltro): array
{
    if (empty($categoriaFiltro) || $categoriaFiltro === 'TODAS') {
        return $productos;
    }

    $resultado = [];
    foreach ($productos as $prod) {
        if (strcasecmp($prod['categoria'], $categoriaFiltro) === 0) {
            $resultado[] = $prod;
        }
    }
    return $resultado;
}


/**
 * 4. Genera el código HTML de cada tarjeta de producto evaluando su disponibilidad
 * y asignando el icono correspondiente según su categoría mediante HEREDOC.
 */
function renderizarCatalogoAlejandroSanz(array $productos): string
{
    // Accede aquí a las variables globales definidas en config.inc.php
    global $alerta_stock_bajo, $descuento_global;
    $html = '';

    foreach ($productos as $item) {
        // Aplica la oferta flash por referencia si el producto está destacado
        aplicarOfertaFlashAlejandroSanz($item, $descuento_global);
        $precioFinal = calcularPrecioFinalAlejandroSanz($item['precio_base']);
        $precioFormateado = sprintf('%.2f %s', $precioFinal, MONEDA);

        // Controla el estado del stock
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

        // Asigna un icono según la categoría utilizando switch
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
        $etiquetaOferta = $item['destacado'] ? '<span class="tag-oferta">OFERTA FLASH -5%</span>' : '';
        $actionUrl = htmlspecialchars($_SERVER['PHP_SELF']);
        $nombreProveedor = PROVEEDOR_ALEJANDROSANZ;

        // Construye el bloque HTML con sintaxis HEREDOC
        $html .= <<<HTML
        <article class="card {$claseDestacado}">
            <div class="card-header">
                <span class="categoria">{$iconoCat} {$item['categoria']}</span>
                {$etiquetaOferta}
            </div>
            <h3>{$item['nombre']}</h3>
            <p class="proveedor">Proveedor: <strong>{$nombreProveedor}</strong></p>
            <div class="card-meta">
                {$badgeStock}
                <span class="precio">{$precioFormateado} <small>(IVA incl.)</small></span>
            </div>
            <form method="POST" action="{$actionUrl}" class="form-carrito">
                <input type="hidden" name="accion" value="agregar">
                <input type="hidden" name="prod_id" value="{$item['id']}">
                <input type="hidden" name="prod_nombre" value="{$item['nombre']}">
                <input type="hidden" name="prod_precio" value="{$precioFinal}">
                <button type="submit" {$botonDisabled}>Añadir al carrito</button>
            </form>
        </article>
HTML;
    }

    return $html;
}
