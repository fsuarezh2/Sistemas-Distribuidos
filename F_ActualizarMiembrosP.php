<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

require_once 'config/conexion.php';
$con = new Conexion();


if (!isset($_GET['id'])) {
    header("Location: F_ActualizarMiembros.php");
    exit;
}
$id = intval($_GET['id']);


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id_post = intval($_POST['id']);
    $ws_nom = trim($_POST['ws_nom'] ?? '');
    $ws_ape = trim($_POST['ws_ape'] ?? '');
    $ws_pas = trim($_POST['ws_pas'] ?? '');
    $ws_sta = isset($_POST['ws_sta']) && $_POST['ws_sta'] == '1' ? 1 : 0;

    if ($ws_pas === '') {
        
        $stmt = $con->prepare("UPDATE ws_usuarios SET ws_nom = ?, ws_ape = ?, ws_sta = ? WHERE id = ?");
        $stmt->bind_param("ssii", $ws_nom, $ws_ape, $ws_sta, $id_post);
    } else {
        
        $stmt = $con->prepare("UPDATE ws_usuarios SET ws_nom = ?, ws_ape = ?, ws_pas = ?, ws_sta = ? WHERE id = ?");
        $stmt->bind_param("sssii", $ws_nom, $ws_ape, $ws_pas, $ws_sta, $id_post);
    }

    if ($stmt->execute()) {
        $stmt->close();
        $con->close();
      
        header("Location: F_ActualizarMiembros.php");
        exit;
    } else {
        $error_msg = "Error al actualizar: " . $con->error;
        $stmt->close();
    }
}


$stmt = $con->prepare("SELECT ws_nom, ws_ape, ws_pas, ws_sta FROM ws_usuarios WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($ws_nom, $ws_ape, $ws_pas, $ws_sta);
if (!$stmt->fetch()) {
    $stmt->close();
    $con->close();
    header("Location: F_ActualizarMiembros.php");
    exit;
}
$stmt->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Miembro</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="top-bar">
    <button class="icon-btn" onclick="location.href='F_Cuenta.php'">
        <i class="fas fa-user"></i>
    </button>

    <button class="title-btn" onclick="location.href='F_PrincipalAdmin.html'">PRINCIPAL</button>

    <button class="icon-btn" onclick="location.href='F_Busqueda.php'">
        <i class="fas fa-magnifying-glass"></i>
    </button>
</header>

<main>
    <h2 style="margin-top: 30px; text-align:center;">Editar Miembro</h2>

    <?php if (!empty($error_msg)): ?>
        <div class="error-msg" style="text-align:center;color:#b00020;margin-bottom:12px;">
            <?= htmlspecialchars($error_msg) ?>
        </div>
    <?php endif; ?>

    <form method="post" action="F_ActualizarMiembrosP.php?id=<?= $id ?>" class="form-editar" style="max-width:700px;margin: 20px auto;">
        <input type="hidden" name="id" value="<?= $id ?>">

        <label>Nombre</label>
        <input type="text" name="ws_nom" value="<?= htmlspecialchars($ws_nom) ?>" required>

        <label>Apellido</label>
        <input type="text" name="ws_ape" value="<?= htmlspecialchars($ws_ape) ?>">

        <label>Status</label>
        <select name="ws_sta">
            <option value="1" <?= $ws_sta == 1 ? 'selected' : '' ?>>Activo</option>
            <option value="0" <?= $ws_sta == 0 ? 'selected' : '' ?>>Inactivo</option>
        </select>

        <div style="text-align:center;margin-top:18px;">
            <button type="submit" class="btn-confirm">CONFIRMAR CAMBIOS</button>
        </div>
    </form>
</main>

</body>
</html>

<?php $con->close(); ?>
