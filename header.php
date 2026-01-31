<?php
/**
 * HEADER DINÁMICO
 * Muestra información diferente según el estado de sesión del usuario
 */

// Detectar la profundidad del directorio actual para ajustar las rutas
$current_path = $_SERVER['PHP_SELF'];
$base_project = '/Gerard/biblioteca/';

// Contar las barras después del directorio base
$depth = substr_count($current_path, '/') - substr_count($base_project, '/');

// Asegurar que depth nunca sea negativo
if ($depth < 0) {
    $depth = 0;
}

$base_path = $depth > 0 ? str_repeat('../', $depth) : '';
?>
<header class="main-header">
    <div class="header-container">
        <div class="header-left">
            <h1 class="app-title">📚
                <?php echo APP_NAME; ?>
            </h1>
        </div>

        <div class="header-right">
            <?php if (isLoggedIn()): ?>
                <!-- Usuario autenticado -->
                <div class="user-info">
                    <span class="user-email">👤
                        <?php echo htmlspecialchars($_SESSION['email']); ?>
                    </span>
                    <span class="user-role <?php echo $_SESSION['rol']; ?>">
                        <?php echo ucfirst($_SESSION['rol']); ?>
                    </span>
                </div>
                <nav class="main-nav">
                    <a href="<?php echo $base_path; ?>acces.php" class="nav-link">Inicio</a>

                    <?php if (hasRole('bibliotecario')): ?>
                        <!-- Menú para bibliotecarios -->
                        <a href="<?php echo $base_path; ?>crud/libros/read.php" class="nav-link">Libros</a>
                        <a href="<?php echo $base_path; ?>crud/prestamos/read.php" class="nav-link">Préstamos</a>
                        <a href="<?php echo $base_path; ?>crud/categorias/read.php" class="nav-link">Categorías</a>
                    <?php else: ?>
                        <!-- Menú para lectores -->
                        <a href="<?php echo $base_path; ?>crud/libros/read.php" class="nav-link">Catálogo</a>
                        <a href="<?php echo $base_path; ?>crud/prestamos/read.php?usuario=<?php echo $_SESSION['user_id']; ?>"
                            class="nav-link">Mis
                            Préstamos</a>
                    <?php endif; ?>

                    <a href="<?php echo $base_path; ?>logout.php" class="nav-link logout">Cerrar Sesión</a>
                </nav>
            <?php else: ?>
                <!-- Usuario no autenticado -->
                <div class="guest-info">
                    <span class="app-subtitle">Sistema de Gestión Bibliotecaria</span>
                </div>
                <nav class="main-nav">
                    <a href="<?php echo $base_path; ?>index.html" class="nav-link">Inicio</a>
                    <a href="<?php echo $base_path; ?>login.php" class="nav-link">Iniciar Sesión</a>
                    <a href="<?php echo $base_path; ?>register.php" class="nav-link">Registrarse</a>
                </nav>
            <?php endif; ?>
        </div>
    </div>
</header>