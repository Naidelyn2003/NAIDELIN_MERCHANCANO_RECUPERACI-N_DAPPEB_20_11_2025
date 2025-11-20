<?php
/**
 * Configuración de conexión a la base de datos usando mysqli.
 */

// Constantes de conexión para entorno XAMPP/localhost
define('DB_SERVER', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'gestor_tareas');

/**
 * Inicializa y devuelve una instancia de mysqli.
 *
 * @return mysqli
 */
function conectarDB()
{
    $conexion = new mysqli(DB_SERVER, DB_USER, DB_PASS, DB_NAME);

    if ($conexion->connect_error) {
        die('Error de conexión: ' . $conexion->connect_error);
    }

    return $conexion;
}

