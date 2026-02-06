<?php
// Usamos $_SERVER['DOCUMENT_ROOT'] para obtener la ruta raíz del proyecto en el servidor.
// Esto asegura que siempre encuentre el archivo JSON sin importar desde dónde se incluya el header.
$archivoJson = $_SERVER['DOCUMENT_ROOT'] . '/datos/catalogo.json';
$autos = [];

if (file_exists($archivoJson)) {
    $contenido = file_get_contents($archivoJson);
    // Tu código para remover el BOM (perfecto)
    if (substr($contenido, 0, 3) === "\xEF\xBB\xBF") {
        $contenido = substr($contenido, 3);
    }
    $autos = json_decode($contenido, true) ?? [];
}
?>

<header class="main-menu">
  <!-- Franja blanca superior -->
  <div class="top-bar bg-honda-white">
    <div class="logo-container">
      <!-- El enlace del logo ahora apunta a la raíz del sitio -->
<!-- LÍNEA MODIFICADA -->
<a href="/" class="honda-logo-link">
  <img src="/images/logo.png" alt="Logo Honda" class="honda-logo-img">
</a>
      <!-- Botón hamburguesa (solo en móvil) -->
      <button class="menu-toggle" aria-label="Abrir menú">☰</button>
    </div>
  </div>

  <!-- Franja gris oscuro con menú -->
  <nav class="menu-bar bg-honda-gray-600 position-relative">
    <ul class="menu-list">
      <li class="dropdown mega-menu">
        <a>Autos Nuevos ▾</a>
        <div class="mega-submenu">
          <div class="mega-container">
            <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-6 g-3">
              <?php foreach ($autos as $autoItem): ?>
                <?php if (isset($autoItem['marca']) && trim($autoItem['marca']) === "Honda"): ?>
                  <div class="col">
                    <div class="mega-product text-center">
                      <!-- RUTA ABSOLUTA -->
                      <a href="/configurador.php?id=<?= htmlspecialchars($autoItem['id']) ?>">
                        <!-- RUTA ABSOLUTA -->
                        <img src="/<?= htmlspecialchars($autoItem['imagen_principal']) ?>"
                             alt="<?= htmlspecialchars($autoItem['modelo']) ?>"
                             class="img-fluid" loading="lazy"
                             style="max-height:140px; object-fit:contain;">
                      </a>
                      <h5 class="mega-model mt-2"><?= htmlspecialchars($autoItem['modelo']) ?></h5>
                      <div class="mega-buttons d-flex justify-content-center gap-2 mt-2">
                        <!-- RUTA ABSOLUTA -->
                        <a class="btn home-cta" href="/configurador.php?id=<?= htmlspecialchars($autoItem['id']) ?>#cotizar">Cotízalo</a>
                        <!-- RUTA ABSOLUTA -->
                        <a class="btn home-cta" href="/configurador.php?id=<?= htmlspecialchars($autoItem['id']) ?>">Configúralo</a>
                      </div>
                    </div>
                  </div>
                <?php endif; ?>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </li>
      <!-- RUTAS ABSOLUTAS para todos los enlaces del menú -->
      <li><a href="/financiamiento.php">Financiamiento</a></li>
      <li><a href="/servicio.php">Servicio Postventa</a></li>
      <li><a href="https://www.fameseminuevos.com/#/home/fameseminuevos" target="_blank">Seminuevos</a></li>
      <li><a href="/cotizacion.php">Cotización</a></li>
      <li><a href="/prueba-manejo.php">Prueba de manejo</a></li>
      <li><a href="/nosotros.php">Nosotros</a></li>
    </ul>
  </nav>
</header>

<!-- Script y Estilos del Header (Sin cambios, ya están bien) -->
<script>
document.addEventListener("DOMContentLoaded", () => {
  const toggleBtn = document.querySelector(".menu-toggle");
  const menuList = document.querySelector(".menu-list");
  const dropdownLinks = document.querySelectorAll(".dropdown > a");

  toggleBtn.addEventListener("click", () => {
    menuList.classList.toggle("active");
    toggleBtn.classList.toggle("open");
  });

  dropdownLinks.forEach(link => {
    link.addEventListener("click", (e) => {
      if (window.innerWidth <= 1000) {
        e.preventDefault();
        const submenu = link.nextElementSibling;
        submenu.classList.toggle("open");
      }
    });
  });
});
</script>

<style>
/* Contenedor del mega menú */
.mega-submenu {
  display: none;
  position: fixed; /* ahora se posiciona respecto a la pantalla */
  top: 100px; /* ajusta según altura de tu menú superior */
  left: 0;
  width: 100vw; /* ocupa todo el ancho */
  background: #fff;
  padding: 30px 0; /* solo arriba/abajo */
  z-index: 9999;
  box-shadow: 0 4px 8px rgba(0,0,0,0.15);
}

/* Mostrar en hover (desktop) */
.dropdown:hover .mega-submenu,
.mega-submenu.open {
  display: block;
}

/* Contenedor centrado dentro del mega menú */
.mega-container {
  max-width: 1400px;
  margin: 0 auto;
  padding: 0 20px; /* espacio a los lados */
}

/* Columnas */
.mega-submenu .col {
  padding: 15px;
}

/* Producto */
.mega-product img {
  max-height: 140px;
  object-fit: contain;
  display: block;
  margin: 0 auto;
}

.mega-model {
  font-size: 14px;
  margin-top: 8px;
}

.mega-buttons .btn {
  font-size: 12px;
  padding: 4px 8px;
}

</style>
