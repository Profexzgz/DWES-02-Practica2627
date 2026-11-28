<?php

 //EXTENSIÓN DE ISABEL MARTÍNEZ POLO - CampusTech Store



// Constante identificativa de mi proveedor/tienda
define('PROVEEDOR_ISABEL', 'Isabel Hardware & Redes');

// Registro de mi módulo en el array superglobal $GLOBALS
$GLOBALS['extensiones_cargadas'][] = [
    'autor' => 'Isabel Martínez Polo',
    'proveedor' => PROVEEDOR_ISABEL,
    'fecha_actualizacion' => date('d/m/Y H:i')
];

// array multidimensional asociativo con 4 productos.
$catalogo_isabel = [
    [
        'id' => 'ISA-01',
        'nombre' => 'Mini PC Homelab N100 16GB',
        'categoria' => 'Servidores',
        'precio_base' => 189.00,
        'stock' => 4,
        'destacado' => true
    ],
    [
        'id' => 'ISA-02',
        'nombre' => 'Router WiFi 6 con soporte VLAN',
        'categoria' => 'Redes',
        'precio_base' => 79.90,
        'stock' => 2,
        'destacado' => false
    ],
    [
        'id' => 'ISA-03',
        'nombre' => 'Guía práctica de administración Linux',
        'categoria' => 'Libros',
        'precio_base' => 29.90,
        'stock' => 0,
        'destacado' => false
    ],
    [
        'id' => 'ISA-04',
        'nombre' => 'SSD NVMe 2TB PCIe 4.0',
        'categoria' => 'Almacenamiento',
        'precio_base' => 119.00,
        'stock' => 9,
        'destacado' => true
    ]
];

/**
 * Calcula el precio final aplicando la constante global IVA
 * y un descuento opcional.
 */
function calcularPrecioFinalIsabel(float $precioBase, float $descuento = 0): float
{
    $precioConDescuento = $precioBase * (1 - $descuento);
    return round($precioConDescuento * (1 + IVA), 2);
}

/**
 * Oferta flash. Recibe el producto por referencia &, de modo que 
 * modifica directamente su precio_base. Solo se aplica si el producto está
 * destacado y tiene stock disponible.
 */
function aplicarOfertaFlashIsabel(array &$producto, float $porcentaje): void
{
    if ($producto['destacado'] && $producto['stock'] > 0) {
        $producto['precio_base'] = round($producto['precio_base'] * (1 - $porcentaje), 2);
    }
}

/**
 * Filtra mi catálogo por categoría recorriéndolo con foreach.
 */
function filtrarProductosIsabel(array $productos, string $categoriaFiltro): array
{
    if (empty($categoriaFiltro) || $categoriaFiltro === 'TODAS') {
        return $productos;
    }

    $resultado = [];
    foreach ($productos as $prod) {
        if ($prod['categoria'] === $categoriaFiltro) {
            $resultado[] = $prod;
        }
    }
    return $resultado;
}

/**
 * enera el HTML de las tarjetas de producto.
 */
function renderizarCatalogoIsabel(array $productos, string $categoriaFiltro = ''): string
{
    global $alerta_stock_bajo, $descuento_global;
    $html = '';

    // Respeta el filtro activo reutilizando mi función de filtrado
    $productos = filtrarProductosIsabel($productos, $categoriaFiltro);

    foreach ($productos as $item) {
        // Oferta flash por referencia 
        aplicarOfertaFlashIsabel($item, $descuento_global);
        $precioFinal = calcularPrecioFinalIsabel($item['precio_base']);
        $precioFormateado = sprintf('%.2f %s', $precioFinal, MONEDA);

        // Estado del stock con if 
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

        // Icono según la categoría con switch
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

        $porcentajeOferta = sprintf('%.0f', $descuento_global * 100);
        $claseDestacado = $item['destacado'] ? 'card-destacada' : '';
        $etiquetaOferta = $item['destacado'] ? "<span class='tag-oferta'>OFERTA FLASH -{$porcentajeOferta}%</span>" : '';
        $actionUrl = htmlspecialchars($_SERVER['PHP_SELF']);
        $nombreProveedor = PROVEEDOR_ISABEL;

        //  HTML con HEREDOC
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