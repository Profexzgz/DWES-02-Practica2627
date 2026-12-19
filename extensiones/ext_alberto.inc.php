<?php
/**
 * EXTENSIÓN DE CATÁLOGO PROPIA - PRÁCTICA DWES-02 (Campus Tech Store)
 * Autor: Alberto Erdociain
 * Módulo: 0613 - Desarrollo Web en Entorno Servidor (2º DAW)
 *
 * Ubicación obligatoria en el proyecto:
 * extensiones/ext_alberto.inc.php
 */

// 1. Constante identificativa del proveedor propio
define('PROVEEDOR_ALBERTO', 'TechAlberto Store - 2º DAW');

// 2. Registro automático del módulo en el array superglobal $GLOBALS
// Se utilizan las claves exactas ('autor', 'proveedor', 'fecha_actualizacion') que lee index.php
$GLOBALS['extensiones_cargadas'][] = [
    'autor'               => 'Alberto Erdociain',
    'proveedor'           => PROVEEDOR_ALBERTO,
    'fecha_actualizacion' => date('d/m/Y H:i'),
];
// 3. Array multidimensional asociativo con 4 productos propios.
// Incluye las 4 categorías del filtro GET de index.php y los 3 estados de stock (agotado, bajo y normal).
$catalogo_alberto = [
    [
        'id'          => 'ALB-01',
        'nombre'      => 'Mini PC Servidor ARM 8GB RAM',
        'categoria'   => 'Servidores',
        'precio_base' => 149.00,
        'stock'       => 2,      // Stock bajo (<= $alerta_stock_bajo) + destacado -> Oferta flash activa
        'destacado'   => true,
    ],
    [
        'id'          => 'ALB-02',
        'nombre'      => 'Router Wi-Fi 6 Dual Band Gigabit',
        'categoria'   => 'Redes',
        'precio_base' => 64.90,
        'stock'       => 11,     // En stock + destacado -> Oferta flash activa
        'destacado'   => true,
    ],
    [
        'id'          => 'ALB-03',
        'nombre'      => 'Guía Práctica de Seguridad en PHP',
        'categoria'   => 'Libros',
        'precio_base' => 29.50,
        'stock'       => 0,      // Agotado -> Botón deshabilitado y sin oferta flash
        'destacado'   => true,
    ],
    [
        'id'          => 'ALB-04',
        'nombre'      => 'Disco SSD Externo USB-C 2TB',
        'categoria'   => 'Almacenamiento',
        'precio_base' => 119.00,
        'stock'       => 9,      // En stock normal
        'destacado'   => false,
    ],
];
/**
 * Función 1: Calcula el precio final aplicando un descuento opcional (en formato decimal,
 * por ejemplo 0.05 = 5%) y la constante global IVA definida en config.inc.php.
 *
 * @param float $precioBase Precio base del producto sin impuestos.
 * @param float $descuento  Porcentaje de descuento opcional en decimal (por defecto 0).
 * @return float            Precio final con IVA redondeado a 2 decimales.
 */
function calcularPrecioFinalAlberto(float $precioBase, float $descuento = 0): float
{
    $precioConDescuento = $precioBase * (1 - $descuento);
    return round($precioConDescuento * (1 + IVA), 2);
}
/**
 * Función 2: Aplica una oferta flash modificando directamente el producto recibido
 * mediante paso por referencia (&), solo si está marcado como destacado y tiene stock.
 *
 * @param array $producto   Array asociativo del producto pasado por referencia.
 * @param float $porcentaje Porcentaje de descuento en decimal (ej. 0.05 para 5%).
 * @return void
 */
function aplicarOfertaFlashAlberto(array &$producto, float $porcentaje): void
{
    if (!empty($producto['destacado']) && $producto['stock'] > 0) {
        $producto['precio_base'] = round($producto['precio_base'] * (1 - $porcentaje), 2);
    }
}
/**
 * Función 3: Filtra el catálogo propio recorriendo el array mediante foreach
 * según la categoría seleccionada en $_GET (o devuelve todos si se selecciona TODAS).
 *
 * @param array  $productos       Array multidimensional del catálogo.
 * @param string $categoriaFiltro Categoría seleccionada por el usuario.
 * @return array                  Productos filtrados que coinciden con la categoría.
 */
function filtrarProductosAlberto(array $productos, string $categoriaFiltro = 'TODAS'): array
{
    if (empty($categoriaFiltro) || strtoupper(trim($categoriaFiltro)) === 'TODAS') {
        return $productos;
    }

    $resultado = [];
    foreach ($productos as $prod) {
        if (strcasecmp($prod['categoria'], trim($categoriaFiltro)) === 0) {
            $resultado[] = $prod;
        }
    }

    return $resultado;
}
/**
 * Función 4: Genera las tarjetas HTML de los productos accediendo a las variables globales
 * de config.inc.php, utilizando if/elseif/else, switch, sprintf y sintaxis HEREDOC.
 *
 * @param array $productos Lista de productos filtrados a mostrar.
 * @return string          Bloque HTML listo para renderizar en index.php.
 */
function renderizarCatalogoAlberto(array $productos): string
{
    // Acceso a las variables globales definidas en config.inc.php
    global $alerta_stock_bajo, $descuento_global;

    $html = '';
    $porcentajeTexto = (int) round($descuento_global * 100);

    foreach ($productos as $item) {
        // Aplica la oferta flash por referencia antes de calcular el precio con IVA
        $ofertaAplicada = (!empty($item['destacado']) && $item['stock'] > 0);
        aplicarOfertaFlashAlberto($item, $descuento_global);

        // Calcula y formatea el precio final con IVA usando sprintf
        $precioFinal = calcularPrecioFinalAlberto((float) $item['precio_base']);
        $precioFormateado = sprintf('%.2f %s', $precioFinal, MONEDA);

        // Etiquetado del estado del stock mediante if / elseif / else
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

        // Asignación de icono según la categoría mediante switch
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
            case 'Almacenamiento':
                $iconoCat = '💾';
                break;
            default:
                $iconoCat = '📦';
                break;
        }

        // Preparación de clases, etiquetas y valores escapados para salida segura en HTML
        $claseDestacado  = $ofertaAplicada ? 'card-destacada' : '';
        $etiquetaOferta  = $ofertaAplicada ? "<span class=\"tag-oferta\">OFERTA FLASH -{$porcentajeTexto}%</span>" : '';
        $actionUrl       = htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8');
        $nombreProveedor = htmlspecialchars(PROVEEDOR_ALBERTO, ENT_QUOTES, 'UTF-8');
        $idHtml          = htmlspecialchars($item['id'], ENT_QUOTES, 'UTF-8');
        $nombreHtml      = htmlspecialchars($item['nombre'], ENT_QUOTES, 'UTF-8');
        $categoriaHtml   = htmlspecialchars($item['categoria'], ENT_QUOTES, 'UTF-8');

        // Construcción de la tarjeta HTML mediante sintaxis HEREDOC
        $html .= <<<HTML
        <article class="card {$claseDestacado}">
            <div class="card-header">
                <span class="categoria">{$iconoCat} {$categoriaHtml}</span>
                {$etiquetaOferta}
            </div>
            <h3>{$nombreHtml}</h3>
            <p class="proveedor">Proveedor: <strong>{$nombreProveedor}</strong> ({$idHtml})</p>
            <div class="card-meta">
                {$badgeStock}
                <span class="precio">{$precioFormateado} <small>(IVA incl.)</small></span>
            </div>
            <form method="POST" action="{$actionUrl}" class="form-carrito">
                <input type="hidden" name="accion" value="agregar">
                <input type="hidden" name="prod_id" value="{$idHtml}">
                <input type="hidden" name="prod_nombre" value="{$nombreHtml}">
                <input type="hidden" name="prod_precio" value="{$precioFinal}">
                <button type="submit" {$botonDisabled}>Añadir al carrito</button>
            </form>
        </article>
HTML;
    }

    return $html;
}