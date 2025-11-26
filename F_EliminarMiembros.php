<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

require_once 'config/conexion.php';
$con = new Conexion();


if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $deleteSQL = "DELETE FROM ws_usuarios WHERE id = $id";
    $con->query($deleteSQL);
}


$sql = "SELECT id, ws_nom, ws_ape, ws_sta FROM ws_usuarios";
$result = $con->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eliminar Miembros</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<header class="top-bar">
    <button class="icon-btn" onclick="location.href='F_Cuenta.php'">
        <i class="fas fa-user"></i>
    </button>

    <button class="title-btn" onclick="location.href='F_PrincipalAdmin.html'">
        PRINCIPAL
    </button>

    <button class="icon-btn" onclick="location.href='F_Busqueda.php'">
        <i class="fas fa-magnifying-glass"></i>
    </button>
</header>

<main>
    <h2 style="margin-top: 40px; text-align:center;">Eliminar Miembros</h2>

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

                    echo "
                    <tr>
                        <td>{$row['ws_nom']}</td>
                        <td>{$row['ws_ape']}</td>
                        <td>{$status}</td>
                        <td>
                            <button class='btn-delete' onclick=\"eliminar({$row['id']})\">
                                ELIMINAR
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

<script>
function eliminar(id){
    if(confirm("¿Seguro que deseas eliminar este miembro?")){
        window.location.href = "F_EliminarMiembros.php?id=" + id;
    }
}
</script>

</body>
</html>

<?php $con->close(); ?>
