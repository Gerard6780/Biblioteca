<?php
/**
 * REGISTRO DE USUARIOS
 * Permite crear nuevas cuentas con validaciones completas
 */
require_once 'config.php';

// Si ya está autenticado, redirigir al dashboard
if (isLoggedIn()) {
    header("Location: acces.php");
    exit();
}

$error = '';
$success = '';

// Procesar el formulario cuando se envía
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtener y sanitizar datos
    $nombre = sanitize($_POST['nombre']);
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $rol = sanitize($_POST['rol']);

    // Validar campos vacíos
    if (empty($nombre) || empty($email) || empty($password) || empty($confirm_password)) {
        header("Location: error.php?error=campos_vacios");
        exit();
    }

    // Validar email
    if (!isValidEmail($email)) {
        header("Location: error.php?error=email_invalido");
        exit();
    }

    // Validar que las contraseñas coincidan
    if ($password !== $confirm_password) {
        header("Location: error.php?error=passwords_no_coinciden");
        exit();
    }

    // Validar longitud de contraseña
    if (strlen($password) < 6) {
        $error = "La contraseña debe tener al menos 6 caracteres.";
    } else {
        // Conectar a la base de datos
        $conn = getDBConnection();

        // Verificar si el email ya existe
        $stmt = $conn->prepare("SELECT id FROM usuarios WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $stmt->close();
            $conn->close();
            header("Location: error.php?error=email_duplicado");
            exit();
        }
        $stmt->close();

        // Hash de la contraseña
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        // Insertar nuevo usuario
        $stmt = $conn->prepare("INSERT INTO usuarios (nombre, email, password, rol, fecha_registro) VALUES (?, ?, ?, ?, NOW())");
        $stmt->bind_param("ssss", $nombre, $email, $password_hash, $rol);

        if ($stmt->execute()) {
            $success = "Registro exitoso. Redirigiendo al login...";
            $stmt->close();
            $conn->close();
            // Redirigir al login después de 2 segundos
            header("refresh:2;url=login.php");
        } else {
            $error = "Error al registrar el usuario: " . $conn->error;
            $stmt->close();
            $conn->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro -
        <?php echo APP_NAME; ?>
    </title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <h1>📚 Registro</h1>
                <p>Crea tu cuenta en el sistema</p>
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

            <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" class="auth-form">
                <div class="form-group">
                    <label for="nombre">Nombre completo:</label>
                    <input type="text" id="nombre" name="nombre" required placeholder="Ej: Juan Pérez"
                        value="<?php echo isset($nombre) ? htmlspecialchars($nombre) : ''; ?>">
                </div>

                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required placeholder="ejemplo@email.com"
                        value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>">
                </div>

                <div class="form-group">
                    <label for="password">Contraseña:</label>
                    <input type="password" id="password" name="password" required placeholder="Mínimo 6 caracteres">
                    <small>Debe tener al menos 6 caracteres</small>
                </div>

                <div class="form-group">
                    <label for="confirm_password">Confirmar contraseña:</label>
                    <input type="password" id="confirm_password" name="confirm_password" required
                        placeholder="Repita la contraseña">
                </div>

                <div class="form-group">
                    <label for="rol">Tipo de cuenta:</label>
                    <select id="rol" name="rol" required>
                        <option value="lector" <?php echo (isset($rol) && $rol === 'lector') ? 'selected' : ''; ?>>
                            Lector
                        </option>
                        <option value="bibliotecario" <?php echo (isset($rol) && $rol === 'bibliotecario') ? 'selected' : ''; ?>>
                            Bibliotecario
                        </option>
                    </select>
                    <small>Los lectores solo pueden consultar el catálogo</small>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Registrarse</button>
            </form>

            <div class="auth-footer">
                <p>¿Ya tienes cuenta? <a href="login.php">Inicia sesión aquí</a></p>
                <p><a href="index.html">Volver al inicio</a></p>
            </div>
        </div>
    </div>
</body>

</html>