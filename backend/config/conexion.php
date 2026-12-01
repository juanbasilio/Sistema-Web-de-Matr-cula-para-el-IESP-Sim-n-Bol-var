
<?php

$archivoConfig = __DIR__ . '/config.local.php';

if (!is_file($archivoConfig)) {
    http_response_code(500);
    exit('Falta configurar la base de datos.');
}

$config = require $archivoConfig;

try {

    $pdo = new PDO(
        "mysql:host={$config['host']};" .
            "port={$config['puerto']};" .
            "dbname={$config['base_datos']};charset=utf8mb4",
        $config['usuario'],
        $config['contrasena']
    );

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    $pdo->setAttribute(
        PDO::ATTR_DEFAULT_FETCH_MODE,
        PDO::FETCH_ASSOC
    );

    $pdo->setAttribute(
        PDO::ATTR_EMULATE_PREPARES,
        false
    );
} catch (PDOException $e) {

    error_log($e->getMessage());

    http_response_code(500);

    exit('Error: ' . htmlspecialchars($e->getMessage()));
}
