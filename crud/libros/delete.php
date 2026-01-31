<?php
/**
 * ELIMINAR LIBRO
 * Elimina un libro del catálogo
 * Solo accesible para bibliotecarios
 * Verifica que no tenga préstamos activos antes de eliminar
 */
require_once '../../config.php';

// Verificar que sea bibliotecario
requireRole('bibliotecario');

$conn = getDBConnection();

// Obtener ID del libro
$libro_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($libro_id === 0) {
    header("Location: ../../error.php?error=libro_no_encontrado");
    exit();
}

// Verificar que el libro existe
$stmt = $conn->prepare("SELECT titulo FROM libros WHERE id = ?");
$stmt->bind_param("i", $libro_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $stmt->close();
    $conn->close();
    header("Location: ../../error.php?error=libro_no_encontrado");
    exit();
}

$libro = $result->fetch_assoc();
$stmt->close();

// Verificar si tiene préstamos activos (restricción de integridad referencial)
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM prestamos WHERE libro_id = ? AND estado = 'activo'");
$stmt->bind_param("i", $libro_id);
$stmt->execute();
$result = $stmt->get_result();
$prestamos_activos = $result->fetch_assoc()['total'];
$stmt->close();

if ($prestamos_activos > 0) {
    $conn->close();
    header("Location: ../../error.php?error=libro_con_prestamos");
    exit();
}

// Eliminar el libro
$stmt = $conn->prepare("DELETE FROM libros WHERE id = ?");
$stmt->bind_param("i", $libro_id);

if ($stmt->execute()) {
    $stmt->close();
    $conn->close();
    // Redirigir con mensaje de éxito
    header("Location: read.php?mensaje=libro_eliminado");
    exit();
} else {
    $error = $conn->error;
    $stmt->close();
    $conn->close();
    header("Location: ../../error.php?error=db_error");
    exit();
}
?>