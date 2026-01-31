<?php
/**
 * GESTIÓN CENTRALIZADA DE ERRORES
 * Muestra mensajes de error personalizados según el tipo
 */

// Detectar desde dónde se llamó al error.php para ajustar las rutas
$referer = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '';
$base_path = '';

// Si el referer contiene /crud/, necesitamos subir niveles
if (strpos($referer, '/crud/') !== false) {
    // Contar cuántos niveles hay que subir
    $path_parts = parse_url($referer, PHP_URL_PATH);
    $depth = substr_count($path_parts, '/') - substr_count('/Gerard/biblioteca/', '/') - 1;
    if ($depth > 0) {
        $base_path = str_repeat('../', $depth);
    }
}

// Intentar cargar config.php con la ruta calculada
if (file_exists($base_path . 'config.php')) {
    require_once $base_path . 'config.php';
} else {
    // Si no existe, intentar sin base_path (estamos en la raíz)
    require_once 'config.php';
    $base_path = '';
}

// Obtener el tipo de error desde la URL
$error = isset($_GET['error']) ? sanitize($_GET['error']) : 'desconocido';
$mensaje = '';
$titulo = 'Error';

// Definir mensajes según el tipo de error
switch ($error) {
    // Errores de autenticación
    case 'campos_vacios':
        $titulo = 'Campos vacíos';
        $mensaje = 'Por favor, complete todos los campos del formulario.';
        break;

    case 'email_invalido':
        $titulo = 'Email inválido';
        $mensaje = 'El formato del email no es válido. Por favor, ingrese un email correcto.';
        break;

    case 'passwords_no_coinciden':
        $titulo = 'Contraseñas no coinciden';
        $mensaje = 'Las contraseñas ingresadas no coinciden. Por favor, verifique e intente nuevamente.';
        break;

    case 'usuario_no_existe':
        $titulo = 'Usuario no encontrado';
        $mensaje = 'El email o la contraseña son incorrectos.';
        break;

    case 'credenciales_invalidas':
        $titulo = 'Credenciales inválidas';
        $mensaje = 'El email o la contraseña son incorrectos.';
        break;

    case 'email_duplicado':
        $titulo = 'Email ya registrado';
        $mensaje = 'Este email ya está registrado en el sistema. Por favor, use otro email o inicie sesión.';
        break;

    // Errores de permisos
    case 'permisos':
        $titulo = 'Acceso denegado';
        $mensaje = 'No tiene permisos para acceder a esta sección.';
        break;

    case 'no_autenticado':
        $titulo = 'Sesión requerida';
        $mensaje = 'Debe iniciar sesión para acceder a esta página.';
        break;

    // Errores de CRUD
    case 'libro_no_encontrado':
        $titulo = 'Libro no encontrado';
        $mensaje = 'El libro solicitado no existe en el sistema.';
        break;

    case 'prestamo_no_encontrado':
        $titulo = 'Préstamo no encontrado';
        $mensaje = 'El préstamo solicitado no existe en el sistema.';
        break;

    case 'categoria_no_encontrada':
        $titulo = 'Categoría no encontrada';
        $mensaje = 'La categoría solicitada no existe en el sistema.';
        break;

    case 'stock_insuficiente':
        $titulo = 'Stock insuficiente';
        $mensaje = 'No hay ejemplares disponibles de este libro.';
        break;

    case 'libro_con_prestamos':
        $titulo = 'No se puede eliminar';
        $mensaje = 'No se puede eliminar este libro porque tiene préstamos activos asociados.';
        break;

    case 'categoria_con_libros':
        $titulo = 'No se puede eliminar';
        $mensaje = 'No se puede eliminar esta categoría porque tiene libros asociados.';
        break;

    case 'isbn_duplicado':
        $titulo = 'ISBN duplicado';
        $mensaje = 'Ya existe un libro con este ISBN en el sistema.';
        break;

    // Errores de validación
    case 'datos_invalidos':
        $titulo = 'Datos inválidos';
        $mensaje = 'Los datos ingresados no son válidos. Por favor, verifique e intente nuevamente.';
        break;

    case 'precio_invalido':
        $titulo = 'Precio inválido';
        $mensaje = 'El precio debe ser un número positivo.';
        break;

    case 'stock_invalido':
        $titulo = 'Stock inválido';
        $mensaje = 'El stock debe ser un número entero positivo.';
        break;

    case 'fecha_invalida':
        $titulo = 'Fecha inválida';
        $mensaje = 'La fecha ingresada no es válida.';
        break;

    // Error de base de datos
    case 'db_error':
        $titulo = 'Error de base de datos';
        $mensaje = 'Ocurrió un error al procesar la solicitud. Por favor, intente nuevamente.';
        break;

    // Error desconocido
    default:
        $titulo = 'Error';
        $mensaje = 'Ocurrió un error inesperado. Por favor, intente nuevamente.';
        break;
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?php echo $titulo; ?> -
        <?php echo APP_NAME; ?>
    </title>
    <link rel="stylesheet" href="<?php echo $base_path; ?>css/style.css">
</head>

<body>
    <div class="error-container">
        <div class="error-card">
            <div class="error-icon">⚠️</div>
            <h1>
                <?php echo $titulo; ?>
            </h1>
            <p class="error-message">
                <?php echo $mensaje; ?>
            </p>
            <div class="error-actions">
                <a href="javascript:history.back()" class="btn btn-secondary">Volver atrás</a>
                <a href="<?php echo $base_path; ?>acces.php" class="btn btn-primary">Ir al inicio</a>
            </div>
        </div>
    </div>
</body>

</html>