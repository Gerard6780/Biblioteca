<?php
/**
 * ACTUALIZAR LIBRO
 * Formulario para editar libros existentes
 * Solo accesible para bibliotecarios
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

// Obtener categorías
$categorias = [];
$result = $conn->query("SELECT id, nombre FROM categorias ORDER BY nombre");
while ($row = $result->fetch_assoc()) {
    $categorias[] = $row;
}

// Obtener datos del libro
$stmt = $conn->prepare("SELECT * FROM libros WHERE id = ?");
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

$error = '';
$success = '';

// Procesar formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtener y sanitizar datos
    $titulo = sanitize($_POST['titulo']);
    $autor = sanitize($_POST['autor']);
    $isbn = sanitize($_POST['isbn']);
    $categoria_id = intval($_POST['categoria_id']);
    $stock = intval($_POST['stock']);
    $precio = floatval($_POST['precio']);
    $fecha_publicacion = sanitize($_POST['fecha_publicacion']);
    $estado = sanitize($_POST['estado']);
    
    // Validar campos obligatorios
    if (empty($titulo) || empty($autor) || empty($isbn) || empty($categoria_id)) {
        header("Location: ../../error.php?error=campos_vacios");
        exit();
    }
    
    // Validar stock
    if ($stock < 0) {
        header("Location: ../../error.php?error=stock_invalido");
        exit();
    }
    
    // Validar precio
    if ($precio < 0) {
        header("Location: ../../error.php?error=precio_invalido");
        exit();
    }
    
    // Verificar si el ISBN ya existe en otro libro
    $stmt = $conn->prepare("SELECT id FROM libros WHERE isbn = ? AND id != ?");
    $stmt->bind_param("si", $isbn, $libro_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $stmt->close();
        $conn->close();
        header("Location: ../../error.php?error=isbn_duplicado");
        exit();
    }
    $stmt->close();
    
    // Actualizar libro
    $stmt = $conn->prepare("UPDATE libros SET titulo = ?, autor = ?, isbn = ?, categoria_id = ?, stock = ?, precio = ?, fecha_publicacion = ?, estado = ? WHERE id = ?");
    $stmt->bind_param("sssiidssi", $titulo, $autor, $isbn, $categoria_id, $stock, $precio, $fecha_publicacion, $estado, $libro_id);
    
    if ($stmt->execute()) {
        $success = "Libro actualizado exitosamente. Redirigiendo...";
        $stmt->close();
        $conn->close();
        header("refresh:2;url=read.php");
    } else {
        $error = "Error al actualizar el libro: " . $conn->error;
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
    <title>Editar Libro - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="../../css/style.css">
</head>
<body>
    <?php include '../../header.php'; ?>
    
    <main class="main-content">
        <div class="container">
            <div class="page-header">
                <h1>✏️ Editar Libro</h1>
                <a href="read.php" class="btn btn-secondary">← Volver al listado</a>
            </div>
            
            <?php if (!empty($error)): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if (!empty($success)): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <div class="form-container">
                <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) . '?id=' . $libro_id; ?>" class="crud-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="titulo">Título: *</label>
                            <input type="text" id="titulo" name="titulo" required 
                                   value="<?php echo htmlspecialchars($libro['titulo']); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="autor">Autor: *</label>
                            <input type="text" id="autor" name="autor" required 
                                   value="<?php echo htmlspecialchars($libro['autor']); ?>">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="isbn">ISBN: *</label>
                            <input type="text" id="isbn" name="isbn" required 
                                   value="<?php echo htmlspecialchars($libro['isbn']); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="categoria_id">Categoría: *</label>
                            <select id="categoria_id" name="categoria_id" required>
                                <?php foreach ($categorias as $cat): ?>
                                    <option value="<?php echo $cat['id']; ?>"
                                            <?php echo ($libro['categoria_id'] == $cat['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($cat['nombre']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="stock">Stock:</label>
                            <input type="number" id="stock" name="stock" min="0" 
                                   value="<?php echo $libro['stock']; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="precio">Precio:</label>
                            <input type="number" id="precio" name="precio" min="0" step="0.01" 
                                   value="<?php echo $libro['precio']; ?>">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="fecha_publicacion">Fecha de Publicación:</label>
                            <input type="date" id="fecha_publicacion" name="fecha_publicacion"
                                   value="<?php echo $libro['fecha_publicacion']; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="estado">Estado:</label>
                            <select id="estado" name="estado">
                                <option value="disponible" <?php echo ($libro['estado'] === 'disponible') ? 'selected' : ''; ?>>
                                    Disponible
                                </option>
                                <option value="prestado" <?php echo ($libro['estado'] === 'prestado') ? 'selected' : ''; ?>>
                                    Prestado
                                </option>
                                <option value="mantenimiento" <?php echo ($libro['estado'] === 'mantenimiento') ? 'selected' : ''; ?>>
                                    Mantenimiento
                                </option>
                            </select>
                        </div>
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
