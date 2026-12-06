<?php
/**
 * EXTENSIÓN DE EJEMPLO - PROFESOR (Abel Carmona)
 * Este archivo te sirve como plantilla guía para tu práctica de 2º DAW - DWES.
 * 
 * INSTRUCCIONES PARA TI:
 * 1. Crea tu propio archivo dentro de esta carpeta: extensiones/ext_tunombre.inc.php
 * 2. Renombra tus constantes, variables y funciones añadiendo tu nombre o iniciales
 *    (por ejemplo: PROVEEDOR_JUAN, $catalogo_juan, renderizarCatalogoJuan...)
 *    para que no colisionen con las de tus compañeros al hacer la Pull Request.
 */

// 1. Define aquí una constante identificativa para tu proveedor/tienda
define('PROVEEDOR_EDU', 'DWES - Alumno Edu');

// 2. Registra tu módulo en el array superglobal $GLOBALS
$GLOBALS['extensiones_cargadas'][] = [
    'autor' => 'Edu MACHETTI',
    'proveedor' => PROVEEDOR_EDU,
    'fecha_actualizacion' => date('d/m/Y H:i')
];

// 3. Crea tu array multidimensional asociativo con al menos 4 productos propios
$catalogo_edu = [
    [
        'id' => 'EDU-01',
        'nombre' => 'Procesador AMD Ryzen 9 7950X',
        'categoria' => 'Procesadores',
        'precio_base' => 549.99,
        'stock' => 4,
        'destacado' => true
    ],
    [
        'id' => 'EDU-02',
        'nombre' => 'Placa Base X670E AORUS Master',
        'categoria' => 'Placas Base',
        'precio_base' => 389.50,
        'stock' => 8,
        'destacado' => false
    ],
    [
        'id' => 'EDU-03',
        'nombre' => 'Kit Memoria RAM 32GB DDR5 6000MHz',
        'categoria' => 'Memorias RAM',
        'precio_base' => 129.00,
        'stock' => 0,
        'destacado' => false
    ],
    [
        'id' => 'EDU-04',
        'nombre' => 'Tarjeta Gráfica NVIDIA RTX 4070 Ti',
        'categoria' => 'Tarjetas Gráficas',
        'precio_base' => 799.00,
        'stock' => 3,
        'destacado' => true
    ],
    [
        'id' => 'EDU-05',
        'nombre' => 'Refrigeración Líquida AIO 360mm ARGB',
        'categoria' => 'Refrigeración',
        'precio_base' => 149.90,
        'stock' => 10,
        'destacado' => true
    ]
];

/**
 * Función 1: Calcula el precio final aplicando el descuento y el IVA, y redondea a dos decimales.
 *
 * @param float $precioBase Precio del producto antes de descuentos e IVA.
 * @param float $descuento Descuento en formato decimal (por ejemplo, 0.05 equivale al 5%).
 * @return float Precio final con IVA incluido.
 */
function calcularPrecioFinalEdu(float $precioBase, float $descuento = 0): float
{
    $precioConDescuento = $precioBase * (1 - $descuento);
    return round($precioConDescuento * (1 + IVA), 2);
}

/**
 * Función 2: Aplica una oferta al producto si está destacado y tiene unidades disponibles.
 *
 * Modifica por referencia el precio_base del producto.
 *
 * @param array &$producto Producto que se actualizará.
 * @param float $porcentaje Descuento en formato decimal (por ejemplo, 0.05 equivale al 5%).
 * @return void
 */
function aplicarOfertaFlashEdu(array &$producto, float $porcentaje): void
{
    if ($producto['destacado'] && $producto['stock'] > 0) {
        $producto['precio_base'] = round($producto['precio_base'] * (1 - $porcentaje), 2);
    }
}

/**
 * Función 3: Filtra los productos por categoría; devuelve todos si la categoría es TODAS o está vacía.
 *
 * @param array $productos Catálogo que se va a filtrar.
 * @param string $categoriaFiltro Categoría seleccionada o TODAS.
 * @return array Productos que coinciden con el filtro.
 */
function filtrarProductosEdu(array $productos, string $categoriaFiltro): array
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
 * Función 4: Genera las tarjetas HTML de los productos recibidos.
 *
 * @param array $productos Productos que se mostrarán.
 * @return string Código HTML de las tarjetas.
 */
function renderizarCatalogoEdu(array $productos): string
{
    // Accede aquí a las variables globales definidas en config.inc.php
    global $alerta_stock_bajo, $descuento_global;
    $html = '';

    foreach ($productos as $item) {
        // Aplica la oferta flash por referencia si el producto está destacado
        aplicarOfertaFlashEdu($item, $descuento_global);
        $precioFinal = calcularPrecioFinalEdu($item['precio_base']);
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
            case 'Procesadores':
                $iconoCat = '🔲';
                break;
            case 'Placas Base':
                $iconoCat = '🔌';
                break;
            case 'Memorias RAM':
                $iconoCat = '🧠';
                break;
            case 'Tarjetas Gráficas':
                $iconoCat = '🎮';
                break;
            case 'Refrigeración':
                $iconoCat = '❄️';
                break;
            default:
                $iconoCat = '💾';
                break;
        }

        $claseDestacado = $item['destacado'] ? 'card-destacada' : '';
        $etiquetaOferta = $item['destacado'] ? '<span class="tag-oferta">OFERTA FLASH -5%</span>' : '';
        $actionUrl = htmlspecialchars($_SERVER['PHP_SELF']);
        $nombreProveedor = PROVEEDOR_EDU;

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
