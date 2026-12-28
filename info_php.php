<?php

echo '<h1>Configuración PHP</h1>';

echo '<p><strong>Versión PHP:</strong> '
    . PHP_VERSION . '</p>';

echo '<p><strong>Archivo php.ini:</strong> '
    . php_ini_loaded_file() . '</p>';

echo '<p><strong>error_reporting:</strong> '
    . ini_get('error_reporting') . '</p>';

echo '<p><strong>display_errors:</strong> '
    . ini_get('display_errors') . '</p>';

echo '<p><strong>date.timezone:</strong> '
    . ini_get('date.timezone') . '</p>';

echo '<p><strong>Zona horaria efectiva:</strong> '
    . date_default_timezone_get() . '</p>';