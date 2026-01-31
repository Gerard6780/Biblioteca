<?php
/**
 * ACTUALIZAR PRÉSTAMO
 * Marca un préstamo como devuelto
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

// Obtener datos del préstamo
$stmt = $conn->prepare("
    SELECT p.*, l.titulo, l.autor, u.nombre as usuario_nombre 
    FROM prestamos p 
    INNER JOIN libros l ON p.libro_id = l.id 
    INNER JOIN usuarios u ON p.usuario_id = u.id 
    WHERE p.id = ?
");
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

$error = '';
$success = '';

// Procesar formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $accion = sanitize($_POST['accion']);

    if ($accion === 'devolver') {
        // Iniciar transacción
        $conn->begin_transaction();

        try {
            // Actualizar préstamo a devuelto
            $stmt = $conn->prepare("UPDATE prestamos SET estado = 'devuelto', fecha_devolucion_real = NOW() WHERE id = ?");
            $stmt->bind_param("i", $prestamo_id);
            $stmt->execute();
            $stmt->close();

            // Incrementar stock del libro
            $stmt = $conn->prepare("UPDATE libros SET stock = stock + 1 WHERE id = ?");
            $stmt->bind_param("i", $prestamo['libro_id']);
            $stmt->execute();
            $stmt->close();

            // Confirmar transacción
            $conn->commit();

            $success = "Préstamo marcado como devuelto. Redirigiendo...";
            header("refresh:2;url=read.php");
        } catch (Exception $e) {
            // Revertir transacción en caso de error
            $conn->rollback();
            $error = "Error al actualizar el préstamo: " . $e->getMessage();
        }
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actualizar Préstamo -
        <?php echo APP_NAME; ?>
    </title>
    <link rel="stylesheet" href="../../css/style.css">
</head>

<body>
    <?php include '../../header.php'; ?>

    <main class="main-content">
        <div class="container">
            <div class="page-header">
                <h1>✏️ Actualizar Préstamo</h1>
                <a href="read.php" class="btn btn-secondary">← Volver al listado</a>
            </div>

            <?php if (!empty($error)): ?>
                <div class="alert alert-error">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($success)): ?>
                <div class="alert alert-success">
                    <?php echo $success; ?>
                </div>
            <?php endif; ?>

            <div class="form-container">
                <div class="info-card">
                    <h2>Información del Préstamo</h2>
                    <div class="info-grid">
                        <div class="info-item">
                            <strong>Libro:</strong>
                            <p>
                                <?php echo htmlspecialchars($prestamo['titulo']); ?>
                            </p>
                            <small>
                                <?php echo htmlspecialchars($prestamo['autor']); ?>
                            </small>
                        </div>

                        <div class="info-item">
                            <strong>Usuario:</strong>
                            <p>
                                <?php echo htmlspecialchars($prestamo['usuario_nombre']); ?>
                            </p>
                        </div>

                        <div class="info-item">
                            <strong>Fecha de Préstamo:</strong>
                            <p>
                                <?php echo date('d/m/Y H:i', strtotime($prestamo['fecha_prestamo'])); ?>
                            </p>
                        </div>

                        <div class="info-item">
                            <strong>Devolución Prevista:</strong>
                            <p>
                                <?php echo date('d/m/Y', strtotime($prestamo['fecha_devolucion_prevista'])); ?>
                            </p>
                        </div>

                        <div class="info-item">
                            <strong>Estado Actual:</strong>
                            <p>
                                <span class="badge badge-<?php echo $prestamo['estado']; ?>">
                                    <?php echo ucfirst($prestamo['estado']); ?>
                                </span>
                            </p>
                        </div>

                        <?php if ($prestamo['fecha_devolucion_real']): ?>
                            <div class="info-item">
                                <strong>Fecha de Devolución Real:</strong>
                                <p>
                                    <?php echo date('d/m/Y H:i', strtotime($prestamo['fecha_devolucion_real'])); ?>
                                </p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if ($prestamo['estado'] === 'activo' || $prestamo['estado'] === 'retrasado'): ?>
                    <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) . '?id=' . $prestamo_id; ?>" class="crud-form">
                        <input type="hidden" name="accion" value="devolver">

                        <div class="warning-box">
                            <h3>⚠️ Marcar como Devuelto</h3>
                            <p>Al marcar este préstamo como devuelto:</p>
                            <ul>
                                <li>Se registrará la fecha y hora actual como fecha de devolución</li>
                                <li>El estado cambiará a "devuelto"</li>
                                <li>El stock del libro se incrementará en 1</li>
                            </ul>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn btn-success">✓ Marcar como Devuelto</button>
                            <a href="read.php" class="btn btn-secondary">Cancelar</a>
                        </div>
                    </form>
                <?php else: ?>
                    <div class="info-box">
                        <p>Este préstamo ya ha sido devuelto y no puede ser modificado.</p>
                        <a href="read.php" class="btn btn-primary">Volver al listado</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
</body>

</html>