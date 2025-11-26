<?php

session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

define('API_KEY', '5759ce251bbbd85f7fbbf819e69f54b3');
define('BASE_URL', 'https://api.themoviedb.org/3');
define('IMAGE_BASE_URL', 'https://image.tmdb.org/t/p/w500');

$resultados = [];
$termino_busqueda = '';
$mensaje = '';


if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['q']) && !empty($_GET['q'])) {
    $termino_busqueda = trim($_GET['q']);
    
    try {
        $url = BASE_URL . "/search/movie?api_key=" . API_KEY . "&language=es-ES&query=" . urlencode($termino_busqueda);
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        
        if ($httpCode === 200) {
            $data = json_decode($response, true);
            
            if (isset($data['results']) && count($data['results']) > 0) {
                $resultados = $data['results'];
            } else {
                $mensaje = "No se encontraron resultados para: \"$termino_busqueda\"";
            }
        } else {
            $mensaje = "Error en la búsqueda. Intenta nuevamente.";
        }
        
        curl_close($ch);
        
    } catch (Exception $e) {
        $mensaje = "Error al realizar la búsqueda";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buscar Películas - PELIS+</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="styles2.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<header class="top-bar">
    <button class="icon-btn" onclick="location.href='F_Cuenta.php'">
        <i class="fas fa-user"></i>
    </button>

    <button class="title-btn" onclick="location.href='F_Principal.php'">PELIS+</button>

    <button class="icon-btn" onclick="location.href='F_Busqueda.php'">
        <i class="fas fa-magnifying-glass"></i>
    </button>
</header>

<main class="busqueda-container">
    <h2>BUSCAR PELÍCULAS</h2>
    
    <form class="busqueda-form" method="GET" action="">
        <input type="text" 
               name="q" 
               class="busqueda-input" 
               placeholder="Escribe el título de la película..." 
               value="<?php echo htmlspecialchars($termino_busqueda); ?>"
               required>
        <button type="submit" class="busqueda-btn">
            <i class="fas fa-search"></i> Buscar
        </button>
    </form>

    <?php if (!empty($termino_busqueda)): ?>
        <?php if (!empty($resultados)): ?>
            <div class="resultados-info">
                Se encontraron <?php echo count($resultados); ?> resultados para: 
                <span class="termino-busqueda">"<?php echo htmlspecialchars($termino_busqueda); ?>"</span>
            </div>
            
            <div class="resultados-grid">
                <?php foreach ($resultados as $pelicula): ?>
                    <?php
                    $titulo = htmlspecialchars($pelicula['title']);
                    $poster = $pelicula['poster_path'] ? IMAGE_BASE_URL . $pelicula['poster_path'] : 'https://via.placeholder.com/500x750/0b3b63/ffffff?text=No+Imagen';
                    $id = $pelicula['id'];
                    ?>
                  
                    <div class="pelicula-card" onclick="location.href='detalles.php?id=<?php echo $id; ?>'">
                        <img src="<?php echo $poster; ?>" alt="<?php echo $titulo; ?>" class="pelicula-poster">
                        <div class="pelicula-info">
                            <h3 class="pelicula-titulo"><?php echo $titulo; ?></h3>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="mensaje-busqueda">
                <i class="fas fa-search"></i>
                <p><?php echo $mensaje; ?></p>
                <p>Intenta con otras palabras o verifica la ortografía.</p>
            </div>
        <?php endif; ?>
    <?php else: ?>
        <div class="mensaje-busqueda">
            <i class="fas fa-search"></i>
            <p>Busca tus películas favoritas</p>
            <p>Escribe el título en el buscador y presiona Enter o haz clic en Buscar.</p>
        </div>
    <?php endif; ?>
</main>

</body>
</html>