<?php
// 1. LÓGICA PHP (Sin cambios)
$id = $_GET['id'] ?? null;
if (!$id) { die("Error: No se ha especificado un modelo."); }

function encontrarAutoPorId($id, $catalogo) {
    foreach ($catalogo as $auto) { if (isset($auto['id']) && $auto['id'] === $id) return $auto; }
    return null;
}

$archivoJson = __DIR__ . '/datos/catalogo.json';
$autos = file_exists($archivoJson) ? json_decode(file_get_contents($archivoJson), true) ?? [] : [];
$auto = encontrarAutoPorId($id, $autos);
if (!$auto) { die("Auto no encontrado."); }

// 2. VARIABLES DE PLANTILLA (Sin cambios)
$modelo_nombre = $auto['modelo'];
$modelo_id     = $auto['id'];
$slogan        = $auto['slogan'] ?? 'EL PODER DE TUS SUEÑOS';
$precio_desde  = $auto['precio_desde'] ?? 'Consultar';

$ruta_base_img = "/images/" . $modelo_id . "/";
$img_logo           = $ruta_base_img . "logo-modelo.png";
$img_banner_desktop = $ruta_base_img . "entrada.jpg";
$img_banner_movil   = file_exists($_SERVER['DOCUMENT_ROOT'] . $ruta_base_img . "entrada-movil.jpg") ? $ruta_base_img . "entrada-movil.jpg" : $img_banner_desktop;
?>
<!doctype html>
<html lang="es">
<head>
  <title>Configura tu <?= htmlspecialchars($modelo_nombre) ?></title>
  <?php include('contenido/head.php'); ?>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <!-- === AÑADE ESTAS DOS LÍNEAS === -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
  
  <style>
    /* ========================================================== */
    /* ===        ESTILOS FINALES CON LA SOLUCIÓN CORRECTA  ==== */
    /* ========================================================== */

    @font-face { font-family: 'Honda-Cln-Blk'; src: url('/Assets/fonts/Honda-Cln-Blk.woff2') format('woff2'); }
    @font-face { font-family: 'Honda-Cln-lt'; src: url('/Assets/fonts/Honda-Cln-lt.woff2') format('woff2'); }

    body { position: relative; font-family: 'Poppins', sans-serif; }

    /* --- CORRECCIÓN CLAVE: El Contenedor que envuelve ambos menús --- */
    .sticky-header-wrapper {
        position: -webkit-sticky; /* Para Safari */
        position: sticky;
        top: 0;
        z-index: 1020;
    }

    /* --- ESTILOS PARA LOS MENÚS (ya no necesitan ser sticky) --- */
    header.main-menu { background-color: white; }
    #sub-nav { background-color: #f8f9fa !important; border-bottom: 1px solid #ddd; }

    #sub-nav .navbar-brand img { height: 35px; }
    #sub-nav .nav-link {
        font-family: 'Honda-Cln-lt', sans-serif; padding: 0.8rem; font-size: 0.8rem;
        text-transform: uppercase; color: #555;
        border-bottom: 3px solid transparent; transition: all 0.2s ease-in-out;
    }
    #sub-nav .nav-link:hover,
    #sub-nav .nav-link.active {
        color: #fff !important; background-color: #cc0000; border-bottom-color: #cc0000;
    }

    /* --- BANNER PRINCIPAL Y DEMÁS ESTILOS (Sin cambios) --- */
    .bannerAuto { position: relative; width: 100%; height: 90vh; overflow: hidden; }
    .bannerAuto picture, .bannerAuto .banner-img { position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; z-index: 1; }
    .infoAuto { position: absolute; top: 50%; right: 8%; transform: translateY(-50%); text-align: center; z-index: 5; width: 300px; }
    .infoAuto .logo-modelo-banner { width: 280px; margin-bottom: 15px; }
    .infoAuto .precio p { font-family: 'Honda-Cln-lt', sans-serif; font-size: 18px; color: #000; margin: 0; }
    .infoAuto .precio span { font-family: 'Honda-Cln-Blk', sans-serif; font-size: 32px; color: #000; line-height: 1.2; }
    .infoAuto .btn-modelo { margin: 25px 0; display: flex; flex-direction: column; align-items: center; gap: 10px; }
    .infoAuto .btn-modelo .btn { width: 100%; max-width: 250px; padding: 12px 20px; border-radius: 4px; font-family: 'Honda-Cln-Blk', sans-serif; font-size: 14px; border: none; transition: all 0.3s ease; }
    .infoAuto .btn-modelo .btn-gris { background-color: rgba(0, 0, 0, 0.5); color: #fff; }
    .infoAuto .btn-modelo .btn-white { background-color: #fff; color: #000; border: 1px solid #ccc; }
    .infoAuto > p.slogan { font-family: 'Honda-Cln-lt', sans-serif; font-size: 16px; color: #000; letter-spacing: 5px; text-transform: uppercase; }
    .infologoAuto360 { position: absolute; bottom: 15%; left: 8%; z-index: 5; }
    .infologoAuto360 img { width: 140px; cursor: pointer; }
    
    /* --- CONFIGURADOR DE COLORES (Sin cambios) --- */
    .config-box { background-color: #f0f0f0; padding: 20px; border-radius: 12px; }
    .section-title { background-color: #fff; padding: 10px 15px; margin-bottom: 10px; font-weight: normal; border-radius: 4px; font-size: 14px; }
    .version-container { display: flex; gap: 10px; margin-bottom: 20px; flex-wrap: wrap; }
    .version { flex: 1; padding: 10px; background-color: #d0d0d0; text-align: center; cursor: pointer; border-radius: 4px; transition: all 0.3s; font-weight: normal; font-size: 14px; min-width: 100px; }
    .version:hover, .version-active { border: 2px solid red; background-color: #fff; }
    .version-active { font-weight: bold; }
    .color-section { margin-bottom: 20px; }
    .color-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(80px, 1fr)); gap: 10px; }
    .color-option { cursor: pointer; text-align: center; border: 2px solid transparent; transition: all 0.3s; font-size: 12px; }
    .color-option img { width: 100%; height: 60px; object-fit: cover; display: block; border-radius: 0; }
    .color-option:hover, .color-active { border: 2px solid red; }
    .exteriores, .interiores { background-color: #fff; padding: 15px; border-radius: 4px; margin-bottom: 20px; }

    
    /* === ESTILOS PARA LA SECCIÓN DE APARIENCIA === */
    .section-apariencia {
        padding-bottom: 5rem; /* Espacio después de la tarjeta */
    }

    .apariencia-card {
        background-color: #f0f0f0; /* Color gris claro de fondo */
        border-radius: 25px; /* Bordes redondeados */
        box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        padding: 1.5rem;
        position: relative;
        z-index: 10;
        /* CORRECCIÓN CLAVE: El margen negativo para superponer */
        margin-top: -15vh; 
    }

    .apariencia-slider .item img {
        border-radius: 15px; /* Bordes redondeados para la imagen */
        width: 100%;
        height: auto;
    }

    .apariencia-texto {
        padding: 0 2rem;
    }

    .apariencia-texto h3 {
        font-family: 'Honda-Cln-Blk', sans-serif;
        font-size: 1.8rem;
        margin-bottom: 1rem;
    }
    
    .apariencia-texto p {
        font-family: 'Honda-Cln-lt', sans-serif;
        font-size: 1rem;
        color: #4a4a4a;
    }

    /* Estilos para las flechas de Owl Carousel */
    .owl-carousel .owl-nav button.owl-prev,
    .owl-carousel .owl-nav button.owl-next {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background-color: rgba(204, 0, 0, 0.8) !important; /* Rojo Honda semi-transparente */
        color: white !important;
        width: 40px;
        height: 40px;
        border-radius: 50% !important;
        font-size: 20px !important;
    }
    .owl-carousel .owl-nav button.owl-prev {
        left: 25px;
    }
    .owl-carousel .owl-nav button.owl-next {
        right: 25px;
    }
    .owl-carousel .owl-nav button.owl-prev:hover,
    .owl-carousel .owl-nav button.owl-next:hover {
        background-color: #cc0000 !important;
    }

    /* ======================================================= */
    /* === ESTILOS PARA EL FORMULARIO DE COTIZACIÓN RÁPIDA === */
    /* ======================================================= */
    .containerCot {
        background-color: #CC0001;
        padding: 40px 20px;
        text-align: center;
        color: white;
    }
    .containerCot h2 {
        font-family: 'Honda-Cln-Blk', sans-serif;
        font-size: 2rem;
        margin-bottom: 2rem;
        text-transform: uppercase;
    }
    .containerCot .formC {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        align-items: center;
        gap: 15px;
    }
    .containerCot .formC input,
    .containerCot .formC select {
        background-color: #CC0001;
        border: 1px solid white;
        color: white;
        padding: 10px 15px;
        border-radius: 4px;
        flex: 1 1 200px; /* Responsive: permite que crezcan pero tienen un tamaño base */
    }
    .containerCot .formC input::placeholder {
        color: rgba(255, 255, 255, 0.8);
    }
    .containerCot .formC input:disabled {
        background-color: rgba(0,0,0,0.2);
        cursor: not-allowed;
    }
    .containerCot .btn-container {
        flex: 1 1 150px;
    }
    .containerCot .botonformu {
        background-color: #ffffff !important;
        color: #cc0001 !important;
        padding: 10px 30px;
        border-radius: 4px;
        font-family: 'Honda-Cln-Blk', sans-serif;
        font-weight: bold;
        text-transform: uppercase;
        border: none;
        width: 100%;
    }
    .containerCot .finForm {
        width: 100%;
        margin-top: 15px;
        text-align: center;
    }
    .containerCot .custom-control-label,
    .containerCot .custom-control-label a {
        color: white;
        font-size: 0.9rem;
    }
</style>
</head>
<body data-bs-spy="scroll" data-bs-target="#sub-nav" data-bs-offset="150">
  
  <!-- === CORRECCIÓN CLAVE: DIV ENVOLTORIO PARA AMBOS MENÚS === -->
  <div class="sticky-header-wrapper">
    <?php include('contenido/header.php'); ?>
    
    <nav id="sub-nav" class="navbar navbar-expand-lg navbar-light py-0">
        <div class="container">
            <a class="navbar-brand" href="#home">
                <img src="<?= $img_logo ?>" alt="Logo <?= htmlspecialchars($modelo_nombre) ?>">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavModelo" aria-controls="navbarNavModelo" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavModelo">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#home">INICIO</a></li>
                    <li class="nav-item"><a class="nav-link" href="#apariencia">APARIENCIA</a></li>
                    <li class="nav-item"><a class="nav-link" href="#confort">CONFORT</a></li>
                    <li class="nav-item"><a class="nav-link" href="#tecnologia">TECNOLOGÍA</a></li>
                    <li class="nav-item"><a class="nav-link" href="#seguridad">SEGURIDAD</a></li>
                    <li class="nav-item"><a class="nav-link" href="#desempenio">DESEMPEÑO</a></li>
                    <li class="nav-item"><a class="nav-link" href="#colores">COLORES</a></li>
                    <li class="nav-item"><a class="nav-link" href="#Ficha">ESPECIFICACIONES</a></li>
                </ul>
            </div>
        </div>
    </nav>
  </div> <!-- === FIN DEL DIV ENVOLTORIO === -->
  
  <main>
    <section id="home">
        <div class="bannerAuto">
            <picture>
                <source srcset="<?= $img_banner_movil ?>" media="(max-width: 576px)">
                <img class="banner-img" src="<?= $img_banner_desktop ?>" alt="Banner principal de <?= htmlspecialchars($modelo_nombre) ?>">
            </picture>
            <div class="infologoAuto360">
                <a href="#vista-360"><img src="/images/vista-360.png" alt="Vista 360 del modelo"></a>
            </div>
            <div class="infoAuto">
                <img class="logo-modelo-banner" src="<?= $img_logo ?>" alt="Logo <?= htmlspecialchars($modelo_nombre) ?>">
                <div class="precio">
                    <p>Desde:</p>
                    <span>$ <?= htmlspecialchars($precio_desde) ?> MN</span>
                </div>
                <div class="btn-modelo">
                    <a class="btn btn-gris" href="/cotizacion.php">¡Cotízalo ahora!</a>
                    <a class="btn btn-white" href="/prueba-manejo.php">¡Quiero manejarlo!</a>
                </div>
                <p class="slogan text-center"><?= htmlspecialchars($slogan) ?></p>
            </div>
        </div>
    </section>
<!-- === SECCIÓN DE APARIENCIA (CORREGIDA Y DINÁMICA) === -->
<section id="apariencia" class="section-apariencia">
    <div class="container">
        <div class="apariencia-card">
            <div class="row g-0 align-items-center">
                
                <!-- Columna de la Imagen (Carrusel) -->
                <div class="col-lg-8">
                    <div class="owl-carousel owl-theme apariencia-slider">
                        
                        <?php // --- Bucle que lee las imágenes desde el JSON ---
                        if (isset($auto['secciones']['apariencia']['imagenes'])):
                            foreach ($auto['secciones']['apariencia']['imagenes'] as $imagen_src): ?>
                                <div class="item">
                                    <img src="<?= htmlspecialchars($imagen_src) ?>" alt="Apariencia de <?= htmlspecialchars($modelo_nombre) ?>">
                                </div>
                            <?php endforeach;
                        endif; ?>

                    </div>
                </div>

                <!-- Columna del Texto -->
                <div class="col-lg-4">
                    <div class="apariencia-texto">
                        <?php // --- Título y Texto desde el JSON ---
                        if (isset($auto['secciones']['apariencia'])): ?>
                            <h3><?= htmlspecialchars($auto['secciones']['apariencia']['titulo']) ?></h3>
                            <p><?= htmlspecialchars($auto['secciones']['apariencia']['texto']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
<!-- ======================================================= -->
<!-- === SECCIÓN DE COTIZACIÓN RÁPIDA (NUEVA) === -->
<!-- ======================================================= -->
<section id="cotizacion-rapida">
    <div class="containerCot">
        <h2>¡El auto de tus sueños te espera! COTIZAR AHORA</h2>
        
        <form id="quick-quote-form" class="contenteForm">
            <div class="formC">

                <!-- Campos del formulario limpios y con validación HTML5 -->
                <input name="nombre" class="form-control mid-size" type="text" placeholder="Nombre(s)*" required minlength="2" maxlength="50">
                <input name="apellido" class="form-control mid-size" type="text" placeholder="Apellidos*" required minlength="2" maxlength="50">
                <input name="telefono" class="form-control mid-size" type="tel" placeholder="Teléfono*" required pattern="[0-9]{10}" title="Ingresa un teléfono de 10 dígitos" maxlength="10">
                <input name="email" class="form-control mid-size" type="email" placeholder="Email*" required maxlength="50">

                <!-- CORRECCIÓN: El modelo ya está seleccionado, lo mostramos en un campo deshabilitado -->
                <input name="modelo" class="form-control mid-size selModelo" type="text" value="<?= htmlspecialchars($modelo_nombre) ?>" disabled>

                <div class="btn-container">
                    <button type="submit" class="btn btn-red btnjq botonformu">COTIZAR</button>
                </div>
                
                <!-- El checkbox de privacidad es importante -->
                <div class="finForm">
                    <div class="custom-control custom-checkbox mt-2">
                        <input type="checkbox" class="custom-control-input" id="checkAviso" required>
                        <label class="custom-control-label" for="checkAviso">
                            He leído y acepto el <a href="/privacy.aspx" target="_blank">Aviso de Privacidad</a>
                        </label>
                    </div>
                </div>

            </div>
        </form>
    </div>
</section>
    <!-- AQUÍ IRÁN LAS SECCIONES DE APARIENCIA, CONFORT, ETC. -->
    
    <section id="colores" class="container py-5">
      <div class="row">
        <div class="col-md-6 text-center mb-4">
          <h2><?= htmlspecialchars($auto['modelo']) ?></h2>
          <img id="auto-img" src="<?= htmlspecialchars($auto['imagen_principal']) ?>" alt="<?= htmlspecialchars($auto['modelo']) ?>" class="img-fluid">
        </div>
        <div class="col-md-6">
          <div class="config-box">
            <div class="section-title">VERSIONES</div>
            <div class="version-container">
              <?php foreach ($auto['versiones'] as $i => $version): ?>
                <div class="version <?= $i === 0 ? 'version-active' : '' ?>" data-index="<?= $i ?>">
                  <?= htmlspecialchars($version['tipo']) ?>
                </div>
              <?php endforeach; ?>
            </div>
            <div id="version-contenido"></div>
          </div>
        </div>
      </div>
    </section>
  </main>

  <?php include('contenido/footer.php'); ?>
  
<!-- === SCRIPTS COMBINADOS === -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  
  <!-- === LÍNEA AÑADIDA PARA OWL CAROUSEL === -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>```

  
  <script>
    document.addEventListener('DOMContentLoaded', function() {
        const headerWrapper = document.querySelector('.sticky-header-wrapper');
        // El offset ahora es simplemente la altura del bloque sticky completo
        const offset = headerWrapper.offsetHeight; 

        const navLinks = document.querySelectorAll('#sub-nav .nav-link');
        navLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const targetId = this.getAttribute('href');
                const targetElement = document.querySelector(targetId);
                
                if (targetElement) {
                    const elementPosition = targetElement.getBoundingClientRect().top;
                    // La posición correcta es la posición del elemento + el scroll actual - el offset
                    const offsetPosition = elementPosition + window.pageYOffset - offset;
                
                    window.scrollTo({ top: offsetPosition, behavior: 'smooth' });
                }
            });
        });

        // Actualizamos el offset del ScrollSpy para que sea más preciso
        const scrollSpy = new bootstrap.ScrollSpy(document.body, {
            target: '#sub-nav',
            offset: offset + 1
        });
    });

    // === CÓDIGO NUEVO PARA ACTIVAR OWL CAROUSEL ===
    $(document).ready(function(){
      $(".apariencia-slider").owlCarousel({
        items: 1,       // Muestra una imagen a la vez
        loop: true,     // El carrusel se repite
        nav: true,      // Muestra las flechas de navegación
        dots: false,    // Oculta los puntos de navegación
        navText: ["<",">"] // Texto para las flechas (puedes usar íconos de Font Awesome aquí)
      });
    });
    document.getElementById('quick-quote-form').addEventListener('submit', function(event) {
        event.preventDefault(); // Previene que la página se recargue

        const form = event.target;
        const nombre = form.querySelector('[name="nombre"]').value;
        const telefono = form.querySelector('[name="telefono"]').value;
        const checkAviso = form.querySelector('#checkAviso').checked;

        // Validación simple
        if (!checkAviso) {
            // Si tienes SweetAlert, puedes usarlo aquí. Si no, una alerta normal funciona.
            alert('Por favor, acepta el Aviso de Privacidad para continuar.');
            return;
        }

        // Si todo está bien, mostramos un mensaje de éxito
        alert(`¡Gracias, ${nombre}! Un asesor se pondrá en contacto contigo a la brevedad.`);
        
        // Aquí es donde en el futuro enviarías los datos a un script de PHP por correo
        // Por ahora, solo limpiamos el formulario.
        form.reset();
    });

    // --- Tu lógica del configurador de colores (sin cambios) ---
    const versiones = <?= json_encode($auto['versiones']) ?>;
    let versionActiva = 0;

    function renderVersion(idx) {
      versionActiva = idx;
      const version = versiones[idx];
      const contenedor = document.getElementById('version-contenido');
      let html = '';

      if (version.colores_externos && version.colores_externos.length > 0) {
        html += `<div class="color-section exteriores"><div class="section-title">COLORES EXTERIORES</div><div class="color-grid">`;
        version.colores_externos.forEach((c, i) => {
          html += `<div class="color-option ${i === 0 ? 'color-active' : ''}" data-ruta="${c.ruta}">
                      <img src="${c.color}" alt="${c.nombre}">
                      <p>${c.nombre}</p>
                   </div>`;
        });
        html += `</div></div>`;
      }
      
      if (version.colores_internos && version.colores_internos.length > 0) {
        html += `<div class="color-section interiores"><div class="section-title">COLORES INTERIORES</div><div class="color-grid">`;
        version.colores_internos.forEach((c, i) => {
          html += `<div class="color-option">
                      <img src="${c.ruta}" alt="${c.nombre}">
                      <p>${c.nombre}</p>
                   </div>`;
        });
        html += `</div></div>`;
      }

      contenedor.innerHTML = html;

      contenedor.querySelectorAll('.color-option[data-ruta]').forEach(el => {
        el.addEventListener('click', () => {
          contenedor.querySelectorAll('.color-option').forEach(e => e.classList.remove('color-active'));
          el.classList.add('color-active');
          if (el.dataset.ruta) {
            document.getElementById('auto-img').src = el.dataset.ruta;
          }
        });
      });
      
      if (version.colores_externos && version.colores_externos.length > 0) {
        document.getElementById('auto-img').src = version.colores_externos[0].ruta;
      } else {
        document.getElementById('auto-img').src = '<?= htmlspecialchars($auto['imagen_principal']) ?>';
      }
    }

    renderVersion(0);

    document.querySelectorAll('.version').forEach((el, idx) => {
      el.addEventListener('click', () => {
        document.querySelectorAll('.version').forEach(e => e.classList.remove('version-active'));
        el.classList.add('version-active');
        renderVersion(idx);
      });
    });
  </script>

</body>
</html>