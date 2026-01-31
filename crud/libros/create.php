<?php
/**
 * CREAR LIBRO
 * Formulario para agregar nuevos libros al catálogo
 * Solo accesible para bibliotecarios
 */
require_once '../../config.php';

// Verificar que sea bibliotecario
requireRole('bibliotecario');

$conn = getDBConnection();

// Obtener categorías para el select
$categorias = [];
$result = $conn->query("SELECT id, nombre FROM categorias ORDER BY nombre");
while ($row = $result->fetch_assoc()) {
    $categorias[] = $row;
}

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
    
    // Verificar si el ISBN ya existe
    $stmt = $conn->prepare("SELECT id FROM libros WHERE isbn = ?");
    $stmt->bind_param("s", $isbn);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $stmt->close();
        $conn->close();
        header("Location: ../../error.php?error=isbn_duplicado");
        exit();
    }
    $stmt->close();
    
    // Insertar libro
    $stmt = $conn->prepare("INSERT INTO libros (titulo, autor, isbn, categoria_id, stock, precio, fecha_publicacion, estado) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssiidss", $titulo, $autor, $isbn, $categoria_id, $stock, $precio, $fecha_publicacion, $estado);
    
    if ($stmt->execute()) {
        $success = "Libro creado exitosamente. Redirigiendo...";
        $stmt->close();
        $conn->close();
        header("refresh:2;url=read.php");
    } else {
        $error = "Error al crear el libro: " . $conn->error;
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
    <title>Crear Libro - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="../../css/style.css">
</head>
<body>
    <?php include '../../header.php'; ?>
    
    <main class="main-content">
        <div class="container">
            <div class="page-header">
                <h1>➕ Crear Nuevo Libro</h1>
                <a href="read.php" class="btn btn-secondary">← Volver al listado</a>
            </div>
            
            <?php if (!empty($error)): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if (!empty($success)): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <div class="form-container">
                <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" class="crud-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="titulo">Título: *</label>
                            <input type="text" id="titulo" name="titulo" required 
                                   placeholder="Ej: Cien años de soledad"
                                   value="<?php echo isset($titulo) ? htmlspecialchars($titulo) : ''; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="autor">Autor: *</label>
                            <input type="text" id="autor" name="autor" required 
                                   placeholder="Ej: Gabriel García Márquez"
                                   value="<?php echo isset($autor) ? htmlspecialchars($autor) : ''; ?>">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="isbn">ISBN: *</label>
                            <input type="text" id="isbn" name="isbn" required 
                                   placeholder="Ej: 978-0307474728"
                                   value="<?php echo isset($isbn) ? htmlspecialchars($isbn) : ''; ?>">
                            <small>Debe ser único en el sistema</small>
                        </div>
                        
                        <div class="form-group">
                            <label for="categoria_id">Categoría: *</label>
                            <select id="categoria_id" name="categoria_id" required>
                                <option value="">Seleccione una categoría</option>
                                <?php foreach ($categorias as $cat): ?>
                                    <option value="<?php echo $cat['id']; ?>"
                                            <?php echo (isset($categoria_id) && $categoria_id == $cat['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($cat['nombre']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="stock">Stock:</label>
                            <input type="number" id="stock" name="stock" min="0" value="0"
                                   value="<?php echo isset($stock) ? $stock : '0'; ?>">
                            <small>Cantidad de ejemplares disponibles</small>
                        </div>
                        
                        <div class="form-group">
                            <label for="precio">Precio:</label>
                            <input type="number" id="precio" name="precio" min="0" step="0.01" value="0.00"
                                   value="<?php echo isset($precio) ? $precio : '0.00'; ?>">
                            <small>Precio en dólares</small>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="fecha_publicacion">Fecha de Publicación:</label>
                            <input type="date" id="fecha_publicacion" name="fecha_publicacion"
                                   value="<?php echo isset($fecha_publicacion) ? $fecha_publicacion : ''; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="estado">Estado:</label>
                            <select id="estado" name="estado">
                                <option value="disponible" <?php echo (isset($estado) && $estado === 'disponible') ? 'selected' : ''; ?>>
                                    Disponible
                                </option>
                                <option value="prestado" <?php echo (isset($estado) && $estado === 'prestado') ? 'selected' : ''; ?>>
                                    Prestado
                                </option>
                                <option value="mantenimiento" <?php echo (isset($estado) && $estado === 'mantenimiento') ? 'selected' : ''; ?>>
                                    Mantenimiento
                                </option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Crear Libro</button>
                        <a href="read.php" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </main>
</body>
</html>
<?php $conn->close(); ?>
