<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

require_once 'config/conexion.php';
$con = new Conexion();


$usuario_id = $_SESSION['usuario_id'];


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nueva_contrasena'])) {
    $nueva_contrasena = $_POST['nueva_contrasena'];
    

    if (!empty($nueva_contrasena)) {
      
        $sql_update = "UPDATE ws_usuarios SET ws_pas = ? WHERE id = ?";
        $stmt_update = $con->prepare($sql_update);
        $stmt_update->bind_param("si", $nueva_contrasena, $usuario_id);
        
        if ($stmt_update->execute()) {
            $mensaje_exito = "Contraseña actualizada correctamente";
        } else {
            $mensaje_error = "Error al actualizar la contraseña";
        }
        $stmt_update->close();
    } else {
        $mensaje_error = "La contraseña no puede estar vacía";
    }
}

$sql = "SELECT id, ws_nom, ws_ape, ws_sta, ws_pas FROM ws_usuarios WHERE id = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows > 0) {
    $usuario = $result->fetch_assoc();
    $status = ($usuario['ws_sta'] == 1) ? "Administrador" : "Usuario";
} else {
    die("Usuario no encontrado");
}

$stmt->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Cuenta - PELIS+</title>
    <link rel="stylesheet" href="style.css">
   
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<header class="top-bar">
    <button class="icon-btn" onclick="location.href='F_Cuenta.php'">
        <i class="fas fa-user"></i>
    </button>

    <button class="title-btn" onclick="location.href='<?php echo ($_SESSION['usuario_tipo'] === 'admin') ? 'F_PrincipalAdmin.html' : 'F_Principal.php'; ?>'">
        PELIS+
    </button>

    <button class="icon-btn" onclick="location.href='F_Busqueda.php'">
        <i class="fas fa-magnifying-glass"></i>
    </button>
</header>

<main class="cuenta-container">
    <h2>MI CUENTA</h2>

    <?php if (isset($mensaje_exito)): ?>
        <div class="mensaje mensaje-exito"><?php echo $mensaje_exito; ?></div>
    <?php endif; ?>

    <?php if (isset($mensaje_error)): ?>
        <div class="mensaje mensaje-error"><?php echo $mensaje_error; ?></div>
    <?php endif; ?>

    
    <table class="tabla-miembros">
        <thead>
            <tr>
                <th>Datos</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
           
            <tr>
                <td><strong>Usuario</strong></td>
                <td><?php echo htmlspecialchars($usuario['ws_nom']); ?></td>
            </tr>
            <tr>
                <td><strong>Apellido</strong></td>
                <td><?php echo htmlspecialchars($usuario['ws_ape']); ?></td>
            </tr>
            <tr>
                <td><strong>Tipo de Cuenta</strong></td>
                <td><?php echo $status; ?></td>
            </tr>
            <tr>
                <td><strong>Contraseña</strong></td>
                <td>••••••••</td>
            </tr>
        </tbody>
    </table>

    <div class="form-contrasena">
        <h3>Cambiar Contraseña</h3>
        <form method="POST" action="">
            <div class="form-group">
                <label for="nueva_contrasena">Nueva Contraseña:</label>
                <input type="password" id="nueva_contrasena" name="nueva_contrasena" required>
            </div>
            <br>
            
            <button type="submit" class="btn-confirm">GUARDAR NUEVA CONTRASEÑA</button>
        </form>
    </div>

    <div class="logout-section">
        <button class="btn-logout" onclick="location.href='logout.php'">
            <i class="fas fa-sign-out-alt"></i> CERRAR SESIÓN
        </button>
    </div>
</main>

</body>
</html>

<?php $con->close(); ?>