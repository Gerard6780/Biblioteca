<?php
/**
 * LOGIN DE USUARIOS
 * Autenticación con email y contraseña
 */
require_once 'config.php';

// Si ya está autenticado, redirigir al dashboard
if (isLoggedIn()) {
    header("Location: acces.php");
    exit();
}

$error = '';

// Procesar el formulario cuando se envía
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtener y sanitizar datos
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];

    // Validar campos vacíos
    if (empty($email) || empty($password)) {
        header("Location: error.php?error=campos_vacios");
        exit();
    }

    // Validar email
    if (!isValidEmail($email)) {
        header("Location: error.php?error=email_invalido");
        exit();
    }

    // Conectar a la base de datos
    $conn = getDBConnection();

    // Buscar usuario por email usando prepared statement
    $stmt = $conn->prepare("SELECT id, nombre, email, password, rol FROM usuarios WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Verificar contraseña
        if (password_verify($password, $user['password'])) {
            // Contraseña correcta, iniciar sesión
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nombre'] = $user['nombre'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['rol'] = $user['rol'];

            $stmt->close();
            $conn->close();

            // Redirigir al dashboard
            header("Location: acces.php");
            exit();
        } else {
            // Contraseña incorrecta
            $stmt->close();
            $conn->close();
            header("Location: error.php?error=credenciales_invalidas");
            exit();
        }
    } else {
        // Usuario no encontrado
        $stmt->close();
        $conn->close();
        header("Location: error.php?error=usuario_no_existe");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login -
        <?php echo APP_NAME; ?>
    </title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <h1>📚 Iniciar Sesión</h1>
                <p>Accede a tu cuenta</p>
            </div>

            <?php if (!empty($error)): ?>
                <div class="alert alert-error">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" class="auth-form">
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required placeholder="ejemplo@email.com"
                        value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>">
                </div>

                <div class="form-group">
                    <label for="password">Contraseña:</label>
                    <input type="password" id="password" name="password" required placeholder="Tu contraseña">
                </div>

                <button type="submit" class="btn btn-primary btn-block">Iniciar Sesión</button>
            </form>

            <div class="auth-footer">
                <p>¿No tienes cuenta? <a href="register.php">Regístrate aquí</a></p>
                <p><a href="index.html">Volver al inicio</a></p>
            </div>

            <div class="demo-credentials">
                <h3>Credenciales de prueba:</h3>
                <div class="credential-item">
                    <strong>Bibliotecario:</strong><br>
                    Email: admin@biblioteca.com<br>
                    Contraseña: Admin123
                </div>
                <div class="credential-item">
                    <strong>Lector:</strong><br>
                    Email: juan@email.com<br>
                    Contraseña: Juan123
                </div>
            </div>
        </div>
    </div>
</body>

</html>