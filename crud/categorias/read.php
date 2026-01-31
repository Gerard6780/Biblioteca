<?php
/**
 * LISTAR CATEGORÍAS
 * Muestra todas las categorías
 * Solo accesible para bibliotecarios
 */
require_once '../../config.php';

// Verificar que sea bibliotecario
requireRole('bibliotecario');

$conn = getDBConnection();

// Obtener todas las categorías con conteo de libros
$query = "SELECT c.*, COUNT(l.id) as total_libros 
          FROM categorias c 
          LEFT JOIN libros l ON c.id = l.categoria_id 
          GROUP BY c.id 
          ORDER BY c.nombre";

$result = $conn->query($query);

$categorias = [];
while ($row = $result->fetch_assoc()) {
    $categorias[] = $row;
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categorías -
        <?php echo APP_NAME; ?>
    </title>
    <link rel="stylesheet" href="../../css/style.css">
</head>

<body>
    <?php include '../../header.php'; ?>

    <main class="main-content">
        <div class="container">
            <div class="page-header">
                <h1>📂 Gestión de Categorías</h1>
                <a href="create.php" class="btn btn-primary">➕ Nueva Categoría</a>
            </div>

            <?php if (count($categorias) > 0): ?>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Descripción</th>
                                <th>Total Libros</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($categorias as $categoria): ?>
                                <tr>
                                    <td>
                                        <?php echo $categoria['id']; ?>
                                    </td>
                                    <td><strong>
                                            <?php echo htmlspecialchars($categoria['nombre']); ?>
                                        </strong></td>
                                    <td>
                                        <?php echo htmlspecialchars($categoria['descripcion']); ?>
                                    </td>
                                    <td>
                                        <span class="badge badge-info">
                                            <?php echo $categoria['total_libros']; ?> libro(s)
                                        </span>
                                    </td>
                                    <td class="actions-cell">
                                        <a href="update.php?id=<?php echo $categoria['id']; ?>" class="btn btn-sm btn-warning"
                                            title="Editar">✏️</a>
                                        <?php if ($categoria['total_libros'] == 0): ?>
                                            <a href="delete.php?id=<?php echo $categoria['id']; ?>" class="btn btn-sm btn-danger"
                                                title="Eliminar"
                                                onclick="return confirm('¿Está seguro de eliminar esta categoría?')">🗑️</a>
                                        <?php else: ?>
                                            <button class="btn btn-sm btn-danger" disabled
                                                title="No se puede eliminar: tiene libros asociados">🗑️</button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <p>📭 No hay categorías registradas.</p>
                    <a href="create.php" class="btn btn-primary">Crear primera categoría</a>
                </div>
            <?php endif; ?>
        </div>
    </main>
</body>

</html>