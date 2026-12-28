<?php

require_once 'config.inc.php';
require_once 'extensiones/ext_cgq.inc.php';

$producto_prueba = [
    'precio_base' => 100,
    'destacado' => true,
    'stock' => 5
];

echo "Precio inicial: " . $producto_prueba['precio_base'] . " €<br>";

aplicarOfertaFlashCgq($producto_prueba, 0.20);

echo "Precio modificado: " . $producto_prueba['precio_base'] . " €";