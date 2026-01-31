<?php
/**
 * ACTUALIZAR CATEGORÍA
 * Formulario para editar categorías existentes
 * Solo accesible para bibliotecarios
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

// Obtener datos de la categoría
$stmt = $conn->prepare("SELECT * FROM categorias WHERE id = ?");
$stmt->bind_param("i", $categoria_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $stmt->close();
    $conn->close();
    header("Location: ../../error.php?error=categoria_no_encontrada");
    exit();
}

$categoria = $result->fetch_assoc();
$stmt->close();

$error = '';
$success = '';

// Procesar formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = sanitize($_POST['nombre']);
    $descripcion = sanitize($_POST['descripcion']);

    if (empty($nombre)) {
        header("Location: ../../error.php?error=campos_vacios");
        exit();
    }

    $stmt = $conn->prepare("UPDATE categorias SET nombre = ?, descripcion = ? WHERE id = ?");
    $stmt->bind_param("ssi", $nombre, $descripcion, $categoria_id);

    if ($stmt->execute()) {
        $success = "Categoría actualizada exitosamente. Redirigiendo...";
        $stmt->close();
        $conn->close();
        header("refresh:2;url=read.php");
    } else {
        $error = "Error al actualizar la categoría: " . $conn->error;
        $stmt->close();
        $conn->close();
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Categoría -
        <?php echo APP_NAME; ?>
    </title>
    <link rel="stylesheet" href="../../css/style.css">
</head>

<body>
    <?php include '../../header.php'; ?>

    <main class="main-content">
        <div class="container">
            <div class="page-header">
                <h1>✏️ Editar Categoría</h1>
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
                <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) . '?id=' . $categoria_id; ?>" class="crud-form">
                    <div class="form-group">
                        <label for="nombre">Nombre: *</label>
                        <input type="text" id="nombre" name="nombre" required
                            value="<?php echo htmlspecialchars($categoria['nombre']); ?>">
                    </div>

                    <div class="form-group">
                        <label for="descripcion">Descripción:</label>
                        <textarea id="descripcion" name="descripcion"
                            rows="4"><?php echo htmlspecialchars($categoria['descripcion']); ?></textarea>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                        <a href="read.php" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </main>
</body>

</html>
<?php $conn->close(); ?>