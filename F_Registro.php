<?php
session_start();
require_once 'config/conexion.php';
$con = new Conexion();

$error = '';
$success = '';

// Procesar registro
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $ws_nom = trim($_POST['ws_nom'] ?? '');
    $ws_ape = trim($_POST['ws_ape'] ?? '');
    $ws_pas = trim($_POST['ws_pas'] ?? '');
    $confirm_pas = trim($_POST['confirm_pas'] ?? '');

    // Validaciones
    if (empty($ws_nom) || empty($ws_ape) || empty($ws_pas)) {
        $error = "Todos los campos son obligatorios";
    } elseif ($ws_pas !== $confirm_pas) {
        $error = "Las contraseñas no coinciden";
    } else {
        // Verificar si el usuario ya existe
        $sql_check = "SELECT id FROM ws_usuarios WHERE ws_nom = ?";
        $stmt_check = $con->prepare($sql_check);
        $stmt_check->bind_param("s", $ws_nom);
        $stmt_check->execute();
        $result_check = $stmt_check->get_result();

        if ($result_check->num_rows > 0) {
            $error = "El nombre de usuario ya existe";
            $stmt_check->close();
        } else {
            $stmt_check->close();
            
            // Insertar nuevo usuario (ws_sta = 0 para usuarios normales)
            $ws_sta = 0; // Usuario normal
            $sql_insert = "INSERT INTO ws_usuarios (ws_nom, ws_ape, ws_pas, ws_sta) VALUES (?, ?, ?, ?)";
            $stmt_insert = $con->prepare($sql_insert);
            $stmt_insert->bind_param("sssi", $ws_nom, $ws_ape, $ws_pas, $ws_sta);

            if ($stmt_insert->execute()) {
                $success = "Cuenta creada exitosamente. Ahora puedes iniciar sesión.";
                // Limpiar campos
                $ws_nom = $ws_ape = '';
            } else {
                $error = "Error al crear la cuenta: " . $con->error;
            }
            $stmt_insert->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - PELIS+</title>
    <link rel="stylesheet" href="style6.css">
    <link rel="stylesheet" href="login.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <div class="login-container">
        <h1 class="login-title">CREAR CUENTA</h1>
        
        <?php if (!empty($error)): ?>
            <div class="error-msg"><?php echo $error; ?></div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="success-msg"><?php echo $success; ?></div>
        <?php endif; ?>

        <form class="login-form" method="POST" action="">
            <div class="form-group">
                <label for="ws_nom">Usuario:</label>
                <input type="text" id="ws_nom" name="ws_nom" value="<?php echo htmlspecialchars($ws_nom ?? ''); ?>" required>
            </div>

            <div class="form-group">
                <label for="ws_ape">Apellido:</label>
                <input type="text" id="ws_ape" name="ws_ape" value="<?php echo htmlspecialchars($ws_ape ?? ''); ?>" required>
            </div>

            <div class="form-group">
                <label for="ws_pas">Contraseña:</label>
                <input type="password" id="ws_pas" name="ws_pas" required>
            </div>

            <div class="form-group">
                <label for="confirm_pas">Confirmar Contraseña:</label>
                <input type="password" id="confirm_pas" name="confirm_pas" required>
            </div>

            <button type="submit" name="register" class="btn-register">CREAR CUENTA</button>
        </form>

        <div class="login-links">
            <a href="login.php" class="btn-login">¿YA TIENES CUENTA? INICIAR SESIÓN</a>
        </div>
    </div>
</body>
</html>

<?php $con->close(); ?>