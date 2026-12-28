
<?php
/**
 * EXTENSIÓN PROPIA - CGQ
 * Práctica DWES-02 - 2º DAW
 *
 * Catálogo de productos informáticos.
 *
 * Todas las constantes, variables y funciones propias
 * utilizan el sufijo cgq para evitar colisiones.
 */

// 1. Definimos una constante identificativa del proveedor
define('PROVEEDOR_CGQ', 'CGQ Tech Solutions');

// 2. Registramos nuestra extensión en el array global
$GLOBALS['extensiones_cargadas'][] = [
    'autor' => 'Cristina García Quintero',
    'proveedor' => PROVEEDOR_CGQ,
    'fecha_actualizacion' => date('d/m/Y H:i')
];

// 3. Creamos nuestro catálogo multidimensional de productos
$catalogo_cgq = [
    [
        'id' => 'CGQ-01',
        'nombre' => 'Servidor NAS 4 Bahías Profesional',
        'categoria' => 'Servidores',
        'precio_base' => 389.00,
        'stock' => 4,
        'destacado' => true
    ],
    [
        'id' => 'CGQ-02',
        'nombre' => 'Router WiFi 6 Gigabit Empresarial',
        'categoria' => 'Redes',
        'precio_base' => 119.90,
        'stock' => 8,
        'destacado' => false
    ],
    [
        'id' => 'CGQ-03',
        'nombre' => 'Guía práctica de PHP 8 y MySQL',
        'categoria' => 'Libros',
        'precio_base' => 34.50,
        'stock' => 2,
        'destacado' => true
    ],
    [
        'id' => 'CGQ-04',
        'nombre' => 'SSD NVMe 2TB PCIe 4.0',
        'categoria' => 'Almacenamiento',
        'precio_base' => 139.90,
        'stock' => 0,
        'destacado' => false
    ]
];

/**
 * Función 1: Calcula el precio final de un producto.
 *
 * Aplica el descuento indicado y posteriormente el IVA
 * definido en config.inc.php.
 *
 * @param float $precioBaseCgq Precio original sin IVA.
 * @param float $descuentoCgq Descuento opcional (0 por defecto).
 * @return float Precio final redondeado a dos decimales.
 */
function calcularPrecioFinalCgq(
    float $precioBaseCgq,
    float $descuentoCgq = 0
): float {

    $precioConDescuentoCgq =
        $precioBaseCgq * (1 - $descuentoCgq);

    return round(
        $precioConDescuentoCgq * (1 + IVA),
        2
    );
}

/**
 * Función 2: Aplica una oferta flash por referencia.
 *
 * Modifica directamente el precio_base del producto
 * si está destacado y tiene unidades disponibles.
 *
 * @param array &$productoCgq Producto que se modificará.
 * @param float $porcentajeCgq Porcentaje de descuento.
 * @return void
 */
function aplicarOfertaFlashCgq(
    array &$productoCgq,
    float $porcentajeCgq
): void {

    if (
        $productoCgq['destacado'] &&
        $productoCgq['stock'] > 0
    ) {

        $productoCgq['precio_base'] = round(
            $productoCgq['precio_base'] *
            (1 - $porcentajeCgq),
            2
        );
    }
}

/**
 * Función 3: Filtra los productos por categoría.
 *
 * Recorre el catálogo mediante foreach y devuelve
 * únicamente los productos de la categoría seleccionada.
 * Si se selecciona TODAS, devuelve el catálogo completo.
 *
 * @param array $productosCgq Catálogo de productos.
 * @param string $categoriaFiltroCgq Categoría seleccionada.
 * @return array Productos filtrados.
 */
function filtrarProductosCgq(
    array $productosCgq,
    string $categoriaFiltroCgq
): array {

    if (
        empty($categoriaFiltroCgq) ||
        strtoupper($categoriaFiltroCgq) === 'TODAS'
    ) {
        return $productosCgq;
    }

    $resultadoCgq = [];

    foreach ($productosCgq as $productoCgq) {

        if (
            strcasecmp(
                $productoCgq['categoria'],
                $categoriaFiltroCgq
            ) === 0
        ) {
            $resultadoCgq[] = $productoCgq;
        }
    }

    return $resultadoCgq;
}

/**
 * Función 4: Genera las tarjetas HTML del catálogo.
 *
 * Utiliza:
 * - Variables globales para stock y descuentos.
 * - Oferta flash mediante paso por referencia.
 * - Condicionales para controlar el stock.
 * - Switch para asignar iconos por categoría.
 * - HEREDOC para generar el HTML.
 * - Formularios POST compatibles con el carrito original.
 *
 * @param array $productosCgq Productos que se mostrarán.
 * @return string HTML generado.
 */
function renderizarCatalogoCgq(array $productosCgq): string
{
    // Accedemos a las variables globales de config.inc.php
    global $alerta_stock_bajo, $descuento_global;

    $htmlCgq = '';

    foreach ($productosCgq as $productoCgq) {

        // Aplicamos la oferta flash al producto por referencia.
        // Se trabaja sobre la copia local del elemento del catálogo.
        aplicarOfertaFlashCgq(
            $productoCgq,
            $descuento_global
        );

        // Calculamos el precio final con IVA.
        $precioFinalCgq = calcularPrecioFinalCgq(
            $productoCgq['precio_base']
        );

        // Formateamos el precio utilizando la moneda global.
        $precioFormateadoCgq = sprintf(
            '%.2f %s',
            $precioFinalCgq,
            MONEDA
        );

        // Controlamos el estado del stock.
        if ($productoCgq['stock'] <= 0) {

            $badgeStockCgq =
                '<span class="badge badge-agotado">Agotado</span>';

            $botonDisabledCgq = 'disabled';

        } elseif (
            $productoCgq['stock'] <= $alerta_stock_bajo
        ) {

            $badgeStockCgq =
                "<span class='badge badge-bajo'>¡Últimas {$productoCgq['stock']} uds!</span>";

            $botonDisabledCgq = '';

        } else {

            $badgeStockCgq =
                "<span class='badge badge-ok'>En stock ({$productoCgq['stock']})</span>";

            $botonDisabledCgq = '';
        }

        // Asignamos un icono según la categoría.
        switch ($productoCgq['categoria']) {

            case 'Servidores':
                $iconoCatCgq = '🖥️';
                break;

            case 'Redes':
                $iconoCatCgq = '🌐';
                break;

            case 'Libros':
                $iconoCatCgq = '📚';
                break;

            case 'Almacenamiento':
                $iconoCatCgq = '💾';
                break;

            default:
                $iconoCatCgq = '📦';
                break;
        }

        // Preparamos las clases y etiquetas de la tarjeta.
        $claseDestacadoCgq = $productoCgq['destacado']
            ? 'card-destacada'
            : '';

        $etiquetaOfertaCgq = $productoCgq['destacado']
            ? '<span class="tag-oferta">OFERTA FLASH</span>'
            : '';

        // Escapamos los datos que se incorporan al HTML.
        $actionUrlCgq = htmlspecialchars(
            $_SERVER['PHP_SELF'],
            ENT_QUOTES,
            'UTF-8'
        );

        $idCgq = htmlspecialchars(
            $productoCgq['id'],
            ENT_QUOTES,
            'UTF-8'
        );

        $nombreCgq = htmlspecialchars(
            $productoCgq['nombre'],
            ENT_QUOTES,
            'UTF-8'
        );

        $categoriaCgq = htmlspecialchars(
            $productoCgq['categoria'],
            ENT_QUOTES,
            'UTF-8'
        );

        $nombreProveedorCgq = htmlspecialchars(
            PROVEEDOR_CGQ,
            ENT_QUOTES,
            'UTF-8'
        );

        // Construimos la tarjeta HTML utilizando HEREDOC.
        $htmlCgq .= <<<HTML
        <article class="card {$claseDestacadoCgq}">

            <div class="card-header">
                <span class="categoria">
                    {$iconoCatCgq} {$categoriaCgq}
                </span>

                {$etiquetaOfertaCgq}
            </div>

            <h3>{$nombreCgq}</h3>

            <p class="proveedor">
                Proveedor:
                <strong>{$nombreProveedorCgq}</strong>
            </p>

            <div class="card-meta">

                {$badgeStockCgq}

                <span class="precio">
                    {$precioFormateadoCgq}
                    <small>(IVA incl.)</small>
                </span>

            </div>

            <form method="POST"
                  action="{$actionUrlCgq}"
                  class="form-carrito">

                <input type="hidden"
                       name="accion"
                       value="agregar">

                <input type="hidden"
                       name="prod_id"
                       value="{$idCgq}">

                <input type="hidden"
                       name="prod_nombre"
                       value="{$nombreCgq}">

                <input type="hidden"
                       name="prod_precio"
                       value="{$precioFinalCgq}">

                <button type="submit" {$botonDisabledCgq}>
                    Añadir al carrito
                </button>

            </form>

        </article>
HTML;
    }

    return $htmlCgq;
}
