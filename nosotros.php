<!doctype html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Honda - Nosotros</title>
  <?php include('contenido/head.php'); ?>

  <!-- Swiper CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.css">

  <style>
    /* Fuente global */
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif !important;
      font-size: 1rem;
      font-weight: 400;
      line-height: 1.5;
      color: #3c3c3c;
      background-color: #fff;
      text-align: left;
    }

    /* Slider */
    #home-slider {
      width: 100%;
      position: relative;
      overflow: hidden;
    }
    .swiper-wrapper { display: flex; }
    .swiper-slide { flex-shrink: 0; width: 100%; }
    .slider--bg-img img {
      width: 100%;
      height: auto;
      object-fit: cover;
      display: block;
    }

    /* Overlay sutil en el lado derecho */
    .swipe-hint-overlay {
      position: absolute;
      top: 0;
      right: 0;
      width: 35%;
      height: 100%;
      background: linear-gradient(to left, rgba(200,0,0,0.3), transparent);
      z-index: 30;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      animation: fadeOut 1s forwards;
    }
    .swipe-hint-arrow {
      font-size: 90px;
      color: #fff;
      text-shadow: 0 0 12px #c00, 0 0 20px rgba(255,0,0,0.7);
      animation: moveArrow 1s infinite;
    }
    .swipe-hint-text {
      margin-top: 10px;
      font-size: 26px;
      font-weight: bold;
      color: #fff;
      text-transform: uppercase;
      text-shadow: 2px 2px 6px rgba(0,0,0,0.8);
      letter-spacing: 1px;
    }
    @keyframes moveArrow {
      0%, 100% { transform: translateX(0); opacity: 0.8; }
      50% { transform: translateX(20px); opacity: 1; }
    }
    @keyframes fadeOut {
      0% { opacity: 1; }
      70% { opacity: 1; }
      100% { opacity: 0; visibility: hidden; }
    }

    /* Decoración líneas rojas */
    .border-b-3-red-xs {
      width: 60px;
      height: 4px;
      background-color: #c00;
    }

    /* Títulos más pequeños */
    h1.text-honda-2xl {
      font-size: 1.6rem;
      font-weight: bold;
    }
    h3 {
      font-size: 1.25rem;
      font-weight: bold;
    }

    /* Cuadros tipo tarjeta Honda */
    .gray-box {
      background-color: #ececec;
      padding: 2rem;
      border-radius: 8px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.08);
      margin-bottom: 2rem;
    }

    
/* Ajustes de imagen Brand */
#intro .col-md-8 {
  display: block;
  margin-left: auto;
  margin-right: auto;
}

/* Espaciado vertical entre cuadros */
.gray-box {
  background-color: #ececec;
  padding: 2rem;
  border-radius: 8px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.08);
  margin-bottom: 2rem; /* Separación entre cuadros */
}
.magazine-text {
    column-count: 2;
    column-gap: 3rem;
    font-size: 0.95rem;   /* letra más pequeña */
    line-height: 1.4;     /* menos espacio entre líneas */
    text-align: justify;
    margin: 0 2rem;       /* margen interno */
  }

  /* Subtítulos permanecen en su columna */
  .magazine-text h4,
  .magazine-text h6 {
    font-size: 1.05rem;
    margin-top: 1.2rem;
    margin-bottom: 0.6rem;
  }

  /* Elementos que deben ocupar todo el ancho */
  .magazine-text img,
  .magazine-text video {
    column-span: all;
    display: block;
    margin: 1.5rem auto;
  }
  .row.g-0 { margin: 0; }

.flip {
  perspective: 1000px;
  position: relative;
  width: 100%;
  padding-top: 100%; /* mantiene cuadrado */
}

.flip .front,
.flip .back {
  position: absolute;
  top: 0; left: 0;
  width: 100%; height: 100%;
  background-size: cover;
  background-position: center;
  backface-visibility: hidden;
  border-radius: 0;
  transition: transform 0.6s;
}

.flip .back {
  transform: rotateY(180deg);
  display: flex;
  align-items: center;
  justify-content: center;
  text-align: center;
  padding: 10px;
  box-sizing: border-box;
}

.flip-text {
  color: black;
  font-weight: bold;
  font-size: 1.2rem;
}

.flip:hover .front { transform: rotateY(180deg); }
.flip:hover .back { transform: rotateY(360deg); }

/* Franja roja del año */
.year-banner {
  position: absolute;
  top: 5px;
  right: 5px;
  background-color: red;
  color: white;
  padding: 2px 6px;
  font-weight: bold;
  border-radius: 3px;
  font-size: 0.9rem;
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
  </style>
</head>
<body>
  <?php include('contenido/header.php'); ?>

  <!-- Slider -->
  <div id="home-slider" class="swiper">
    <div class="swiper-wrapper">
      <?php
        $dir = __DIR__ . "/images/nosotros/carrusel";
        $files = glob($dir . "/*.{jpg,jpeg,png,gif,webp,avif}", GLOB_BRACE) ?: [];
        foreach ($files as $file) {
          $filename = basename($file);
          echo '<div class="swiper-slide">
                  <div class="slider--bg-img">
                    <img src="images/nosotros/carrusel/' . $filename . '" alt="Nosotros Honda">
                  </div>
                </div>';
        }
      ?>
    </div>

    <!-- Overlay con flecha y texto -->
    <div class="swipe-hint-overlay">
      <i class="fa fa-angle-right swipe-hint-arrow" aria-hidden="true"></i>
      <div class="swipe-hint-text">Desliza</div>
    </div>
  </div>

  <section id="intro" class="container py-5">

<!-- BRAND -->
<div class="mb-5 text-center">
  <h1 class="text-honda-2xl avant-garde-bold-bolder">Brand</h1>
  <div class="border-b-3-red-xs mx-auto my-3"></div>
  <p class="col-md-10 offset-md-1 mx-auto">
    Desde sus inicios, hasta ahora y hacia el futuro. Con su filosofía única, Honda aspira a ser una marca en armonía con la gente de todo el mundo.
  </p>
  <div class="text-center">
    <img src="images/nosotros/brand/1.jpg" alt="Honda" 
         class="img-fluid rounded shadow col-md-8 mt-3">
  </div>
  <div class="text-center pt-4">
    <a href="https://global.honda/en/brand/?utm_source=mexico&amp;utm_medium=web&amp;utm_campaign=corporate" 
       target="_blank" 
       class="btn btn-danger px-4 py-2 rounded">
       Conoce más
    </a>
  </div>
</div>

<!-- COMPROMISO AMBIENTAL -->
<div class="mb-5">
  <h1 class="text-center text-honda-2xl avant-garde-bold-bolder">El compromiso ambiental de Honda</h1>
  <div class="border-b-3-red-xs mx-auto my-3"></div>

  <div class="row g-4 mt-4">
    <div class="col-md-6">
      <div class="gray-box">
        <h3>Símbolo y lema ambiental global</h3>
        <p>Como miembro responsable de la comunidad, Honda se esfuerza por contribuir a la salud y la preservación del medio ambiente, en todas y cada una de sus actividades. Además, está comprometida a introducir tecnología ambiental de punta para lograr emisiones más limpias, mejorar la economía de combustible y aplicar fuentes de energía alternativas para toda su línea de productos.</p>
        <p>En Honda hemos adoptado, como lema ambiental corporativo, la frase "Blue Skies for Our Children" con el objetivo de inspirar a nuestra compañía a alcanzar el objetivo de reducir las emisiones de dióxido de carbono (CO2), tanto en nuestros productos como en los procesos y operaciones que se llevan a cabo en nuestras diversas plantas en todo el mundo.</p>
      </div>
    </div>
    <div class="col-md-6">
      <div class="gray-box">
        <h3>Lema global ambiental de Honda “Blue Skies for Our Children”</h3>
        <p>Cuando los ingenieros de Honda aceptaron, en 1970, el gran reto de cumplir con los más estrictos estándares de emisiones establecidos por el gobierno de los Estados Unidos de Norteamérica, crearon la frase "Blue Skies for Our Children", la cual utilizaron como grito de guerra para comprometer todos sus esfuerzos a la obtención de este objetivo.</p>
        <p>De esta forma, en Honda, deseamos transferir la alegría y libertad de la movilidad, a las próximas generaciones (nuestros niños), por medio de contribuir a la creación de una sociedad sustentable en donde las personas puedan disfrutar de la vida (cielos azules). Actualmente, con este lema, deseamos representar la pasión que tiene Honda hacia el compromiso ambiental, que hemos establecido desde la fundación de nuestra marca y que no vacilaremos en alcanzar a futuro.</p>
      </div>
    </div>
  </div>
</div>

<!-- COMPONENTES DEL SÍMBOLO -->
<div class="gray-box text-center mb-5">
  <h3>Componentes y connotaciones del símbolo ambiental global</h3>
  <p>El símbolo que Honda utiliza fue creado para transmitir nuestro lema ambiental: <em>Blue Skies for Our Children</em>...</p>
  <img src="images/nosotros/brand/2.png" 
       alt="Corporativo Honda" 
       class="img-fluid d-block mx-auto my-3 rounded shadow-sm col-md-6">
  <video controls
         class="d-block mx-auto rounded shadow col-md-8">
    <source src="images/nosotros/brand/3.mp4" type="video/mp4">
  </video>
</div>

<!-- POLÍTICA AMBIENTAL -->
<div class="mb-5">
    <h3 class="mt-5">Política Ambiental</h3>
    <p>Honda de México está comprometida con la protección del medio ambiente y la conservación de los recursos naturales, y dirige sus operaciones con el mayor cuidado para la preservación del medio ambiente.</p>
    <p>Como parte de la responsabilidad hacia la sociedad, Honda de México reconoce que la gestión ambiental de sus operaciones es una obligación, así mismo, Honda de México las dirige de acuerdo con los siguientes principios:</p>
    <p>Honda de México cumple con las leyes ambientales aplicables, federales, estatales y locales, así como también con las políticas internas de Honda de México y otros compromisos específicos que la organización determine.</p>
    <p>Honda de México establece y mejora continuamente un sistema de gestión ambiental para monitorear y controlar los impactos ambientales de sus operaciones.</p>
    <p>Honda de México implementa métodos para prevenir la contaminación, reducir las emisiones a la atmosfera y la generación de residuos.</p>
  </div>
</section>


<section id="acerca" class="container py-5">

  <!-- HONDA DE MÉXICO -->
  <div class="text-center mb-5">
    <h1 class="text-honda-2xl avant-garde-bold-bolder">Honda de México</h1>
    <div class="border-b-3-red-xs mx-auto my-3"></div>
  </div>
   <!-- Párrafo central ancho completo -->
   <div class="row mb-4">
    <div class="col-12">
      <p class="lead text-center">El crecimiento de Honda en México</p>
    </div>
  </div>

  <div class="row mb-5">
    <!-- Columna izquierda -->
    <div class="col-md-6">
      <h2 class="h4 mb-3">La misión de Honda de enriquecer el bienestar social, económico y educativo de las comunidades y la sociedad, a través de la participación corporativa e individual, ha encontrado en México un terreno fértil.</h2>
      <p>En 1985, después de un cuidadoso análisis, nace Honda de México, S.A. de C.V. para, un año después, iniciar la construcción de la primera planta de Honda en el país, ubicada en El Salto, Jalisco.</p>
      <p>Para 1988, se contaba apenas con 51 empleados enfocados en la producción de autopartes y de la motocicleta CBR-1000. Sin embargo, en 1995 se dio inicio a la fabricación de automóviles con el Honda Accord y, a partir de 2007, se cambió a la fabricación del modelo Honda CR-V.</p>
      <p>Actualmente, más de un cuarto de siglo después, la planta de El Salto agrupa a más de 2,000 asociados, dedicados a la producción de más de 70,000 vehículos anualmente. Incluyendo la producción de diferentes modelos de motocicletas y refacciones para el mercado nacional y de exportación. La gran capacidad del personal mexicano para desarrollar los productos Honda, así como la enorme aceptación de éstos en el país y en los mercados más exigentes del mundo, fueron factores clave en el crecimiento de las operaciones de Honda en el país.</p>
      <p>Dicho crecimiento siguió su curso en el 2012 con la construcción de una segunda planta de Honda en México, ubicada en Celaya, Guanajuato; esta planta cuenta con una inversión que alcanza los 800 millones de dólares y ha generado alrededor de 3,200 nuevos empleos directos. Además de la nueva planta de manufactura de automóviles, en septiembre de 2013 arrancó la construcción de una planta de transmisiones en Celaya, Guanajuato, con una inversión de 470 millones de dólares.</p>
    </div>

    <!-- Columna derecha -->
    <div class="col-md-6">
      <video preload="auto" autoplay loop muted playsinline class="w-100 rounded mb-3">
        <source src="images/nosotros/mexico/1.mp4" type="video/mp4">
      </video>
      <p>Esta planta está dedicada a la producción de Transmisiones de velocidad Continuamente Variable (CVT) y ofrecerá empleo a 1,500 nuevos asociados una vez que supere un nivel de producción de 700 mil unidades anuales.</p>
      <p>Siguiendo el curso del crecimiento de Honda en México, el 21 de febrero de 2014 se inauguró la planta de automóviles en Celaya, Guanajuato. Esta planta inició operaciones con la producción del Fit 2015 y tiene una capacidad anual de producción de automóviles de 200 mil unidades.</p>
    </div>
  </div>

  <!-- POLÍTICA DE CALIDAD -->
  <div class="text-center mb-5">
  <h1 class="text-honda-2xl avant-garde-bold-bolder">Política de Calidad</h1>
    <div class="border-b-3-red-xs mx-auto my-3"></div>
  </div>

  <!-- Párrafo central ancho completo -->
  <div class="row mb-4">
    <div class="col-12">
      <p class="lead text-center">Manteniendo un punto de vista global, estamos dedicados a proveer productos de la máxima calidad a un precio razonable para la satisfacción del cliente en todo el mundo.</p>
    </div>
  </div>

  <div class="row">
    <!-- Columna izquierda -->
    <div class="col-md-6">
      <h3 class="h5 mb-3">Elementos de la Política de Calidad</h3>

      <h6 class="fw-bold">Manteniendo un punto de vista global.</h6>
      <p>Desde su fundación, Honda ha dirigido sus actividades corporativas “manteniendo un punto de vista internacional”. Hoy en día, Honda lleva a cabo sus negocios en países diseminados por todo el mundo y organizados en cuatro regiones: Japón, Las Américas, Europa y Asia / Oceanía.</p>
      <p>Este crecimiento es el resultado de los esfuerzos de todos los asociados de Honda para mejorar la calidad de nuestro trabajo, adaptándonos a las diversas necesidades de cada comunidad local y proporcionando productos y servicios que superan las expectativas de los clientes en esas regiones.</p>
      <p>Mientras que Honda continúa manteniendo su punto de vista internacional, tal como lo hemos hecho desde la fundación de la compañía, ahora es esencial que enfoquemos nuestro negocio en la contribución hacia el desarrollo sostenible de la sociedad, basado en un “punto de vista global”.</p>

      <h6 class="fw-bold mt-4">Estamos dedicados.</h6>
      <p>Son los asociados unidos para un propósito común los responsables del éxito de Honda. El uso del término “nosotros” reconoce la importancia de cada asociado que forma parte de la compañía. El término “nosotros” implica un sentimiento de confianza entre los asociados.</p>
      <p>“Dedicación” reconoce que el verdadero gozo proviene de hacer algo que se considera digno de mérito algo que una persona puede dedicarse.</p>

      <h6 class="fw-bold mt-4">Proveer productos de la máxima calidad a un precio razonable.</h6>
      <p>Honda está comprometida a ofrecer a nuestros clientes productos del máximo valor por su precio. Esto comienza con nuestro compromiso de desarrollar y fabricar productos de la máxima calidad... al mismo tiempo que incorporamos las expectativas del cliente en cuanto a seguridad, protección del medio ambiente y alto rendimiento.</p>
    </div>

    <!-- Columna derecha -->
    <div class="col-md-6">
      <img src="images/nosotros/mexico/2.jpg" alt="Política de Calidad" class="w-100 rounded mb-3">
      <p>Nuestros productos están fabricados de acuerdo con las normas de calidad más altas del mundo y nuestras actividades de ventas y servicios están concebidas para proporcionar gozo y satisfacción a nuestros clientes.</p>
      <p>También debemos ofrecer nuestros productos a un precio razonable. Por bueno que sea un producto, si el cliente cree que no ofrece valor, no lo comprara.</p>
      <p>Las dos metas – productos de la máxima calidad y un precio razonable – están generalmente en pugna entre sí. Sin embargo, él autentico progreso se obtiene encontrando nuevos medios de satisfacer ambas metas simultáneamente.</p>

      <h6 class="fw-bold mt-4">Para la satisfacción del cliente en todo el mundo.</h6>
      <p>Nuestra subsistencia está garantizada solamente por la existencia de los clientes que compran nuestros productos. Por lo tanto, cada uno de nosotros, independientemente de nuestra posición, debemos hacer lo máximo posible para satisfacer – e incluso superar – las expectativas de cada uno de nuestros clientes en todo el mundo.</p>
      <p>La “satisfacción del cliente” va más allá del mero cumplimiento de las necesidades o deseos específicos del cliente. Debemos satisfacer las necesidades de nuestros clientes y anticipar los cambios sociales y culturales, así como nuestros estilos de vida cambiantes.</p>
    </div>
  </div>
</section>

<style>
</style>
<section id="timeline" class="container-fluid">
  <div class="mt-2 d-flex flex-column">
    <h1 class="text-center text-honda-2xl avant-garde-bold-bolder">Línea de tiempo</h1>
    <div class="border-b-3-red-xs"></div>

    <div class="row g-0" id="timeline-cards"></div> <!-- g-0 elimina espacios -->
  </div>
</section>

<script>
  const eventos = {
    1: {year:"1985", text:"Fundación de Honda de México, S.A. de C.V."},
    2: {year:"1986", text:"Inicia la construcción de la planta de motos y autopartes en El Salto, Jalisco."},
    3: {year:"1988", text:"Inicia la producción de motocicletas y autopartes."},
    4: {year:"1991", text:"Inicia la producción de cubiertas para podadoras."},
    5: {year:"1992", text:"Inicia la comercialización de Productos de Fuerza y proyecto de producción de defensas para autos."},
    6: {year:"1994", text:"Inicia la construcción de la planta de automóviles en El Salto, Jalisco."},
    7: {year:"1995", text:"Inician las operaciones de la planta de autos."},
    8: {year:"1996", text:"Inicia la producción de partes para motos de Estados Unidos."},
    9: {year:"1997", text:"Inicia la producción de autopartes."},
    10: {year:"1997", text:"Se obtiene la certificación internacional de calidad ISO 9002."},
    11: {year:"1999", text:"Inicia la producción de motores para Accord."},
    12: {year:"2000", text:"Inicia la exportación de Accord a Estados Unidos."},
    13: {year:"2001", text:"Se obtiene la certificación internacional de gestión ambiental ISO 14000."},
    14: {year:"2003", text:"Inicia el ensamble de Accord 7ª generación."},
    15: {year:"2006", text:"Inician las operaciones de almacén propio."},
    16: {year:"2007", text:"Inician las operaciones de nuevo centro de entrenamiento."},
    17: {year:"2007", text:"Inicia la producción de CR-V."},
    18: {year:"2008", text:"Se logra la producción de 200 mil unidades en autos."},
    19: {year:"2008", text:"Inicia la producción de MUV."},
    20: {year:"2011", text:"Productos de Fuerza llega a 500 mil clientes satisfechos."},
    21: {year:"2012", text:"Inicia la construcción de la planta de automóviles en Celaya, Guanajuato."},
    22: {year:"2013", text:"Inicia la construcción de la planta de transmisiones en Celaya, Guanajuato."},
    23: {year:"2014", text:"Inician las operaciones de la planta de automóviles en Celaya, Guanajuato."},
    25: {year:"2016", text:"La primera producción en serie Acura NSX sale de la línea en el Performance Manufacturing Center en Ohio, EE. UU."},
    26: {year:"2017", text:"Honda celebra el hito de la producción mundial de 100 millones de unidades para las motocicletas Super Cub Series."},
    27: {year:"2018", text:"Marc Márquez gana su quinto título del Campeonato de MotoGP de FIM."},
    28: {year:"2019", text:"Honda logra 1 millón de vehículos vendidos en México."},
    29: {year:"2020", text:"Inicia la producción de NAVi en El Salto, Jalisco."},
    30: {year:"2021", text:"Honda vuelve a la exportación de motocicletas."},
    31: {year:"2023", text:"Honda logra 1 millón de motocicletas producidas en México."}
  };

  document.addEventListener("DOMContentLoaded", () => {
    const container = document.getElementById("timeline-cards");
    for (let i = 1; i <= 31; i++) {
      if (i === 24) continue; // omitimos la 24
      const card = document.createElement("div");
      card.className = "contflip col-2";
      card.innerHTML = `
        <div class="flip">
          <div class="front" style="background-image: url('images/nosotros/linea/${i}.jpg')">
            <div class="year-banner">${eventos[i].year}</div>
          </div>
          <div class="back" style="background-image: url('images/nosotros/linea/${i}back.jpg')">
            <p class="flip-text">${eventos[i].text}</p>
          </div>
        </div>
      `;
      container.appendChild(card);
    }
  });
</script>

<section id="historia" class="container-fluid py-5">
  <h3 class="text-center text-honda-2xl avant-garde-bold-bolder">Historia</h3>
  <div class="border-b-3-red-xs mb-4"></div>

  <div class="col-md-8 offset-md-2">
    <p class="text-center mb-3">
      En octubre de 1946, Soichiro Honda estableció el Instituto Honda de Investigación Técnica en Hanamatsu, Japón, creando pequeños motores de 2 tiempos. A través de los años, Honda se ha dedicado a perfeccionar cada uno de sus productos, colocándose así como una compañía caracterizada por su innovación y preocupación por el medio ambiente.
    </p>
    <p class="text-center">
      En Honda decidimos no sólo enfocarnos en los automóviles, sino también en crear tecnología amigable que sirva al ser humano en su vida diaria. Con esto, buscamos no sólo apoyar la investigación y desarrollo de nuevas tecnologías, sino además promover los valores del trabajo responsable y el compromiso con la comunidad.
    </p>
    <div class="separator mt-4"></div>
  </div>
</section>

<?php include('contenido/redes-sociales.php'); ?>
  <?php include('contenido/footer.php'); ?>

  <!-- Swiper JS -->
  <script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>
  <script>
    const swiper = new Swiper('#home-slider', {
      loop: true,
      autoplay: {
        delay: 4000,
        disableOnInteraction: false,
      },
      effect: 'fade',
      fadeEffect: { crossFade: true },
      observer: true,
      observeParents: true
    });
  </script>
</body>
</html>