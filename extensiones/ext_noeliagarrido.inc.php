<?php

define('PROVEEDOR_NGJ', 'Dept. Informática - Noelia');

$GLOBALS['extensiones_cargadas'][] = [
    'autor' => 'Noelia Garrido (Ngj)',
    'proveedor' => PROVEEDOR_NGJ,
    'fecha_actualizacion' => date('d/m/Y H:i')
];

$catalogo_noelia = [
    [
        'id' => 'NGJ-01',
        'nombre' => 'Xiaomi Kit de Destornilladores de Precisión',
        'categoria' => 'Herramientas',
        'precio_base' => 29.90,
        'stock' => 2,
        'destacado' => false
    ],
    [
        'id' => 'NGJ-02',
        'nombre' => 'Krom Kimu Pro Micrófono Profesional',
        'categoria' => 'Audio',
        'precio_base' => 17.90,
        'stock' => 10,
        'destacado' => true
    ],
    [
        'id' => 'NGJ-03',
        'nombre' => 'StarTech Cable HDMI 2.1 8K Ultra Alta Velocidad 3m',
        'categoria' => 'Cables',
        'precio_base' => 35.60,
        'stock' => 2,
        'destacado' => false
    ],
    [
        'id' => 'NGJ-04',
        'nombre' => 'Kingston XS1000 Disco SSD Externo 1TB USB 3.2 Negro',
        'categoria' => 'Almacenamiento',
        'precio_base' => 149.90,
        'stock' => 6,
        'destacado' => true
    ]
];

/**
 * Función 1: Calcula el precio final aplicando la constante IVA y un descuento opcional.
 * Debes implementarla usando parámetros con valor por defecto y return.
 */
function calcularPrecioFinalNoelia(float $precioBase, float $descuento = 0): float
{
    $precioConDescuento = $precioBase * (1 - $descuento);
    return round($precioConDescuento * (1 + IVA), 2);
}

/**
 * Función 2: Aplica una oferta flash modificando directamente tu array por referencia (&).
 */
function aplicarOfertaFlashNoelia(array &$producto, float $porcentaje): void
{
    if ($producto['destacado'] && $producto['stock'] > 0) {
        $producto['precio_base'] = round($producto['precio_base'] * (1 - $porcentaje), 2);
    }
}

/**
 * Función 3: Filtra tus productos por categoría recorriendo el array con foreach.
 */
function filtrarProductosNoelia(array $productos, string $categoriaFiltro): array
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
function renderizarCatalogoNoelia(array $productos): string
{
    // Accede aquí a las variables globales definidas en config.inc.php
    global $alerta_stock_bajo, $descuento_global;
    $html = '';

    foreach ($productos as $item) {

        // Se calcula el ahorro antes de aplicar la oferta flash
        $textoAhorro = '';

        if ($item['destacado'] && $item['stock'] > 0) {
            $textoAhorro = mostrarAhorroNoelia(
                $item['precio_base'],
                $descuento_global
            );
        }

        // Aplica la oferta flash por referencia si el producto está destacado
        aplicarOfertaFlashNoelia($item, $descuento_global);
        $precioFinal = calcularPrecioFinalNoelia($item['precio_base']);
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
            case 'Herramientas':
                $iconoCat = '🔧';
                break;
            case 'Audio':
                $iconoCat = '🎵';
                break;
            case 'Cables':
                $iconoCat = '🔌';
                break;
            default:
                $iconoCat = '💾';
                break;
        }

        $claseDestacado = $item['destacado'] ? 'card-destacada' : '';
        $etiquetaOferta = $item['destacado'] ? '<span class="tag-oferta">OFERTA FLASH -5%</span>' : '';
        $actionUrl = htmlspecialchars($_SERVER['PHP_SELF']);
        $nombreProveedor = PROVEEDOR_NGJ;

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
            {$textoAhorro} 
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

/**
 * Cómo ya he encotrado correctamente implementadas las funciones en el ejemplo, a parte de revisarlas he querido crear una quinta función.
 * Función 5: Calcula el ahorro que obtiene el cliente con una oferta de descuento.
 */
function mostrarAhorroNoelia(float $precioBase, float $porcentaje): string
{
    $ahorro = $precioBase * $porcentaje;
    return '<p class="proveedor">Estás ahorrando ' . number_format($ahorro, 2, ',', '.') . ' €.</p>';
}