<!doctype html>
<html lang="es" xml:lang="es" class="no-js">
<head>
  <title>Honda - Uruapan</title>
  <?php include('contenido/head.php'); ?>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
/* ============================
   Reset y fuente
   ============================ */
   body {
  margin: 0;
  padding: 0;
  font-family: 'Poppins', sans-serif;
}

/* ============================
   Sección modelos (fondo gris)
   ============================ */
.contentSectionO {
  background-color: #d9d9d9;
  padding: 2rem 0;
}

.products-submenu--product {
  text-align: left;
  margin-bottom: 2rem;
  padding: 0 0.5rem;
  display: flex;
  flex-direction: column;
  align-items: center;
}

.products-submenu--image img {
  border-radius: 6px;
  max-width: 95%;
  margin: 0 auto;
  display: block;
}

.products-submenu--model {
  margin: 0.8rem 0;
  font-size: 1.1rem;
  font-weight: bold;
  color: #444;
  text-align: center;
}

.products-submenu--content {
  display: flex;
  justify-content: center;
  gap: 10px;
  width: 95%;
}

.btn.home-cta {
  flex: 1;
  border: 2px solid #aaa;
  background-color: #fff;
  color: #666;
  border-radius: 0;
  font-weight: 500;
  padding: 0.35rem 0.8rem;
  font-size: 0.85rem;
  text-align: center;
  transition: all 0.2s ease-in-out;
}
.btn.home-cta:hover {
  background-color: #f7f7f7;
  border-color: #888;
  color: #444;
}

/* ============================
   CTA cards
   ============================ */
#maintenance {
  padding-left: 2rem;
  padding-right: 2rem;
  margin-bottom: 0 !important;
  padding-bottom: 2rem;
  background-color: #f7f7f7;
}

#maintenance > .container-fluid {
  padding-left: 1rem;
  padding-right: 1rem;
}

#maintenance .maintenance-row > [class*="col-"] {
  padding-left: 1rem;
  padding-right: 1rem;
  display: flex;
}

.cta-card {
  background-color: #d9d9d9;
  border-radius: 6px;
  border: 1px solid #ddd;
  text-align: center;
  padding: 0.8rem;
  flex: 1;
  display: flex;
  flex-direction: column;
  justify-content: flex-start;
}

.cta-card > a {
  display: block;
  color: inherit;
  text-decoration: none;
  height: 100%;
}

.cta-card-img img {
  max-width: 40%;
  height: auto;
  display: block;
  margin: 0 auto 0.3rem auto;
}

.cta-card-content h5 {
  font-weight: 600;
  font-size: 1rem;
  margin-bottom: 0.2rem;
}

.cta-card-content p {
  font-size: 0.85rem;
  line-height: 1.3;
  margin-bottom: 0;
}

/* ============================
   Redes sociales
   ============================ */
.social-networks-buttons {
  margin: 0;
  padding: 0;
}

.social-networks-buttons li {
  list-style: none;
}

.social-networks-buttons a {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 50px;
  height: 50px;
  border-radius: 50%;
  background-color: #ccc;
  border: 2px solid #fff;
  box-shadow: 0 4px 6px rgba(0,0,0,0.15);
  font-size: 20px;
  color: #262626;
  transition: all 0.3s ease;
}

.social-networks-buttons a:hover {
  transform: translateY(-3px);
  background-color: #b3b3b3;
  color: #000;
}

.social-networks-buttons a.facebook:hover { color: #3b5998; }
.social-networks-buttons a.twitter:hover { color: #1da1f2; }
.social-networks-buttons a.youtube:hover { color: #ff0000; }
.social-networks-buttons a.instagram:hover { color: #e1306c; }
.social-networks-buttons a.linkedin:hover { color: #0077b5; }

.social-networks-buttons i {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 100%;
  height: 100%;
  line-height: 1;
}

/* ============================
   Ajustes responsive
   ============================ */
@media (max-width: 767.98px) {
  #maintenance {
    padding-left: 1rem;
    padding-right: 1rem;
  }
  #maintenance .cta-card-img img {
    max-width: 70%;
    margin-bottom: 0.4rem;
  }
  #maintenance .cta-card {
    padding: 0.6rem;
  }
  #maintenance .cta-card-content h5 {
    font-size: 0.95rem;
  }
  #maintenance .cta-card-content p {
    font-size: 0.8rem;
  }
}

@media (max-width: 576px) {
  .social-networks-buttons a {
    width: 40px;
    height: 40px;
    font-size: 16px;
  }
  .social-networks-buttons i {
    line-height: 40px;
  }
  #social-networks h2 {
    font-size: 1.2rem;
    letter-spacing: -0.3px;
  }
}

/* ============================
   Formulario Honda
   ============================ */
.bg-honda-gray-200 {
  background-color: #f5f5f5;
}

.form-wrapper {
  background: #f5f5f5; /* gris claro Honda */
  padding: 40px 20px;
  border-radius: 0;
  box-shadow: none;
  width: 100%;
  max-width: 100%;
}

.contact-form-wrapper {
  width: 100%;
  max-width: 100%;
  padding: 20px 15px;
  border-radius: 0;
}

.text-honda-red h2 {
  color: #c00;
  font-weight: 700;
  font-size: 1.5rem;
  margin-bottom: 1rem;
}

.contact-form-input,
.contact-form-input-size,
textarea.contact-form-input-size,
.zp-input,
.zp-textarea,
.zp-form-field select {
  width: 100%;
  font-size: 0.9rem;
  padding: 8px 10px;
  margin-bottom: 0.8rem;
  border: 1px solid #ccc;
  border-radius: 4px;
  box-sizing: border-box;
}

.contact-form-input:focus,
.zp-input:focus,
.zp-textarea:focus,
.zp-form-field select:focus {
  outline: none;
  border-color: #c00;
  box-shadow: 0 0 5px rgba(204,0,0,0.3);
}

.zp-form-field {
  margin-bottom: 15px;
}

.zp-label {
  font-size: 0.9rem;
  font-weight: 600;
  margin-bottom: 5px;
  display: block;
}

.zp-button,
.btn-primary-honda {
  background-color: #c00;
  color: #fff;
  font-weight: bold;
  font-size: 1rem;
  padding: 10px 20px;
  border: none;
  width: 100%;
  text-transform: uppercase;
  cursor: pointer;
  transition: all 0.2s ease-in-out;
}

.zp-button:hover,
.btn-primary-honda:hover {
  background-color: #a00;
}

.zp-form-grid {
  width: 100%;
  max-width: 1200px;
  margin: 0 auto;
  text-align: left;
}

/* Ajuste final: campos ocupan todo el ancho de la pantalla */
.row.w-100.mx-0.row-cols-1.row-cols-md-2.px-1 > .col {
  padding-left: 0;
  padding-right: 0;
}

</style>



</head>

<body>

<?php
  $archivoJson = __DIR__ . "/datos/catalogo.json";
  $autos = [];

  if (file_exists($archivoJson)) {
      $contenido = file_get_contents($archivoJson);
      if (substr($contenido, 0, 3) === "\xEF\xBB\xBF") {
          $contenido = substr($contenido, 3);
      }
      $autos = json_decode($contenido, true) ?? [];
  }
  ?>
  <?php include('contenido/header.php'); ?>

  <!-- Carrusel -->
  <div id="hondaCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-touch="true" data-bs-interval="4000">
    <div class="carousel-inner">
      <div class="carousel-item active">
        <img src="banners/1.webp" class="d-block w-100" alt="Banner Honda 1">
      </div>
      <div class="carousel-item">
        <img src="banners/2.webp" class="d-block w-100" alt="Banner Honda 2">
      </div>
      <div class="carousel-item">
        <img src="banners/3.webp" class="d-block w-100" alt="Banner Honda 3">
      </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#hondaCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#hondaCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon"></span>
    </button>
    <div class="carousel-indicators">
      <button type="button" data-bs-target="#hondaCarousel" data-bs-slide-to="0" class="active"></button>
      <button type="button" data-bs-target="#hondaCarousel" data-bs-slide-to="1"></button>
      <button type="button" data-bs-target="#hondaCarousel" data-bs-slide-to="2"></button>
    </div>
  </div>



  <!-- Sección modelos -->
  <section class="contentSectionO contentSection1 full lazyLoadedBackground">
    <div class="container-fluid">
      <div id="block2">
        <div class="row pad-top-1x fondo-selector">
          <div class="col-12 fondo-selector"></div>
        </div>
        <div class="row justify-content-center pad-bottom-1x products-submenu--wrapper
                    row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-6">
          <?php foreach ($autos as $auto): ?>
            <?php if (isset($auto['marca']) && trim($auto['marca']) === "Honda"): ?>
              <div class="products-submenu--product col">
                <div class="products-submenu--image">
                  <a href="configurador.php?id=<?= htmlspecialchars($auto['id']) ?>">
                    <img src="<?= htmlspecialchars($auto['imagen_principal']) ?>"
                         alt="<?= htmlspecialchars($auto['modelo']) ?>"
                         class="img-fluid" loading="lazy" width="250" height="142">
                  </a>
                </div>
                <h5 class="products-submenu--model"><?= htmlspecialchars($auto['modelo']) ?></h5>
                <div class="products-submenu--content">
                  <a class="btn home-cta" href="configurador.php?id=<?= htmlspecialchars($auto['id']) ?>#cotizar">Cotízalo</a>
                  <a class="btn home-cta" href="configurador.php?id=<?= htmlspecialchars($auto['id']) ?>">Configúralo</a>
                </div>
              </div>
            <?php endif; ?>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>

<!-- Sección CTA cards -->
<section id="maintenance" class="py-5">
  <div class="container-fluid">
    <div class="row maintenance-row gy-4 justify-content-center">

      <!-- Tarjeta 1 -->
      <div class="col-12 col-sm-6 col-md-3">
        <div class="cta-card">
          <a href="/finance">
            <div class="cta-card-img">
              <img src="images/cartas/1.svg" alt="Honda Finance" class="img-fluid">
            </div>
            <div class="cta-card-content">
              <h5>Honda Finance</h5>
              <p>Conoce Honda Finance y comienza a darle forma a tus sueños.</p>
            </div>
          </a>
        </div>
      </div>

      <!-- Tarjeta 2 -->
      <div class="col-12 col-sm-6 col-md-3">
        <div class="cta-card">
          <a href="/promos#autos">
            <div class="cta-card-img">
              <img src="images/cartas/2.svg" alt="Promociones" class="img-fluid">
            </div>
            <div class="cta-card-content">
              <h5>Promociones</h5>
              <p>Descubre las promociones exclusivas que Honda tiene para ti.</p>
            </div>
          </a>
        </div>
      </div>

      <!-- Tarjeta 3 -->
      <div class="col-12 col-sm-6 col-md-3">
        <div class="cta-card">
          <a href="/mapa-distribuidores?seccion=autos">
            <div class="cta-card-img">
              <img src="images/cartas/3.svg" alt="Ubícanos" class="img-fluid">
            </div>
            <div class="cta-card-content">
              <h5>Ubícanos</h5>
              <p>Encuentra la ubicación de tu distribuidor Honda más cercano y visítanos para cualquier consulta.</p>
            </div>
          </a>
        </div>
      </div>

      <!-- Tarjeta 4 -->
      <div class="col-12 col-sm-6 col-md-3">
        <div class="cta-card">
          <a href="#contact">
            <div class="cta-card-img">
              <img src="images/cartas/4.svg" alt="Envíanos un mensaje" class="img-fluid">
            </div>
            <div class="cta-card-content">
              <h5>Envíanos un mensaje</h5>
              <p>Comunícate con un asesor para agendar una prueba de manejo o solicitar informes de financiamiento.</p>
            </div>
          </a>
        </div>
      </div>

      <!-- Tarjeta 5 -->
      <div class="col-12 col-sm-6 col-md-3">
        <div class="cta-card">
          <a href="tel:55 1209 1818">
            <div class="cta-card-img">
              <img src="images/cartas/5.svg" alt="Llámanos" class="img-fluid">
            </div>
            <div class="cta-card-content">
              <h5>Llámanos</h5>
              <p>Habla con un asesor para agendar una prueba de manejo o solicitar informes de financiamiento.</p>
            </div>
          </a>
        </div>
      </div>

      <!-- Tarjeta 6 -->
      <div class="col-12 col-sm-6 col-md-3">
        <div class="cta-card">
          <a href="/recall?section=autos">
            <div class="cta-card-img">
              <img src="images/cartas/6.svg" alt="Llamado a revisión" class="img-fluid">
            </div>
            <div class="cta-card-content">
              <h5>Llamado a revisión</h5>
              <p>Descubre si tu Honda tiene un llamado a revisión.</p>
            </div>
          </a>
        </div>
      </div>

      <!-- Tarjeta 7 -->
      <div class="col-12 col-sm-6 col-md-3">
        <div class="cta-card">
          <a href="/autos/mantenimiento">
            <div class="cta-card-img">
              <img src="images/cartas/7.svg" alt="Servicio autos" class="img-fluid">
            </div>
            <div class="cta-card-content">
              <h5>Servicio autos</h5>
              <p>Consulta los precios de mantenimiento y manual de Propietario de tu Honda.</p>
            </div>
          </a>
        </div>
      </div>

      <!-- Tarjeta 8 -->
      <div class="col-12 col-sm-6 col-md-3">
        <div class="cta-card">
          <a href="/mapa-distribuidores?seccion=autos&amp;cita=1">
            <div class="cta-card-img">
              <img src="images/cartas/8.svg" alt="Agenda tu cita" class="img-fluid">
            </div>
            <div class="cta-card-content">
              <h5>Cita de servicio</h5>
              <p>Agenda una cita de servicio para tu auto Honda con cualquiera de nuestros distribuidores autorizados.</p>
            </div>
          </a>
        </div>
      </div>

    </div>
  </div>
</section>
<?php include('redes-sociales.php'); ?>

<!-- Sección Formulario Cotización -->
<section id="cotizacion" class="py-5" style="background-color:#f7f7f7;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-12 col-md-8">
        <?php include('formularios/cotizacion.php'); ?>
      </div>
    </div>
  </div>
</section>


  <?php include('contenido/footer.php'); ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
