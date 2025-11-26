<?php

session_start();


if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

define('API_KEY', '5759ce251bbbd85f7fbbf819e69f54b3');
define('BASE_URL', 'https://api.themoviedb.org/3');
define('IMAGE_BASE_URL', 'https://image.tmdb.org/t/p/w500');

function obtenerPeliculas($tipo, $limite = 6) {
    $html = '';
    
    try {
        $url = BASE_URL . "/movie/$tipo?api_key=" . API_KEY . "&language=es-ES&page=1";
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        
        if ($httpCode === 200) {
            $data = json_decode($response, true);
            
            if (isset($data['results'])) {
                $contador = 0;
                foreach ($data['results'] as $pelicula) {
                    if ($contador >= $limite) break;
                    
                    $titulo = htmlspecialchars($pelicula['title']);
                    $poster = $pelicula['poster_path'] ? IMAGE_BASE_URL . $pelicula['poster_path'] : 'https://via.placeholder.com/500x750/0b3b63/ffffff?text=No+Imagen';
                    $rating = number_format($pelicula['vote_average'], 1);
                    $id = $pelicula['id'];
                    
                    $html .= "
                    <div class='pelicula-card' onclick=\"location.href='detalles.php?id=$id'\">
                        <img src='$poster' alt='$titulo' class='pelicula-poster'>
                        <div class='pelicula-info'>
                            <h3 class='pelicula-titulo'>$titulo</h3>
                            <div class='pelicula-rating'>
                                <i class='fas fa-star'></i> $rating
                            </div>
                        </div>
                    </div>
                    ";
                    
                    $contador++;
                }
            }
        }
        
        curl_close($ch);
        
    } catch (Exception $e) {
        $html = "<p>Error al cargar las películas</p>";
    }
    
    return $html;
}


function obtenerPeliculasPorGenero($generoId, $limite = 6) {
    $html = '';
    
    try {
        $url = BASE_URL . "/discover/movie?api_key=" . API_KEY . "&language=es-ES&with_genres=$generoId&sort_by=popularity.desc&page=1";
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        
        if ($httpCode === 200) {
            $data = json_decode($response, true);
            
            if (isset($data['results'])) {
                $contador = 0;
                foreach ($data['results'] as $pelicula) {
                    if ($contador >= $limite) break;
                    
                    $titulo = htmlspecialchars($pelicula['title']);
                    $poster = $pelicula['poster_path'] ? IMAGE_BASE_URL . $pelicula['poster_path'] : 'https://via.placeholder.com/500x750/0b3b63/ffffff?text=No+Imagen';
                    $rating = number_format($pelicula['vote_average'], 1);
                    $id = $pelicula['id'];
                    
                    $html .= "
                    <div class='pelicula-card' onclick=\"location.href='detalles.php?id=$id'\">
                        <img src='$poster' alt='$titulo' class='pelicula-poster'>
                        <div class='pelicula-info'>
                            <h3 class='pelicula-titulo'>$titulo</h3>
                            <div class='pelicula-rating'>
                                <i class='fas fa-star'></i> $rating
                            </div>
                        </div>
                    </div>
                    ";
                    
                    $contador++;
                }
            }
        }
        
        curl_close($ch);
        
    } catch (Exception $e) {
        $html = "<p>Error al cargar las películas</p>";
    }
    
    return $html;
}


$recomendaciones = obtenerPeliculas('top_rated', 6);
$nuevas = obtenerPeliculas('now_playing', 6);


$romance = obtenerPeliculasPorGenero(10749, 6);
$comedia = obtenerPeliculasPorGenero(35, 6);
$terror = obtenerPeliculasPorGenero(27, 6);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PELIS+ - Principal</title>
    <link rel="stylesheet" href="style2.css">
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

    <main class="catalogo-main">
      
        <section class="categoria-section">
            <h2 class="categoria-titulo">RECOMENDACIONES</h2>
            <div class="peliculas-grid">
                <?php echo $recomendaciones; ?>
            </div>
        </section>

        <section class="categoria-section">
            <h2 class="categoria-titulo">NUEVAS</h2>
            <div class="peliculas-grid">
                <?php echo $nuevas; ?>
            </div>
        </section>

        <section class="categoria-section">
            <h2 class="categoria-titulo">ROMANCE</h2>
            <div class="peliculas-grid">
                <?php echo $romance; ?>
            </div>
        </section>

        <section class="categoria-section">
            <h2 class="categoria-titulo">COMEDIA</h2>
            <div class="peliculas-grid">
                <?php echo $comedia; ?>
            </div>
        </section>

        <section class="categoria-section">
            <h2 class="categoria-titulo">TERROR</h2>
            <div class="peliculas-grid">
                <?php echo $terror; ?>
            </div>
        </section>
    </main>

</body>
</html>