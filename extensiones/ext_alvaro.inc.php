<?php
/**
 * EXTENSIÓN DE CATÁLOGO - Álvaro Millanes Sabaté
 * Temática: material para montar un pequeño servidor en casa (homelab).
 *
 * Todas las constantes, variables y funciones llevan el sufijo "Alvaro"
 * para no colisionar con las extensiones del resto de la clase.
 */

// Constante identificativa del proveedor
define('PROVEEDOR_ALVARO', 'Millanes Homelab');

// Registro del módulo en el array global de extensiones cargadas
$GLOBALS['extensiones_cargadas'][] = [
    'autor' => 'Álvaro Millanes Sabaté',
    'proveedor' => PROVEEDOR_ALVARO,
    'fecha_actualizacion' => date('d/m/Y H:i')
];

// Catálogo propio: array multidimensional asociativo.
// Las categorías coinciden con las del desplegable de index.php para que el filtro las encuentre.
$catalogo_alvaro = [
    [
        'id' => 'ALV-01',
        'nombre' => 'Mini PC N100 16 GB para Proxmox',
        'categoria' => 'Servidores',
        'precio_base' => 189.00,
        'stock' => 3,
        'destacado' => true
    ],
    [
        'id' => 'ALV-02',
        'nombre' => 'Punto de acceso WiFi 6 PoE',
        'categoria' => 'Redes',
        'precio_base' => 94.50,
        'stock' => 8,
        'destacado' => false
    ],
    [
        'id' => 'ALV-03',
        'nombre' => 'Guía práctica de Docker y Linux',
        'categoria' => 'Libros',
        'precio_base' => 27.90,
        'stock' => 15,
        'destacado' => true
    ],
    [
        'id' => 'ALV-04',
        'nombre' => 'Disco duro NAS 4 TB 5400 rpm',
        'categoria' => 'Almacenamiento',
        'precio_base' => 109.00,
        'stock' => 0,
        'destacado' => true // Destacado pero agotado: no debe recibir la oferta flash
    ],
    [
        'id' => 'ALV-05',
        'nombre' => 'Caja NAS de 2 bahías',
        'categoria' => 'Almacenamiento',
        'precio_base' => 135.00,
        'stock' => 1,
        'destacado' => false
    ]
];

/**
 * Función 1: calcula el precio final con descuento e IVA.
 *
 * @param float $precioBase Precio sin IVA.
 * @param float $descuento  Descuento en tanto por uno (0.05 = 5 %). Opcional.
 * @return float Precio final redondeado a dos decimales.
 */
function calcularPrecioFinalAlvaro(float $precioBase, float $descuento = 0): float
{
    $precioConDescuento = $precioBase * (1 - $descuento);
    return round($precioConDescuento * (1 + IVA), 2);
}

/**
 * Indica si a un producto le corresponde la oferta flash: destacado y con stock.
 */
function tieneOfertaFlashAlvaro(array $producto): bool
{
    return $producto['destacado'] && $producto['stock'] > 0;
}

/**
 * Función 2: aplica la oferta flash sobre el propio producto.
 * El & hace que se modifique la variable original y no una copia,
 * por eso la función no necesita devolver nada (void).
 *
 * @param array $producto   Producto recibido por referencia.
 * @param float $porcentaje Rebaja en tanto por uno.
 */
function aplicarOfertaFlashAlvaro(array &$producto, float $porcentaje): void
{
    if (tieneOfertaFlashAlvaro($producto)) {
        $producto['precio_base'] = round($producto['precio_base'] * (1 - $porcentaje), 2);
    }
}

/**
 * Función 3: devuelve solo los productos de la categoría indicada.
 * Con 'TODAS' o una cadena vacía devuelve el catálogo completo.
 */
function filtrarProductosAlvaro(array $productos, string $categoriaFiltro): array
{
    if ($categoriaFiltro === '' || $categoriaFiltro === 'TODAS') {
        return $productos;
    }

    $resultado = [];
    foreach ($productos as $producto) {
        // strcasecmp devuelve 0 si son iguales, sin distinguir mayúsculas de minúsculas
        if (strcasecmp($producto['categoria'], $categoriaFiltro) === 0) {
            $resultado[] = $producto;
        }
    }
    return $resultado;
}

/**
 * Función 4: genera el HTML de las tarjetas de producto.
 *
 * @param array  $productos       Productos que se van a mostrar.
 * @param string $categoriaFiltro Categoría por la que filtrar. Opcional.
 * @return string HTML de todas las tarjetas.
 */
function renderizarCatalogoAlvaro(array $productos, string $categoriaFiltro = ''): string
{
    // Variables definidas en config.inc.php: sin global no existirían aquí dentro
    global $alerta_stock_bajo, $descuento_global;

    $html = '';
    $actionUrl = htmlspecialchars($_SERVER['PHP_SELF']);
    $proveedor = PROVEEDOR_ALVARO; // HEREDOC no interpola constantes, sí variables
    $porcentajeOferta = round($descuento_global * 100);

    foreach (filtrarProductosAlvaro($productos, $categoriaFiltro) as $producto) {
        // Modifica $producto directamente (paso por referencia)
        aplicarOfertaFlashAlvaro($producto, $descuento_global);
        $precioFinal = calcularPrecioFinalAlvaro($producto['precio_base']);
        $precioFormateado = sprintf('%.2f %s', $precioFinal, MONEDA);

        // Estado del stock
        if ($producto['stock'] <= 0) {
            $badgeStock = '<span class="badge badge-agotado">Agotado</span>';
            $botonDisabled = 'disabled';
        } elseif ($producto['stock'] <= $alerta_stock_bajo) {
            $badgeStock = "<span class=\"badge badge-bajo\">Últimas unidades ({$producto['stock']})</span>";
            $botonDisabled = '';
        } else {
            $badgeStock = "<span class=\"badge badge-ok\">En stock ({$producto['stock']})</span>";
            $botonDisabled = '';
        }

        // Icono según la categoría
        switch ($producto['categoria']) {
            case 'Servidores':
                $icono = '🖥️';
                break;
            case 'Redes':
                $icono = '📡';
                break;
            case 'Libros':
                $icono = '📘';
                break;
            case 'Almacenamiento':
                $icono = '💽';
                break;
            default:
                $icono = '📦';
                break;
        }

        // La etiqueta solo aparece si la rebaja se ha aplicado de verdad
        if (tieneOfertaFlashAlvaro($producto)) {
            $claseDestacada = 'card-destacada';
            $etiquetaOferta = "<span class=\"tag-oferta\">OFERTA FLASH -{$porcentajeOferta}%</span>";
        } else {
            $claseDestacada = '';
            $etiquetaOferta = '';
        }

        // Textos escapados antes de insertarlos en el HTML
        $id = htmlspecialchars($producto['id']);
        $nombre = htmlspecialchars($producto['nombre']);
        $categoria = htmlspecialchars($producto['categoria']);

        $html .= <<<HTML
        <article class="card {$claseDestacada}">
            <div class="card-header">
                <span class="categoria">{$icono} {$categoria}</span>
                {$etiquetaOferta}
            </div>
            <h3>{$nombre}</h3>
            <p class="proveedor">Proveedor: <strong>{$proveedor}</strong></p>
            <div class="card-meta">
                {$badgeStock}
                <span class="precio">{$precioFormateado} <small>(IVA incl.)</small></span>
            </div>
            <form method="POST" action="{$actionUrl}" class="form-carrito">
                <input type="hidden" name="accion" value="agregar">
                <input type="hidden" name="prod_id" value="{$id}">
                <input type="hidden" name="prod_nombre" value="{$nombre}">
                <input type="hidden" name="prod_precio" value="{$precioFinal}">
                <button type="submit" {$botonDisabled}>Añadir al carrito</button>
            </form>
        </article>

HTML;
    }

    return $html;
}
