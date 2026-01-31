<?php
/**
 * LISTAR PRÉSTAMOS
 * Muestra todos los préstamos con filtrado por estado y ordenación
 * Bibliotecarios ven todos, lectores solo los suyos
 */
require_once '../../config.php';

// Verificar autenticación
requireLogin();

$conn = getDBConnection();

// Parámetros de filtrado y ordenación
$estado_filtro = isset($_GET['estado']) ? sanitize($_GET['estado']) : '';
$usuario_filtro = isset($_GET['usuario']) ? intval($_GET['usuario']) : 0;
$orden = isset($_GET['orden']) ? sanitize($_GET['orden']) : 'fecha_desc';

// Construir consulta
$query = "SELECT p.*, l.titulo, l.autor, l.isbn, u.nombre as usuario_nombre, u.email as usuario_email 
          FROM prestamos p 
          INNER JOIN libros l ON p.libro_id = l.id 
          INNER JOIN usuarios u ON p.usuario_id = u.id 
          WHERE 1=1";

// Si es lector, solo ver sus propios préstamos
if (hasRole('lector')) {
    $query .= " AND p.usuario_id = " . intval($_SESSION['user_id']);
} elseif ($usuario_filtro > 0) {
    // Bibliotecario puede filtrar por usuario
    $query .= " AND p.usuario_id = " . $usuario_filtro;
}

// Aplicar filtro de estado
if (!empty($estado_filtro)) {
    $query .= " AND p.estado = ?";
}

// Aplicar ordenación
switch ($orden) {
    case 'fecha_asc':
        $query .= " ORDER BY p.fecha_prestamo ASC";
        break;
    case 'devolucion':
        $query .= " ORDER BY p.fecha_devolucion_prevista ASC";
        break;
    case 'usuario':
        $query .= " ORDER BY u.nombre ASC";
        break;
    case 'libro':
        $query .= " ORDER BY l.titulo ASC";
        break;
    default:
        $query .= " ORDER BY p.fecha_prestamo DESC";
}

// Preparar y ejecutar consulta
$stmt = $conn->prepare($query);

if (!empty($estado_filtro)) {
    $stmt->bind_param("s", $estado_filtro);
}

$stmt->execute();
$result = $stmt->get_result();

$prestamos = [];
while ($row = $result->fetch_assoc()) {
    $prestamos[] = $row;
}

$stmt->close();

// Obtener usuarios para filtro (solo bibliotecarios)
$usuarios = [];
if (hasRole('bibliotecario')) {
    $result = $conn->query("SELECT id, nombre, email FROM usuarios ORDER BY nombre");
    while ($row = $result->fetch_assoc()) {
        $usuarios[] = $row;
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Préstamos - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="../../css/style.css">
</head>
<body>
    <?php include '../../header.php'; ?>
    
    <main class="main-content">
        <div class="container">
            <div class="page-header">
                <h1>🔄 Gestión de Préstamos</h1>
                <?php if (hasRole('bibliotecario')): ?>
                    <a href="create.php" class="btn btn-primary">➕ Nuevo Préstamo</a>
                <?php endif; ?>
            </div>
            
            <!-- Formulario de filtros -->
            <div class="search-container">
                <form method="GET" action="" class="search-form">
                    <div class="search-row">
                        <div class="search-group">
                            <select name="estado" class="search-select">
                                <option value="">Todos los estados</option>
                                <option value="activo" <?php echo ($estado_filtro === 'activo') ? 'selected' : ''; ?>>
                                    Activos
                                </option>
                                <option value="devuelto" <?php echo ($estado_filtro === 'devuelto') ? 'selected' : ''; ?>>
                                    Devueltos
                                </option>
                                <option value="retrasado" <?php echo ($estado_filtro === 'retrasado') ? 'selected' : ''; ?>>
                                    Retrasados
                                </option>
                            </select>
                        </div>
                        
                        <?php if (hasRole('bibliotecario')): ?>
                            <div class="search-group">
                                <select name="usuario" class="search-select">
                                    <option value="0">Todos los usuarios</option>
                                    <?php foreach ($usuarios as $usuario): ?>
                                        <option value="<?php echo $usuario['id']; ?>"
                                                <?php echo ($usuario_filtro == $usuario['id']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($usuario['nombre']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        <?php endif; ?>
                        
                        <div class="search-group">
                            <select name="orden" class="search-select">
                                <option value="fecha_desc" <?php echo ($orden === 'fecha_desc') ? 'selected' : ''; ?>>
                                    Más recientes primero
                                </option>
                                <option value="fecha_asc" <?php echo ($orden === 'fecha_asc') ? 'selected' : ''; ?>>
                                    Más antiguos primero
                                </option>
                                <option value="devolucion" <?php echo ($orden === 'devolucion') ? 'selected' : ''; ?>>
                                    Por fecha de devolución
                                </option>
                                <option value="usuario" <?php echo ($orden === 'usuario') ? 'selected' : ''; ?>>
                                    Por usuario
                                </option>
                                <option value="libro" <?php echo ($orden === 'libro') ? 'selected' : ''; ?>>
                                    Por libro
                                </option>
                            </select>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">🔍 Filtrar</button>
                        <a href="read.php" class="btn btn-secondary">Limpiar</a>
                    </div>
                </form>
            </div>
            
            <!-- Resultados -->
            <div class="results-info">
                <p>Se encontraron <strong><?php echo count($prestamos); ?></strong> préstamo(s)</p>
            </div>
            
            <?php if (count($prestamos) > 0): ?>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Libro</th>
                                <?php if (hasRole('bibliotecario')): ?>
                                    <th>Usuario</th>
                                <?php endif; ?>
                                <th>Fecha Préstamo</th>
                                <th>Devolución Prevista</th>
                                <th>Devolución Real</th>
                                <th>Estado</th>
                                <?php if (hasRole('bibliotecario')): ?>
                                    <th>Acciones</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($prestamos as $prestamo): ?>
                                <tr>
                                    <td><?php echo $prestamo['id']; ?></td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($prestamo['titulo']); ?></strong><br>
                                        <small><?php echo htmlspecialchars($prestamo['autor']); ?></small>
                                    </td>
                                    <?php if (hasRole('bibliotecario')): ?>
                                        <td>
                                            <?php echo htmlspecialchars($prestamo['usuario_nombre']); ?><br>
                                            <small><?php echo htmlspecialchars($prestamo['usuario_email']); ?></small>
                                        </td>
                                    <?php endif; ?>
                                    <td><?php echo date('d/m/Y H:i', strtotime($prestamo['fecha_prestamo'])); ?></td>
                                    <td>
                                        <?php 
                                        $fecha_devolucion = date('d/m/Y', strtotime($prestamo['fecha_devolucion_prevista']));
                                        $es_retrasado = ($prestamo['estado'] === 'activo' && strtotime($prestamo['fecha_devolucion_prevista']) < time());
                                        if ($es_retrasado) {
                                            echo '<span class="text-danger">' . $fecha_devolucion . ' ⚠️</span>';
                                        } else {
                                            echo $fecha_devolucion;
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <?php 
                                        echo $prestamo['fecha_devolucion_real'] 
                                            ? date('d/m/Y H:i', strtotime($prestamo['fecha_devolucion_real'])) 
                                            : '-';
                                        ?>
                                    </td>
                                    <td>
                                        <span class="badge badge-<?php echo $prestamo['estado']; ?>">
                                            <?php echo ucfirst($prestamo['estado']); ?>
                                        </span>
                                    </td>
                                    <?php if (hasRole('bibliotecario')): ?>
                                        <td class="actions-cell">
                                            <?php if ($prestamo['estado'] === 'activo' || $prestamo['estado'] === 'retrasado'): ?>
                                                <a href="update.php?id=<?php echo $prestamo['id']; ?>" 
                                                   class="btn btn-sm btn-success" title="Marcar como devuelto">✓</a>
                                            <?php endif; ?>
                                            <a href="delete.php?id=<?php echo $prestamo['id']; ?>" 
                                               class="btn btn-sm btn-danger" title="Eliminar"
                                               onclick="return confirm('¿Está seguro de eliminar este préstamo?')">🗑️</a>
                                        </td>
                                    <?php endif; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <p>📭 No se encontraron préstamos con los criterios especificados.</p>
                    <?php if (hasRole('bibliotecario')): ?>
                        <a href="create.php" class="btn btn-primary">Registrar primer préstamo</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>
