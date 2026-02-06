<?php
// =================================================================
// --- 1. LÓGICA PARA CARGAR LOS DATOS DEL MODELO ---
// =================================================================

// Obtenemos el ID del modelo desde la URL (ej: modelo.php?id=civichb)
$modelo_id_solicitado = $_GET['id'] ?? null;

if (!$modelo_id_solicitado) {
    die('Error: No se ha especificado un modelo.');
}

// Cargamos todo el catálogo de autos desde el archivo JSON
$json_file_path = __DIR__ . '/datos/catalogo.json';
$todos_los_autos = [];
if (file_exists($json_file_path)) {
    $json_content = file_get_contents($json_file_path);
    if (substr($json_content, 0, 3) === "\xEF\xBB\xBF") { // Quitar BOM si existe
        $json_content = substr($json_content, 3);
    }
    $todos_los_autos = json_decode($json_content, true);
}

// Buscamos el auto específico que coincide con el ID de la URL
$modelo_actual = null;
foreach ($todos_los_autos as $auto) {
    if ($auto['id'] === $modelo_id_solicitado) {
        $modelo_actual = $auto;
        break; // Detenemos el bucle una vez que lo encontramos
    }
}

if (!$modelo_actual) {
    die('Error: Modelo no encontrado en el catálogo.');
}

// =================================================================
// --- 2. PREPARAMOS LAS VARIABLES PARA LA PLANTILLA ---
// =================================================================
// Esto hace que el HTML sea mucho más limpio y fácil de leer.

$modelo_nombre = $modelo_actual['modelo'];
$modelo_id     = $modelo_actual['id']; // ej: "civichb"
$slogan        = $modelo_actual['slogan'] ?? 'El Poder de tus Sueños'; // Sugerencia: Añade un "slogan" a tu JSON
$precio_desde  = $modelo_actual['precio_desde'] ?? 'Consultar'; // Sugerencia: Añade un "precio_desde" a tu JSON

// Rutas a las imágenes, construidas dinámicamente
$ruta_base_img = "/images/" . $modelo_id . "/";
$img_logo      = $ruta_base_img . "logo.png";
$img_banner_desktop = $ruta_base_img . "entrada.jpg";
$img_banner_movil   = $ruta_base_img . "entrada-movil.jpg"; // Asumimos que existirá una versión móvil

?>
<!doctype html>
<html lang="es" xml:lang="es" class="no-js">
<head>
  <title>Honda <?= htmlspecialchars($modelo_nombre) ?> - Honda Uruapan</title>
  <?php include('contenido/head.php'); ?>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="/Assets/css/estilosauto.css?v=2" rel="stylesheet"> <!-- Reutilizamos los mismos estilos -->
  
  <style>
      body { position: relative; }
      .menu-interior { position: sticky; top: 120px; /* Ajusta según la altura de tu header */ z-index: 1000; }
  </style>

</head>
<body data-bs-spy="scroll" data-bs-target="#list-example" data-bs-offset="130">

  <?php include('contenido/header.php'); ?>

  <main>
    <!-- =================================================================
    //  PLANTILLA DINÁMICA - SUB-MENÚ Y BANNER PRINCIPAL
    // ================================================================= -->

    <div class="ver-desktop">
        <div class="menu-interior">
            <div class="img-logo">
                <img src="<?= $img_logo ?>" alt="Logo <?= htmlspecialchars($modelo_nombre) ?>">
            </div>
            
            <div class="btn-collapse">
                <a class="btn-movil collapsed" data-bs-toggle="collapse" href="#list-example" role="button" aria-expanded="false" aria-controls="list-example">
                    <img src="<?= $img_logo ?>" alt="Logo Menú <?= htmlspecialchars($modelo_nombre) ?>">
                    <font>Menú</font>
                </a>
            </div>

            <div id="list-example" class="list-group menuAutos collapse show">
                <a class="list-group-item Mhome active" href="#home">INICIO</a>
                <a class="list-group-item Mapariencia" href="#apariencia">APARIENCIA</a>
                <a class="list-group-item Mconfort" href="#confort">CONFORT</a>
                <a class="list-group-item Mtecnologia" href="#tecnologia">TECNOLOGÍA</a>
                <a class="list-group-item Mseguridad" href="#seguridad">SEGURIDAD</a>
                <a class="list-group-item Mdesempenio" href="#desempenio">DESEMPEÑO</a>
                <a class="list-group-item Mcolores" href="#colores">COLORES</a>
                <a class="list-group-item Mficha" href="#Ficha">ESPECIFICACIONES</a>
            </div>
        </div>
    </div>

    <section id="home">
        <div class="bannerAuto">
            <picture>
                <source srcset="<?= $img_banner_movil ?>" media="(max-width: 576px)">
                <img src="<?= $img_banner_desktop ?>" alt="Banner principal de <?= htmlspecialchars($modelo_nombre) ?>" style="width:100%;">
            </picture>

            <div class="infologoAuto360">
                <a href="#vista-360"><img src="/images/vista-360.png" alt="Vista 360 del modelo"></a>
            </div>

            <div class="infoAuto">
                <img src="<?= $img_logo ?>" alt="Logo <?= htmlspecialchars($modelo_nombre) ?>">
                <div class="precio">
                    <p>Desde: <span style="color:#000">$ <?= htmlspecialchars($precio_desde) ?> MN</span></p>
                </div>
                <div class="btn-modelo">
                    <a class="btn btn-gris" href="/cotizacion.php">¡Cotízalo ahora!</a>
                    <a class="btn btn-white" href="/prueba-manejo.php">¡Quiero manejarlo!</a>
                </div>
                <p style="color:#000" class="text-center"><?= htmlspecialchars($slogan) ?></p>
            </div>
        </div>
    </section>

    <!-- AQUÍ CONTINUARÁN LAS OTRAS SECCIONES -->

  </main>

  <?php include('contenido/footer.php'); ?>
  
  <script src="/Assets/js/jquery-3.2.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  
  <script>
    // Tu script de JS para el scroll suave (ya estaba perfecto)
    document.addEventListener('DOMContentLoaded', function() { /* ... */ });
  </script>

</body>
</html>