<?php

session_start();


if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

define('API_KEY', '5759ce251bbbd85f7fbbf819e69f54b3');
define('BASE_URL', 'https://api.themoviedb.org/3');
define('IMAGE_BASE_URL', 'https://image.tmdb.org/t/p/w500');


$pelicula_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($pelicula_id === 0) {
    die("ID de película no válido");
}

function obtenerDetallesPelicula($id) {
    $url = BASE_URL . "/movie/$id?api_key=" . API_KEY . "&language=es-ES&append_to_response=credits";
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    
    if ($httpCode === 200) {
        return json_decode($response, true);
    }
    
    curl_close($ch);
    return null;
}


$pelicula = obtenerDetallesPelicula($pelicula_id);

if (!$pelicula) {
    die("Error al cargar los detalles de la película");
}


$titulo = htmlspecialchars($pelicula['title']);
$poster = $pelicula['poster_path'] ? IMAGE_BASE_URL . $pelicula['poster_path'] : 'https://via.placeholder.com/500x750/0b3b63/ffffff?text=No+Imagen';
$backdrop = $pelicula['backdrop_path'] ? IMAGE_BASE_URL . $pelicula['backdrop_path'] : '';
$sinopsis = $pelicula['overview'] ?: 'Sin sinopsis disponible';
$rating = number_format($pelicula['vote_average'], 1);
$fecha = $pelicula['release_date'];
$duracion = $pelicula['runtime'];
$generos = array_map(function($genero) {
    return $genero['name'];
}, $pelicula['genres']);


$director = '';
$actores = [];

if (isset($pelicula['credits']['crew'])) {
    foreach ($pelicula['credits']['crew'] as $persona) {
        if ($persona['job'] === 'Director') {
            $director = $persona['name'];
            break;
        }
    }
}

if (isset($pelicula['credits']['cast'])) {
    $actores = array_slice($pelicula['credits']['cast'], 0, 5);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $titulo; ?> - PELIS+</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="styles3.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

    <header class="top-bar">
        <button class="icon-btn" onclick="location.href='F_Cuenta.php'">
            <i class="fas fa-user"></i>
        </button>

        <button class="title-btn" onclick="location.href='F_Principal.php'">
            PELIS+
        </button>

        <button class="icon-btn" onclick="location.href='F_Busqueda.php'">
            <i class="fas fa-magnifying-glass"></i>
        </button>
    </header>

    <main class="detalles-container">
        <button class="btn-volver" onclick="history.back()">
            <i class="fas fa-arrow-left"></i> Volver
        </button>

        <div class="detalles-header">
            <img src="<?php echo $poster; ?>" alt="<?php echo $titulo; ?>" class="poster-grande">
            
            <div class="info-principal">
                <h1><?php echo $titulo; ?></h1>
                
                <div class="meta-info">
                    <div class="rating">
                        <i class="fas fa-star"></i> <?php echo $rating; ?>
                    </div>
                    <?php if ($duracion): ?>
                    <div class="duracion">
                        <i class="fas fa-clock"></i> <?php echo $duracion; ?> min
                    </div>
                    <?php endif; ?>
                    <?php if ($fecha): ?>
                    <div class="fecha">
                        <i class="fas fa-calendar"></i> <?php echo date('Y', strtotime($fecha)); ?>
                    </div>
                    <?php endif; ?>
                </div>

                <?php if (!empty($generos)): ?>
                <div class="generos">
                    <?php foreach ($generos as $genero): ?>
                    <span class="genero"><?php echo $genero; ?></span>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <div class="sinopsis">
                    <h3>Sinopsis</h3>
                    <p><?php echo $sinopsis; ?></p>
                </div>

                <?php if ($director): ?>
                <div class="detalle-item">
                    <span class="detalle-label">Director:</span> <?php echo $director; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <?php if (!empty($actores)): ?>
        <div class="seccion-actores">
            <h2>Reparto Principal</h2>
            <div class="actores-grid">
                <?php foreach ($actores as $actor): ?>
                <div class="actor-card">
                    <img src="<?php echo $actor['profile_path'] ? IMAGE_BASE_URL . $actor['profile_path'] : 'https://via.placeholder.com/80x80/0b3b63/ffffff?text=?'; ?>" 
                         alt="<?php echo $actor['name']; ?>" 
                         class="actor-foto">
                    <div class="actor-nombre"><?php echo $actor['name']; ?></div>
                    <div class="actor-personaje"><?php echo $actor['character']; ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </main>

</body>
</html>