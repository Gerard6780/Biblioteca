<?php
/**
 * CREAR PRÉSTAMO
 * Formulario para registrar nuevos préstamos
 * Solo accesible para bibliotecarios
 */
require_once '../../config.php';

// Verificar que sea bibliotecario
requireRole('bibliotecario');

$conn = getDBConnection();

// Obtener libros disponibles
$libros = [];
$result = $conn->query("SELECT id, titulo, autor, stock FROM libros WHERE stock > 0 ORDER BY titulo");
while ($row = $result->fetch_assoc()) {
    $libros[] = $row;
}

// Obtener usuarios (lectores)
$usuarios = [];
$result = $conn->query("SELECT id, nombre, email FROM usuarios ORDER BY nombre");
while ($row = $result->fetch_assoc()) {
    $usuarios[] = $row;
}

$error = '';
$success = '';

// Procesar formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtener y sanitizar datos
    $libro_id = intval($_POST['libro_id']);
    $usuario_id = intval($_POST['usuario_id']);
    $fecha_devolucion_prevista = sanitize($_POST['fecha_devolucion_prevista']);

    // Validar campos obligatorios
    if (empty($libro_id) || empty($usuario_id) || empty($fecha_devolucion_prevista)) {
        header("Location: ../../error.php?error=campos_vacios");
        exit();
    }

    // Verificar que el libro tenga stock disponible
    $stmt = $conn->prepare("SELECT stock FROM libros WHERE id = ?");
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

    if ($libro['stock'] <= 0) {
        $conn->close();
        header("Location: ../../error.php?error=stock_insuficiente");
        exit();
    }

    // Validar fecha de devolución (debe ser futura)
    if (strtotime($fecha_devolucion_prevista) < strtotime(date('Y-m-d'))) {
        header("Location: ../../error.php?error=fecha_invalida");
        exit();
    }

    // Iniciar transacción
    $conn->begin_transaction();

    try {
        // Insertar préstamo
        $stmt = $conn->prepare("INSERT INTO prestamos (libro_id, usuario_id, fecha_prestamo, fecha_devolucion_prevista, estado) VALUES (?, ?, NOW(), ?, 'activo')");
        $stmt->bind_param("iis", $libro_id, $usuario_id, $fecha_devolucion_prevista);
        $stmt->execute();
        $stmt->close();

        // Actualizar stock del libro (decrementar)
        $stmt = $conn->prepare("UPDATE libros SET stock = stock - 1 WHERE id = ?");
        $stmt->bind_param("i", $libro_id);
        $stmt->execute();
        $stmt->close();

        // Confirmar transacción
        $conn->commit();

        $success = "Préstamo registrado exitosamente. Redirigiendo...";
        header("refresh:2;url=read.php");
    } catch (Exception $e) {
        // Revertir transacción en caso de error
        $conn->rollback();
        $error = "Error al registrar el préstamo: " . $e->getMessage();
    }

    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Préstamo -
        <?php echo APP_NAME; ?>
    </title>
    <link rel="stylesheet" href="../../css/style.css">
</head>

<body>
    <?php include '../../header.php'; ?>

    <main class="main-content">
        <div class="container">
            <div class="page-header">
                <h1>➕ Registrar Nuevo Préstamo</h1>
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
                <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" class="crud-form">
                    <div class="form-group">
                        <label for="libro_id">Libro: *</label>
                        <select id="libro_id" name="libro_id" required>
                            <option value="">Seleccione un libro</option>
                            <?php foreach ($libros as $libro): ?>
                                <option value="<?php echo $libro['id']; ?>">
                                    <?php echo htmlspecialchars($libro['titulo']); ?>
                                    -
                                    <?php echo htmlspecialchars($libro['autor']); ?>
                                    (Stock:
                                    <?php echo $libro['stock']; ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small>Solo se muestran libros con stock disponible</small>
                    </div>

                    <div class="form-group">
                        <label for="usuario_id">Usuario: *</label>
                        <select id="usuario_id" name="usuario_id" required>
                            <option value="">Seleccione un usuario</option>
                            <?php foreach ($usuarios as $usuario): ?>
                                <option value="<?php echo $usuario['id']; ?>">
                                    <?php echo htmlspecialchars($usuario['nombre']); ?>
                                    (
                                    <?php echo htmlspecialchars($usuario['email']); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="fecha_devolucion_prevista">Fecha de Devolución Prevista: *</label>
                        <input type="date" id="fecha_devolucion_prevista" name="fecha_devolucion_prevista" required
                            min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>"
                            value="<?php echo date('Y-m-d', strtotime('+14 days')); ?>">
                        <small>Por defecto: 14 días desde hoy</small>
                    </div>

                    <div class="info-box">
                        <h3>ℹ️ Información</h3>
                        <ul>
                            <li>El préstamo se registrará con estado "activo"</li>
                            <li>El stock del libro se decrementará automáticamente</li>
                            <li>La fecha de préstamo será la fecha actual</li>
                        </ul>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Registrar Préstamo</button>
                        <a href="read.php" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </main>
</body>

</html>
<?php $conn->close(); ?>