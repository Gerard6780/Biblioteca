<?php
/**
 * CONFIGURACIÓN DE BASE DE DATOS
 * Archivo de configuración central para la conexión a MySQL
 */

// Establecer encabezado de codificación para asegurar UTF-8
header('Content-Type: text/html; charset=utf-8');

// Configuración de la base de datos
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'biblioteca');

// Configuración de la aplicación
define('APP_NAME', 'Sistema de Gestión de Biblioteca');
define('APP_VERSION', '1.0');

/**
 * Función para obtener conexión a la base de datos
 * @return mysqli|false Objeto de conexión o false en caso de error
 */
function getDBConnection()
{
    // Crear conexión
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

    // Verificar conexión
    if ($conn->connect_error) {
        die("Error de conexión: " . $conn->connect_error);
    }

    // Establecer charset UTF-8
    $conn->set_charset("utf8mb4");

    return $conn;
}

/**
 * Función para verificar si el usuario está autenticado
 * @return bool True si está autenticado, false en caso contrario
 */
function isLoggedIn()
{
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Función para verificar si el usuario tiene un rol específico
 * @param string $rol Rol a verificar ('bibliotecario' o 'lector')
 * @return bool True si tiene el rol, false en caso contrario
 */
function hasRole($rol)
{
    return isset($_SESSION['rol']) && $_SESSION['rol'] === $rol;
}

/**
 * Función para redirigir si no está autenticado
 */
function requireLogin()
{
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit();
    }
}

/**
 * Función para redirigir si no tiene el rol requerido
 * @param string $rol Rol requerido
 */
function requireRole($rol)
{
    requireLogin();
    if (!hasRole($rol)) {
        header("Location: error.php?error=permisos");
        exit();
    }
}

/**
 * Función para sanitizar entrada de usuario
 * @param string $data Datos a sanitizar
 * @return string Datos sanitizados
 */
function sanitize($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

/**
 * Función para validar email
 * @param string $email Email a validar
 * @return bool True si es válido, false en caso contrario
 */
function isValidEmail($email)
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// Iniciar sesión si no está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>