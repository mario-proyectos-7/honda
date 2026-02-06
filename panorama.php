<!DOCTYPE html>

<html lang="es">

<head>

  <meta charset="UTF-8">

  <title>Visor 360 Interactivo - Prueba</title>

  <meta name="viewport" content="width=device-width, initial-scale=1.0">



  <!-- Tus estilos globales -->

  <link rel="stylesheet" href="/css/layout.css">



  <!-- Estilo para el visor -->

  <style>

    .panorama-container {

      width: 100%;

      height: 70vh;

      background: #000;

      position: relative;

    }



    canvas {

      width: 100% !important;

      height: 100% !important;

      display: block;

    }

  </style>

</head>

<body>



  <!-- Header -->

  <?php include('header.php'); ?>



  <main>

    <section class="panorama-container" id="visor360">

      <p style="color: white; text-align:center;">Cargando visor 360...</p>

    </section>

  </main>



  <!-- Footer -->

  <?php include('footer.php'); ?>



  <!-- Librerías -->

  <script src="https://cdn.jsdelivr.net/npm/three@0.145.0/build/three.min.js"></script>

  <script src="https://cdn.jsdelivr.net/npm/three@0.145.0/examples/js/controls/OrbitControls.min.js"></script>



  <!-- Script principal -->

  <script>

    window.onload = () => {

      const container = document.getElementById('visor360');

      container.innerHTML = '';



      const scene = new THREE.Scene();

      const camera = new THREE.PerspectiveCamera(75, container.clientWidth / container.clientHeight, 0.1, 1000);

      camera.position.z = 0.1;



      const renderer = new THREE.WebGLRenderer({ antialias: true });

      renderer.setSize(container.clientWidth, container.clientHeight);

      container.appendChild(renderer.domElement);



      // Controles de cámara (rotación/zoom con mouse)

      const controls = new THREE.OrbitControls(camera, renderer.domElement);

      controls.enableZoom = true;

      controls.enablePan = false;

      controls.rotateSpeed = 0.5;

      controls.zoomSpeed = 0.5;

      controls.enableDamping = true;

      controls.dampingFactor = 0.1;



      // Cargar imágenes tipo cubemap

      const loader = new THREE.CubeTextureLoader();

     const texture = loader.load([

  'images/dummy/right.jpg',  // derecha

  'images/dummy/left.jpg',   // izquierda

  'images/dummy/up.jpg',     // arriba

  'images/dummy/down.jpg',   // abajo

  'images/dummy/front.jpg',  // frente

  'images/dummy/back.jpg'    // atrás

]);





      scene.background = texture;



      // Render loop

      function animate() {

        requestAnimationFrame(animate);

        controls.update();

        renderer.render(scene, camera);

      }



      animate();



      // Responsive

      window.addEventListener('resize', () => {

        camera.aspect = container.clientWidth / container.clientHeight;

        camera.updateProjectionMatrix();

        renderer.setSize(container.clientWidth, container.clientHeight);

      });

    };

  </script>

</body>

</html>

