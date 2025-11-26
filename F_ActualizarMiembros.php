<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

require_once 'config/conexion.php';
$con = new Conexion();

// Consulta miembros
$sql = "SELECT id, ws_nom, ws_ape, ws_sta FROM ws_usuarios ORDER BY id DESC";
$result = $con->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actualizar Miembros</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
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
    <h2 style="margin-top: 40px; text-align:center;">ACTUALIZAR MIEMBROS</h2>

    <table class="tabla-miembros">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Status</th>
                <th>Acción</th>
            </tr>
        </thead>

        <tbody>
            <?php
            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $status = ($row['ws_sta'] == 1) ? "Activo" : "Inactivo";
                    $id = (int)$row['id'];

                    echo "
                    <tr>
                        <td>" . htmlspecialchars($row['ws_nom']) . "</td>
                        <td>" . htmlspecialchars($row['ws_ape']) . "</td>
                        <td>" . $status . "</td>
                        <td>
                            <button class='btn-actualizar' onclick=\"location.href='F_ActualizarMiembrosP.php?id=$id'\">
                                ACTUALIZAR
                            </button>
                        </td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='4'>No hay miembros registrados</td></tr>";
            }
            ?>
        </tbody>
    </table>

</main>

</body>
</html>

<?php $con->close(); ?>
