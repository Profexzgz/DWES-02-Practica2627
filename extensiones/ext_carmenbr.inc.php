<?php
/**
 * EXTENSIÓN DE ALUMNA - Carmen Bescós Ruiz
 * Este archivo usa la plantilla guía para la práctica de 2º DAW - DWES.
 * Todas las variables llevan el sufijo "Carmen" para evitar colisiones
 */

// 1. Define aquí una constante identificativa para tu proveedor/tienda 
define('PROVEEDOR_CARMEN', 'Carmen Bescós');

// 2. Registra tu módulo en el array superglobal $GLOBALS  
$GLOBALS['extensiones_cargadas'][] = [
    'autor' => 'Carmen Bescós',
    'proveedor' => PROVEEDOR_CARMEN,
    'fecha_actualizacion' => date('d/m/Y H:i')
];

// 3. Crea tu array multidimensional asociativo con al menos 4 productos propios  
$catalogo_carmen = [
    [
        'id' => 'CAR-01',
        'nombre' => 'JavaScript - The Definitive Guide',
        'categoria' => 'Libros',
        'precio_base' => 64.16,
        'stock' => 78,
        'destacado' => false
    ],
    [
        'id' => 'CAR-02',
        'nombre' => 'Aprende Python desde 0 hasta avanzado',
        'categoria' => 'Libros',
        'precio_base' => 16.14,
        'stock' => 37,
        'destacado' => true
    ],
    [
        'id' => 'CAR-03',
        'nombre' => 'Kingspec SSD 2TB',
        'categoria' => 'Almacenamiento',
        'precio_base' => 209.99,
        'stock' => 2,
        'destacado' => true
    ],
    [
        'id' => 'CAR-04',
        'nombre' => 'Game Development with Unreal Engine 5',
        'categoria' => 'Libros',
        'precio_base' => 37.56,
        'stock' => 5,
        'destacado' => false
    ]
];

/**
 * Función 1: Calcula el precio final aplicando la constante IVA y un descuento opcional.
 */
function calcularPrecioFinalCarmen(float $precioBase, float $descuento = 0): float
{
    $precioConDescuento = $precioBase * (1 - $descuento);
    return round($precioConDescuento * (1 + IVA), 2);
}

/**
 * Función 2: Aplica una oferta flash
 */
function aplicarOfertaFlashCarmen(array &$producto, float $porcentaje): void
{
    if ($producto['destacado'] && $producto['stock'] > 0) {
        $producto['precio_base'] = round($producto['precio_base'] * (1 - $porcentaje), 2);
    }
}

/**
 * Función 3: Filtra tus productos por categoría recorriendo el array con foreach.
 */
function filtrarProductosCarmen(array $productos, string $categoriaFiltro): array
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
 * Función 4: Genera el HTML de tus tarjetas de producto usando HEREDOC y estructuras de control.
 */
function renderizarCatalogoCarmen(array $productos): string
{
    // Accede aquí a las variables globales definidas en config.inc.php
    global $alerta_stock_bajo, $descuento_global;
    $html = '';

    foreach ($productos as $item) {
        // Aplica la oferta flash por referencia si el producto está destacado
        aplicarOfertaFlashCarmen($item, $descuento_global);
        $precioFinal = calcularPrecioFinalCarmen($item['precio_base']);
        $precioFormateado = sprintf('%.2f %s', $precioFinal, MONEDA);

        // Controla el estado del stock usando if / elseif / else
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
        $nombreProveedor = PROVEEDOR_CARMEN;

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
