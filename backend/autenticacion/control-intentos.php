<?php

function cuentaBloqueada(PDO $pdo, string $correo): bool
{
    $consulta = $pdo->prepare(
        "SELECT COUNT(*) FROM intentos_login
         WHERE correo = ?
         AND bloqueado_hasta > NOW()"
    );

    $consulta->execute([$correo]);

    return (int) $consulta->fetchColumn() > 0;
}

function registrarIntento(PDO $pdo, string $correo): void
{
    $consulta = $pdo->prepare(
        "INSERT INTO intentos_login
         (correo, intentos, bloqueado_hasta)
         VALUES (?, 1, NULL)
         ON DUPLICATE KEY UPDATE
         intentos = IF(
             bloqueado_hasta IS NOT NULL
             AND bloqueado_hasta <= NOW(),
             1,
             intentos + 1
         ),
         bloqueado_hasta = CASE
             WHEN bloqueado_hasta > NOW()
             THEN bloqueado_hasta
             WHEN intentos >= 5
             THEN DATE_ADD(NOW(), INTERVAL 5 MINUTE)
             ELSE NULL
         END"
    );

    $consulta->execute([$correo]);
}

function limpiarIntentos(PDO $pdo, string $correo): void
{
    $consulta = $pdo->prepare(
        "DELETE FROM intentos_login WHERE correo = ?"
    );

    $consulta->execute([$correo]);
}