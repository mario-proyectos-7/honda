<!doctype html>
<html lang="es" xml:lang="es" class="no-js">
<head>
  <title>Financiamiento - Honda Uruapan</title>
  <?php include('contenido/head.php'); ?>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    /* Estilos específicos para la página de financiamiento */
    :root {
        --honda-red: #cc0000;
        --pearl-gray: #f7f7f7;
        --dark-text: #262626;
    }

    /* Hero Section (Banner principal) */
    .finance-hero {
        position: relative;
        text-align: center;
        color: white;
    }

    .finance-hero img {
        width: 100%;
        height: 60vh;
        object-fit: cover;
        filter: brightness(0.6); /* Oscurece la imagen para que el texto resalte */
    }

    .finance-hero-text {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 90%;
    }

    .finance-hero-text h1 {
        font-size: 3.5rem;
        font-weight: 700;
        text-shadow: 2px 2px 8px rgba(0,0,0,0.7);
    }
    
    .finance-hero-text p {
        font-size: 1.25rem;
        font-weight: 300;
        text-shadow: 1px 1px 4px rgba(0,0,0,0.7);
    }

    /* Sección de Introducción */
    .intro-section {
      background-color: var(--pure-white, #fff);
    }

    .intro-section h2 {
      font-weight: 600;
      color: var(--dark-text);
      border-left: 5px solid var(--honda-red);
      padding-left: 15px;
    }
    
    .intro-section .lead {
      color: #555;
    }

    /* Sección de Ventajas (usa un estilo de tarjeta similar al de tu index) */
    .benefits-section {
        background-color: var(--pearl-gray); /* Mismo fondo gris que tus CTA cards */
    }

    .benefit-card {
        background-color: #e9e9e9; /* Un gris ligeramente más oscuro para contraste */
        border-radius: 6px;
        border: 1px solid #ddd;
        text-align: center;
        padding: 2rem 1.5rem;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .benefit-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 15px rgba(0,0,0,0.1);
    }

    .benefit-card .icon {
        width: 60px;
        height: 60px;
        margin-bottom: 1.5rem;
        color: var(--honda-red);
    }

    .benefit-card h5 {
        font-weight: 600;
        font-size: 1.2rem;
        color: var(--dark-text);
        margin-bottom: 0.5rem;
    }
    
    .benefit-card p {
        font-size: 0.95rem;
        color: #666;
        line-height: 1.5;
    }

    /* Ajustes responsivos */
    @media (max-width: 767.98px) {
        .finance-hero img { height: 50vh; }
        .finance-hero-text h1 { font-size: 2.5rem; }
        .finance-hero-text p { font-size: 1rem; }
    }

  </style>
</head>

<body>

  <?php include('contenido/header.php'); ?>

  <main>
    <!-- 1. Hero Section -->
    <section class="finance-hero">
      <img src="banners/2.webp" alt="Financiamiento Honda">
      <div class="finance-hero-text">
        <h1 class="mb-3">Financiamiento y Seguros Honda</h1>
        <p>Conoce nuestros planes de financiamiento y seguros diseñados para ti.</p>
      </div>
    </section>

    <!-- 2. Sección de Introducción (Como en la imagen de inspiración) -->
    <section class="intro-section py-5">
      <div class="container">
        <div class="row align-items-center justify-content-center">
          <div class="col-lg-10">
            <div class="row">
              <div class="col-md-5 mb-4 mb-md-0">
                <h2>Conoce nuestras opciones de crédito automotriz.</h2>
              </div>
              <div class="col-md-7">
                <p class="lead">En <strong>Honda Uruapan</strong> queremos que tu experiencia en nuestra agencia exceda tus expectativas. Nuestros asesores trabajan con personas de todo tipo de ocupaciones y se aseguran de que nuestros clientes encuentren el plan de financiamiento que se adecua a sus necesidades.</p>
                <a href="#cotizacion" class="btn btn-primary-honda" style="width: auto; padding: 10px 30px;">Contacta un Asesor</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 3. Sección de Ventajas con Tarjetas -->
    <section class="benefits-section py-5">
      <div class="container">
        <div class="text-center mb-5">
          <h2 class="fw-bold">Ventajas de Financiar con Nosotros</h2>
          <p class="lead text-muted">Disfruta de beneficios exclusivos al adquirir tu Honda.</p>
        </div>
        <div class="row gy-4 justify-content-center">

          <!-- Ventaja 1 -->
          <div class="col-md-6 col-lg-3 d-flex">
            <div class="benefit-card">
              <svg class="icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 12c0-1.232-.046-2.453-.138-3.662a4.006 4.006 0 00-3.7-3.7 48.678 48.678 0 00-7.324 0 4.006 4.006 0 00-3.7 3.7c-.092 1.21-.138 2.43-.138 3.662v.513a5.035 5.035 0 003.25 4.811l3.5 1.75a5.035 5.035 0 004.5 0l3.5-1.75a5.035 5.035 0 003.25-4.811v-.513zM5.25 12c0-1.232.046-2.453.138-3.662a4.006 4.006 0 013.7-3.7 48.678 48.678 0 017.324 0 4.006 4.006 0 013.7 3.7c.092 1.21.138 2.43.138 3.662v.513a5.035 5.035 0 01-3.25 4.811l-3.5 1.75a5.035 5.035 0 01-4.5 0l-3.5-1.75a5.035 5.035 0 01-3.25-4.811v-.513z" /></svg>
              <h5>Planes Flexibles</h5>
              <p>Ofrecemos esquemas de crédito y arrendamiento que se adaptan a tu presupuesto y estilo de vida.</p>
            </div>
          </div>

          <!-- Ventaja 2 -->
          <div class="col-md-6 col-lg-3 d-flex">
            <div class="benefit-card">
              <svg class="icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
              <h5>Respuesta Rápida</h5>
              <p>Analizamos tu solicitud de manera ágil para que estrenes tu Honda lo antes posible.</p>
            </div>
          </div>

          <!-- Ventaja 3 -->
          <div class="col-md-6 col-lg-3 d-flex">
            <div class="benefit-card">
              <svg class="icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.75A.75.75 0 013 4.5h.75m0 0h.75A.75.75 0 015.25 6v.75m0 0v.75A.75.75 0 014.5 8.25h-.75m0 0H3.75A.75.75 0 013 7.5v-.75m9 12l-3-3m0 0l-3 3m3-3v12.75" /></svg>
              <h5>Tasas Competitivas</h5>
              <p>Accede a tasas de interés preferenciales y condiciones favorables a través de Honda Finance.</p>
            </div>
          </div>

          <!-- Ventaja 4 -->
          <div class="col-md-6 col-lg-3 d-flex">
            <div class="benefit-card">
              <svg class="icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" /></svg>
              <h5>Asesoría Personalizada</h5>
              <p>Un experto te guiará durante todo el proceso, resolviendo tus dudas y encontrando la mejor opción para ti.</p>
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- 4. Sección Formulario de Contacto (Reutilizando el tuyo) -->
    <section id="cotizacion" class="py-5" style="background-color: var(--pearl-gray);">
      <div class="container">
        <div class="text-center mb-4">
            <h2 class="fw-bold">¿Listo para dar el Siguiente Paso?</h2>
            <p class="lead text-muted">Déjanos tus datos y un asesor especializado se pondrá en contacto contigo a la brevedad.</p>
        </div>
        <div class="row justify-content-center">
          <div class="col-12 col-lg-8">
            <?php include('formularios/cotizacion.php'); ?>
          </div>
        </div>
      </div>
    </section>

  </main>

  <?php include('contenido/footer.php'); ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>