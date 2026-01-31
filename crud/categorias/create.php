<?php
/**
 * CREAR CATEGORÍA
 * Formulario para agregar nuevas categorías
 * Solo accesible para bibliotecarios
 */
require_once '../../config.php';

// Verificar que sea bibliotecario
requireRole('bibliotecario');

$error = '';
$success = '';

// Procesar formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conn = getDBConnection();

    // Obtener y sanitizar datos
    $nombre = sanitize($_POST['nombre']);
    $descripcion = sanitize($_POST['descripcion']);

    // Validar campos obligatorios
    if (empty($nombre)) {
        header("Location: ../../error.php?error=campos_vacios");
        exit();
    }

    // Insertar categoría
    $stmt = $conn->prepare("INSERT INTO categorias (nombre, descripcion) VALUES (?, ?)");
    $stmt->bind_param("ss", $nombre, $descripcion);

    if ($stmt->execute()) {
        $success = "Categoría creada exitosamente. Redirigiendo...";
        $stmt->close();
        $conn->close();
        header("refresh:2;url=read.php");
    } else {
        $error = "Error al crear la categoría: " . $conn->error;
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
    <title>Crear Categoría -
        <?php echo APP_NAME; ?>
    </title>
    <link rel="stylesheet" href="../../css/style.css">
</head>

<body>
    <?php include '../../header.php'; ?>

    <main class="main-content">
        <div class="container">
            <div class="page-header">
                <h1>➕ Crear Nueva Categoría</h1>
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
                        <label for="nombre">Nombre: *</label>
                        <input type="text" id="nombre" name="nombre" required placeholder="Ej: Ciencia Ficción">
                    </div>

                    <div class="form-group">
                        <label for="descripcion">Descripción:</label>
                        <textarea id="descripcion" name="descripcion" rows="4"
                            placeholder="Descripción de la categoría..."></textarea>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Crear Categoría</button>
                        <a href="read.php" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </main>
</body>

</html>