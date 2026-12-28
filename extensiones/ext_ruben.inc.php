<?php
/**
 * EXTENSION DE RUBEN
 * Tienda de informatica
 */

// 1. Creamos nuestra constante
define('PROVEEDOR_RUBEN', 'Informatica Ruben');

// 2. Registramos nuestra extension
$GLOBALS['extensiones_cargadas'][] = [
    'autor' => 'Ruben',
    'proveedor' => PROVEEDOR_RUBEN,
    'fecha_actualizacion' => date('d/m/Y H:i')
];

// 3. Creamos nuestro catalogo de productos
$catalogo_ruben = [

    [
        'id' => 'RUB-01',
        'nombre' => 'Teclado mecanico',
        'categoria' => 'Perifericos',
        'precio_base' => 45.00,
        'stock' => 10,
        'destacado' => true
    ],

    [
        'id' => 'RUB-02',
        'nombre' => 'Raton inalambrico',
        'categoria' => 'Perifericos',
        'precio_base' => 25.00,
        'stock' => 2,
        'destacado' => true
    ],

    [
        'id' => 'RUB-03',
        'nombre' => 'Memoria RAM 16 GB',
        'categoria' => 'Hardware',
        'precio_base' => 55.00,
        'stock' => 8,
        'destacado' => false
    ],

    [
        'id' => 'RUB-04',
        'nombre' => 'Disco SSD 1 TB',
        'categoria' => 'Hardware',
        'precio_base' => 80.00,
        'stock' => 0,
        'destacado' => true
    ]

];


/**
 * FUNCION 1
 * Calcula el precio final aplicando descuento e IVA.
 */
function calcularPrecioFinalRuben(float $precioBase, float $descuento = 0): float
{
    $precioConDescuento = $precioBase * (1 - $descuento);

    return round($precioConDescuento * (1 + IVA), 2);
}


/**
 * FUNCION 2
 * Aplica una oferta flash modificando el producto por referencia.
 */
function aplicarOfertaFlashRuben(array &$producto, float $porcentaje): void
{
    if ($producto['destacado'] && $producto['stock'] > 0) {

        $producto['precio_base'] = round(
            $producto['precio_base'] * (1 - $porcentaje),
            2
        );

    }
}


/**
 * FUNCION 3
 * Filtra los productos por categoria.
 */
function filtrarProductosRuben(array $productos, string $categoriaFiltro): array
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
 * FUNCION 4
 * Genera las tarjetas HTML de nuestros productos.
 */
function renderizarCatalogoRuben(array $productos): string
{
    // Accedemos a las variables globales
    global $alerta_stock_bajo, $descuento_global;

    $html = '';

    foreach ($productos as $item) {

        // Aplicamos la oferta flash si corresponde
        aplicarOfertaFlashRuben($item, $descuento_global);

        // Calculamos el precio final
        $precioFinal = calcularPrecioFinalRuben($item['precio_base']);

        $precioFormateado = sprintf('%.2f %s', $precioFinal, MONEDA);

        // Comprobamos el estado del stock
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

        // Elegimos el icono segun la categoria
        switch ($item['categoria']) {

            case 'Perifericos':
                $iconoCat = '🖱️';
                break;

            case 'Hardware':
                $iconoCat = '💻';
                break;

            default:
                $iconoCat = '📦';
                break;

        }

        // Comprobamos si el producto esta destacado
        $claseDestacado = $item['destacado'] ? 'card-destacada' : '';

        $etiquetaOferta = $item['destacado']
            ? '<span class="tag-oferta">OFERTA FLASH</span>'
            : '';

        // Preparamos los datos para mostrarlos con seguridad
        $nombre = htmlspecialchars($item['nombre'], ENT_QUOTES, 'UTF-8');

        $id = htmlspecialchars($item['id'], ENT_QUOTES, 'UTF-8');

        $categoria = htmlspecialchars($item['categoria'], ENT_QUOTES, 'UTF-8');

        $nombreProveedor = htmlspecialchars(PROVEEDOR_RUBEN, ENT_QUOTES, 'UTF-8');

        $actionUrl = htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8');

        // Creamos la tarjeta con HEREDOC
        $html .= <<<HTML
        <article class="card {$claseDestacado}">

            <div class="card-header">

                <span class="categoria">{$iconoCat} {$categoria}</span>

                {$etiquetaOferta}

            </div>

            <h3>{$nombre}</h3>

            <p class="proveedor">
                Proveedor: <strong>{$nombreProveedor}</strong>
            </p>

            <div class="card-meta">

                {$badgeStock}

                <span class="precio">
                    {$precioFormateado}
                    <small>(IVA incl.)</small>
                </span>

            </div>

            <form method="POST" action="{$actionUrl}" class="form-carrito">

                <input type="hidden" name="accion" value="agregar">

                <input type="hidden" name="prod_id" value="{$id}">

                <input type="hidden" name="prod_nombre" value="{$nombre}">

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
