<?php
/**
 * ELIMINAR CATEGORÍA
 * Elimina una categoría del sistema
 * Solo accesible para bibliotecarios
 * Verifica que no tenga libros asociados antes de eliminar
 */
require_once '../../config.php';

// Verificar que sea bibliotecario
requireRole('bibliotecario');

$conn = getDBConnection();

// Obtener ID de la categoría
$categoria_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($categoria_id === 0) {
    header("Location: ../../error.php?error=categoria_no_encontrada");
    exit();
}

// Verificar que la categoría existe
$stmt = $conn->prepare("SELECT nombre FROM categorias WHERE id = ?");
$stmt->bind_param("i", $categoria_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $stmt->close();
    $conn->close();
    header("Location: ../../error.php?error=categoria_no_encontrada");
    exit();
}

$stmt->close();

// Verificar si tiene libros asociados (restricción de integridad referencial)
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM libros WHERE categoria_id = ?");
$stmt->bind_param("i", $categoria_id);
$stmt->execute();
$result = $stmt->get_result();
$libros_asociados = $result->fetch_assoc()['total'];
$stmt->close();

if ($libros_asociados > 0) {
    $conn->close();
    header("Location: ../../error.php?error=categoria_con_libros");
    exit();
}

// Eliminar la categoría
$stmt = $conn->prepare("DELETE FROM categorias WHERE id = ?");
$stmt->bind_param("i", $categoria_id);

if ($stmt->execute()) {
    $stmt->close();
    $conn->close();
    header("Location: read.php?mensaje=categoria_eliminada");
    exit();
} else {
    $stmt->close();
    $conn->close();
    header("Location: ../../error.php?error=db_error");
    exit();
}
?>