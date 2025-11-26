<?php
session_start();
require_once 'config/conexion.php';
$con = new Conexion();

$error = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $ws_nom = trim($_POST['ws_nom'] ?? '');
    $ws_pas = trim($_POST['ws_pas'] ?? '');

    if (!empty($ws_nom) && !empty($ws_pas)) {
        $sql = "SELECT id, ws_nom, ws_ape, ws_sta FROM ws_usuarios WHERE ws_nom = ? AND ws_pas = ?";
        $stmt = $con->prepare($sql);
        $stmt->bind_param("ss", $ws_nom, $ws_pas);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $usuario = $result->fetch_assoc();
            
     
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nombre'] = $usuario['ws_nom'];
            $_SESSION['usuario_apellido'] = $usuario['ws_ape'];
            $_SESSION['usuario_tipo'] = $usuario['ws_sta'] == 1 ? 'admin' : 'usuario';
            
            $stmt->close();
            $con->close();
            
            
            if ($usuario['ws_sta'] == 1) {
               
                header("Location: F_PrincipalAdmin.html");
            } else {
                
                header("Location: F_Principal.php");
            }
            exit;
        } else {
            $error = "Usuario o contraseña incorrectos";
        }
        $stmt->close();
    } else {
        $error = "Por favor completa todos los campos";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - PELIS+</title>
    <link rel="stylesheet" href="style6.css">
    <link rel="stylesheet" href="login.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <div class="login-container">
        <h1 class="login-title">PELIS+</h1>
        
        <?php if (!empty($error)): ?>
            <div class="error-msg"><?php echo $error; ?></div>
        <?php endif; ?>

        <form class="login-form" method="POST" action="">
            <div class="form-group">
                <label for="ws_nom">Usuario:</label>
                <input type="text" id="ws_nom" name="ws_nom" required>
            </div>

            <div class="form-group">
                <label for="ws_pas">Contraseña:</label>
                <input type="password" id="ws_pas" name="ws_pas" required>
            </div>

            <button type="submit" name="login" class="btn-login">INICIAR SESIÓN</button>
        </form>

        <div class="login-links">
            <a href="registro.php" class="btn-register">CREAR CUENTA NUEVA</a>
        </div>
    </div>
</body>
</html>

<?php $con->close(); ?>