<?php
/**
 * LISTAR LIBROS
 * Muestra todos los libros con búsqueda y ordenación
 * Accesible para todos los usuarios autenticados
 */
require_once '../../config.php';

// Verificar autenticación
requireLogin();

$conn = getDBConnection();

// Parámetros de búsqueda y ordenación
$busqueda = isset($_GET['busqueda']) ? sanitize($_GET['busqueda']) : '';
$orden = isset($_GET['orden']) ? sanitize($_GET['orden']) : 'titulo';
$categoria_filtro = isset($_GET['categoria']) ? intval($_GET['categoria']) : 0;

// Obtener categorías para el filtro
$categorias = [];
$result = $conn->query("SELECT id, nombre FROM categorias ORDER BY nombre");
while ($row = $result->fetch_assoc()) {
    $categorias[] = $row;
}

// Construir consulta con búsqueda y ordenación
$query = "SELECT l.*, c.nombre as categoria_nombre 
          FROM libros l 
          INNER JOIN categorias c ON l.categoria_id = c.id 
          WHERE 1=1";

// Aplicar búsqueda
if (!empty($busqueda)) {
    $busqueda_param = "%$busqueda%";
    $query .= " AND (l.titulo LIKE ? OR l.autor LIKE ? OR l.isbn LIKE ?)";
}

// Aplicar filtro de categoría
if ($categoria_filtro > 0) {
    $query .= " AND l.categoria_id = ?";
}

// Aplicar ordenación
switch ($orden) {
    case 'autor':
        $query .= " ORDER BY l.autor ASC";
        break;
    case 'fecha':
        $query .= " ORDER BY l.fecha_publicacion DESC";
        break;
    case 'precio':
        $query .= " ORDER BY l.precio DESC";
        break;
    case 'stock':
        $query .= " ORDER BY l.stock DESC";
        break;
    default:
        $query .= " ORDER BY l.titulo ASC";
}

// Preparar y ejecutar consulta
$stmt = $conn->prepare($query);

if (!empty($busqueda) && $categoria_filtro > 0) {
    $stmt->bind_param("sssi", $busqueda_param, $busqueda_param, $busqueda_param, $categoria_filtro);
} elseif (!empty($busqueda)) {
    $stmt->bind_param("sss", $busqueda_param, $busqueda_param, $busqueda_param);
} elseif ($categoria_filtro > 0) {
    $stmt->bind_param("i", $categoria_filtro);
}

$stmt->execute();
$result = $stmt->get_result();

$libros = [];
while ($row = $result->fetch_assoc()) {
    $libros[] = $row;
}

$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo de Libros -
        <?php echo APP_NAME; ?>
    </title>
    <link rel="stylesheet" href="../../css/style.css">
</head>

<body>
    <?php include '../../header.php'; ?>

    <main class="main-content">
        <div class="container">
            <div class="page-header">
                <h1>📚 Catálogo de Libros</h1>
                <?php if (hasRole('bibliotecario')): ?>
                    <a href="create.php" class="btn btn-primary">➕ Agregar Libro</a>
                <?php endif; ?>
            </div>

            <!-- Formulario de búsqueda y filtros -->
            <div class="search-container">
                <form method="GET" action="" class="search-form">
                    <div class="search-row">
                        <div class="search-group">
                            <input type="text" name="busqueda" placeholder="Buscar por título, autor o ISBN..."
                                value="<?php echo htmlspecialchars($busqueda); ?>" class="search-input">
                        </div>

                        <div class="search-group">
                            <select name="categoria" class="search-select">
                                <option value="0">Todas las categorías</option>
                                <?php foreach ($categorias as $cat): ?>
                                    <option value="<?php echo $cat['id']; ?>" <?php echo ($categoria_filtro == $cat['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($cat['nombre']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="search-group">
                            <select name="orden" class="search-select">
                                <option value="titulo" <?php echo ($orden === 'titulo') ? 'selected' : ''; ?>>
                                    Ordenar por Título
                                </option>
                                <option value="autor" <?php echo ($orden === 'autor') ? 'selected' : ''; ?>>
                                    Ordenar por Autor
                                </option>
                                <option value="fecha" <?php echo ($orden === 'fecha') ? 'selected' : ''; ?>>
                                    Ordenar por Fecha
                                </option>
                                <option value="precio" <?php echo ($orden === 'precio') ? 'selected' : ''; ?>>
                                    Ordenar por Precio
                                </option>
                                <option value="stock" <?php echo ($orden === 'stock') ? 'selected' : ''; ?>>
                                    Ordenar por Stock
                                </option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary">🔍 Buscar</button>
                        <a href="read.php" class="btn btn-secondary">Limpiar</a>
                    </div>
                </form>
            </div>

            <!-- Resultados -->
            <div class="results-info">
                <p>Se encontraron <strong>
                        <?php echo count($libros); ?>
                    </strong> libro(s)</p>
            </div>

            <?php if (count($libros) > 0): ?>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Título</th>
                                <th>Autor</th>
                                <th>ISBN</th>
                                <th>Categoría</th>
                                <th>Stock</th>
                                <th>Precio</th>
                                <th>Fecha Pub.</th>
                                <th>Estado</th>
                                <?php if (hasRole('bibliotecario')): ?>
                                    <th>Acciones</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($libros as $libro): ?>
                                <tr>
                                    <td><strong>
                                            <?php echo htmlspecialchars($libro['titulo']); ?>
                                        </strong></td>
                                    <td>
                                        <?php echo htmlspecialchars($libro['autor']); ?>
                                    </td>
                                    <td>
                                        <?php echo htmlspecialchars($libro['isbn']); ?>
                                    </td>
                                    <td>
                                        <span class="badge badge-category">
                                            <?php echo htmlspecialchars($libro['categoria_nombre']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="<?php echo $libro['stock'] > 0 ? 'text-success' : 'text-danger'; ?>">
                                            <?php echo $libro['stock']; ?>
                                        </span>
                                    </td>
                                    <td>$
                                        <?php echo number_format($libro['precio'], 2); ?>
                                    </td>
                                    <td>
                                        <?php echo $libro['fecha_publicacion'] ? date('d/m/Y', strtotime($libro['fecha_publicacion'])) : 'N/A'; ?>
                                    </td>
                                    <td>
                                        <span class="badge badge-<?php echo $libro['estado']; ?>">
                                            <?php echo ucfirst($libro['estado']); ?>
                                        </span>
                                    </td>
                                    <?php if (hasRole('bibliotecario')): ?>
                                        <td class="actions-cell">
                                            <a href="update.php?id=<?php echo $libro['id']; ?>" class="btn btn-sm btn-warning"
                                                title="Editar">✏️</a>
                                            <a href="delete.php?id=<?php echo $libro['id']; ?>" class="btn btn-sm btn-danger"
                                                title="Eliminar"
                                                onclick="return confirm('¿Está seguro de eliminar este libro?')">🗑️</a>
                                        </td>
                                    <?php endif; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <p>📭 No se encontraron libros con los criterios especificados.</p>
                    <?php if (hasRole('bibliotecario')): ?>
                        <a href="create.php" class="btn btn-primary">Agregar primer libro</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>
</body>

</html>