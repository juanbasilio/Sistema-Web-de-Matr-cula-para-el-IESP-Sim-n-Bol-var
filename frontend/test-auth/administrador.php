<?php

require_once __DIR__ .
    '/../../backend/autenticacion/verificar-sesion.php';

verificarRol(['Administrador']);

echo '<h1>Acceso autorizado</h1>';
echo '<p>Panel exclusivo del administrador.</p>';
echo '<p>Validacion de permisos exitosa.</p>';
echo '<a href="panel.php">Regresar</a>';