<?php
/**
 * ELIMINAR PRÉSTAMO
 * Elimina un préstamo del sistema
 * Solo accesible para bibliotecarios
 */
require_once '../../config.php';

// Verificar que sea bibliotecario
requireRole('bibliotecario');

$conn = getDBConnection();

// Obtener ID del préstamo
$prestamo_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($prestamo_id === 0) {
    header("Location: ../../error.php?error=prestamo_no_encontrado");
    exit();
}

// Verificar que el préstamo existe y obtener datos
$stmt = $conn->prepare("SELECT libro_id, estado FROM prestamos WHERE id = ?");
$stmt->bind_param("i", $prestamo_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $stmt->close();
    $conn->close();
    header("Location: ../../error.php?error=prestamo_no_encontrado");
    exit();
}

$prestamo = $result->fetch_assoc();
$stmt->close();

// Iniciar transacción
$conn->begin_transaction();

try {
    // Si el préstamo está activo, devolver el stock al libro
    if ($prestamo['estado'] === 'activo' || $prestamo['estado'] === 'retrasado') {
        $stmt = $conn->prepare("UPDATE libros SET stock = stock + 1 WHERE id = ?");
        $stmt->bind_param("i", $prestamo['libro_id']);
        $stmt->execute();
        $stmt->close();
    }

    // Eliminar el préstamo
    $stmt = $conn->prepare("DELETE FROM prestamos WHERE id = ?");
    $stmt->bind_param("i", $prestamo_id);
    $stmt->execute();
    $stmt->close();

    // Confirmar transacción
    $conn->commit();
    $conn->close();

    // Redirigir con mensaje de éxito
    header("Location: read.php?mensaje=prestamo_eliminado");
    exit();
} catch (Exception $e) {
    // Revertir transacción en caso de error
    $conn->rollback();
    $conn->close();
    header("Location: ../../error.php?error=db_error");
    exit();
}
?>