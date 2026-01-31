<?php
/**
 * DASHBOARD PRINCIPAL
 * Página de acceso principal con contenido diferente según el rol
 */
require_once 'config.php';

// Verificar que el usuario esté autenticado
requireLogin();

// Obtener información del usuario
$conn = getDBConnection();

// Estadísticas generales
$stats = [];

// Total de libros
$result = $conn->query("SELECT COUNT(*) as total FROM libros");
$stats['total_libros'] = $result->fetch_assoc()['total'];

// Total de categorías
$result = $conn->query("SELECT COUNT(*) as total FROM categorias");
$stats['total_categorias'] = $result->fetch_assoc()['total'];

// Préstamos activos
$result = $conn->query("SELECT COUNT(*) as total FROM prestamos WHERE estado = 'activo'");
$stats['prestamos_activos'] = $result->fetch_assoc()['total'];

// Préstamos retrasados
$result = $conn->query("SELECT COUNT(*) as total FROM prestamos WHERE estado = 'retrasado'");
$stats['prestamos_retrasados'] = $result->fetch_assoc()['total'];

// Si es lector, obtener sus préstamos
$mis_prestamos = [];
if (hasRole('lector')) {
    $stmt = $conn->prepare("
        SELECT p.*, l.titulo, l.autor, l.isbn 
        FROM prestamos p 
        INNER JOIN libros l ON p.libro_id = l.id 
        WHERE p.usuario_id = ? 
        ORDER BY p.fecha_prestamo DESC 
        LIMIT 5
    ");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $mis_prestamos[] = $row;
    }
    $stmt->close();
}

// Libros más recientes
$libros_recientes = [];
$result = $conn->query("
    SELECT l.*, c.nombre as categoria_nombre 
    FROM libros l 
    INNER JOIN categorias c ON l.categoria_id = c.id 
    ORDER BY l.id DESC 
    LIMIT 6
");
while ($row = $result->fetch_assoc()) {
    $libros_recientes[] = $row;
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard -
        <?php echo APP_NAME; ?>
    </title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <?php include 'header.php'; ?>

    <main class="main-content">
        <div class="dashboard-container">
            <div class="dashboard-header">
                <h1>Bienvenido,
                    <?php echo htmlspecialchars($_SESSION['nombre']); ?>!
                </h1>
                <p class="dashboard-subtitle">
                    <?php if (hasRole('bibliotecario')): ?>
                        Panel de administración - Tienes acceso completo al sistema
                    <?php else: ?>
                        Panel de lector - Explora nuestro catálogo de libros
                    <?php endif; ?>
                </p>
            </div>

            <!-- Estadísticas -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">📚</div>
                    <div class="stat-info">
                        <h3>
                            <?php echo $stats['total_libros']; ?>
                        </h3>
                        <p>Libros en catálogo</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">📂</div>
                    <div class="stat-info">
                        <h3>
                            <?php echo $stats['total_categorias']; ?>
                        </h3>
                        <p>Categorías</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">🔄</div>
                    <div class="stat-info">
                        <h3>
                            <?php echo $stats['prestamos_activos']; ?>
                        </h3>
                        <p>Préstamos activos</p>
                    </div>
                </div>

                <div class="stat-card <?php echo $stats['prestamos_retrasados'] > 0 ? 'stat-warning' : ''; ?>">
                    <div class="stat-icon">⚠️</div>
                    <div class="stat-info">
                        <h3>
                            <?php echo $stats['prestamos_retrasados']; ?>
                        </h3>
                        <p>Préstamos retrasados</p>
                    </div>
                </div>
            </div>

            <!-- Acciones rápidas según rol -->
            <div class="quick-actions">
                <h2>Acciones Rápidas</h2>
                <div class="actions-grid">
                    <?php if (hasRole('bibliotecario')): ?>
                        <!-- Acciones para bibliotecarios -->
                        <a href="crud/libros/create.php" class="action-card">
                            <span class="action-icon">➕</span>
                            <h3>Agregar Libro</h3>
                            <p>Añadir nuevo libro al catálogo</p>
                        </a>

                        <a href="crud/prestamos/create.php" class="action-card">
                            <span class="action-icon">📤</span>
                            <h3>Nuevo Préstamo</h3>
                            <p>Registrar un préstamo</p>
                        </a>

                        <a href="crud/categorias/create.php" class="action-card">
                            <span class="action-icon">🏷️</span>
                            <h3>Nueva Categoría</h3>
                            <p>Crear categoría de libros</p>
                        </a>

                        <a href="crud/prestamos/read.php?estado=retrasado" class="action-card">
                            <span class="action-icon">⏰</span>
                            <h3>Ver Retrasados</h3>
                            <p>Gestionar préstamos retrasados</p>
                        </a>
                    <?php else: ?>
                        <!-- Acciones para lectores -->
                        <a href="crud/libros/read.php" class="action-card">
                            <span class="action-icon">🔍</span>
                            <h3>Buscar Libros</h3>
                            <p>Explorar el catálogo completo</p>
                        </a>

                        <a href="crud/prestamos/read.php?usuario=<?php echo $_SESSION['user_id']; ?>" class="action-card">
                            <span class="action-icon">📋</span>
                            <h3>Mis Préstamos</h3>
                            <p>Ver mis préstamos activos</p>
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Mis préstamos (solo para lectores) -->
            <?php if (hasRole('lector') && count($mis_prestamos) > 0): ?>
                <div class="section">
                    <h2>Mis Últimos Préstamos</h2>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Libro</th>
                                    <th>Autor</th>
                                    <th>Fecha Préstamo</th>
                                    <th>Devolución Prevista</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($mis_prestamos as $prestamo): ?>
                                    <tr>
                                        <td>
                                            <?php echo htmlspecialchars($prestamo['titulo']); ?>
                                        </td>
                                        <td>
                                            <?php echo htmlspecialchars($prestamo['autor']); ?>
                                        </td>
                                        <td>
                                            <?php echo date('d/m/Y', strtotime($prestamo['fecha_prestamo'])); ?>
                                        </td>
                                        <td>
                                            <?php echo date('d/m/Y', strtotime($prestamo['fecha_devolucion_prevista'])); ?>
                                        </td>
                                        <td>
                                            <span class="badge badge-<?php echo $prestamo['estado']; ?>">
                                                <?php echo ucfirst($prestamo['estado']); ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Libros recientes -->
            <div class="section">
                <h2>Libros Recientes en el Catálogo</h2>
                <div class="books-grid">
                    <?php foreach ($libros_recientes as $libro): ?>
                        <div class="book-card">
                            <div class="book-header">
                                <span class="book-category">
                                    <?php echo htmlspecialchars($libro['categoria_nombre']); ?>
                                </span>
                                <span class="book-status badge-<?php echo $libro['estado']; ?>">
                                    <?php echo ucfirst($libro['estado']); ?>
                                </span>
                            </div>
                            <h3>
                                <?php echo htmlspecialchars($libro['titulo']); ?>
                            </h3>
                            <p class="book-author">por
                                <?php echo htmlspecialchars($libro['autor']); ?>
                            </p>
                            <p class="book-isbn">ISBN:
                                <?php echo htmlspecialchars($libro['isbn']); ?>
                            </p>
                            <div class="book-footer">
                                <span class="book-stock">Stock:
                                    <?php echo $libro['stock']; ?>
                                </span>
                                <span class="book-price">$
                                    <?php echo number_format($libro['precio'], 2); ?>
                                </span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </main>

    <footer class="main-footer">
        <p>&copy; 2024
            <?php echo APP_NAME; ?> - Versión
            <?php echo APP_VERSION; ?>
        </p>
    </footer>
</body>

</html>