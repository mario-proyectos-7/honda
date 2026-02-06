<?php /* contacto.php */ ?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Formulario de Contacto</title>
  <link rel="stylesheet" href="style2.css"> <!-- Ajustar si tu CSS tiene otro nombre -->
  <style>
    .hidden { display: none; }
  </style>
</head>
<body>

  <section class="formulario-section">
    <div class="form-container">
      <h2>Contáctanos</h2>
      <form method="POST" action="https://submit.jotform.com/submit/200626906344857/" target="_blank">

        <!-- Campos comunes primero -->
        <div class="form-group">
          <label for="nombre">Nombre completo:</label>
          <input type="text" name="q4_nombreCompleto" id="nombre" required>
        </div>

        <div class="form-group">
          <label for="telefono">Teléfono:</label>
          <input type="tel" name="q5_telefono" id="telefono" required>
        </div>

        <div class="form-group">
          <label for="correo">Correo electrónico:</label>
          <input type="email" name="q6_correoElectronico" id="correo" required>
        </div>

        <!-- Selector de tipo de solicitud -->
        <div class="form-group">
          <label for="tipo">Tipo de solicitud:</label>
          <select name="q3_tipoDe" id="tipo" required>
            <option value="">Seleccione una opción</option>
            <option value="Cotización">Cotización</option>
            <option value="Prueba de manejo">Prueba de manejo</option>
            <option value="Servicio">Servicio</option>
          </select>
        </div>

        <!-- Cotización -->
        <div class="form-section hidden" id="cotizacion-fields">
          <div class="form-group">
            <label for="modelo-interes">Modelo de interés:</label>
            <input type="text" name="q7_modeloInteres" id="modelo-interes">
          </div>
          <div class="form-group">
            <label for="anio-cot">Año:</label>
            <input type="text" name="q8_anioCotizacion" id="anio-cot">
          </div>
          <div class="form-group">
            <label for="version">Versión:</label>
            <input type="text" name="q9_version" id="version">
          </div>
        </div>

        <!-- Prueba de manejo -->
        <div class="form-section hidden" id="prueba-fields">
          <div class="form-group">
            <label for="modelo-prueba">Modelo a probar:</label>
            <input type="text" name="q10_modeloProbar" id="modelo-prueba">
          </div>
          <div class="form-group">
            <label for="fecha">Fecha:</label>
            <input type="date" name="q11_fecha" id="fecha">
          </div>
          <div class="form-group">
            <label for="hora">Hora:</label>
            <input type="time" name="q12_hora" id="hora">
          </div>
        </div>

        <!-- Servicio -->
        <div class="form-section hidden" id="servicio-fields">
          <div class="form-group">
            <label for="modelo-serv">Modelo de tu vehículo:</label>
            <input type="text" name="q13_modeloServicio" id="modelo-serv">
          </div>
          <div class="form-group">
            <label for="anio-serv">Año:</label>
            <input type="text" name="q14_anioServicio" id="anio-serv">
          </div>
          <div class="form-group">
            <label for="km">Kilometraje:</label>
            <input type="text" name="q15_kilometraje" id="km">
          </div>
          <div class="form-group">
            <label for="tipo-serv">Tipo de servicio:</label>
            <input type="text" name="q16_tipoServicio" id="tipo-serv">
          </div>
        </div>

        <!-- Comentarios -->
        <div class="form-group">
          <label for="comentarios">Comentarios:</label>
          <textarea name="q17_comentarios" id="comentarios" rows="4"></textarea>
        </div>

        <!-- CAPTCHA -->
        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
        <div class="g-recaptcha" data-sitekey="TU_CLAVE_PUBLICA_DE_RECAPTCHA"></div>

        <!-- Botón -->
        <div class="form-group">
          <button type="submit">Enviar</button>
        </div>
      </form>
    </div>
  </section>

  <script>
    const tipoSelect = document.getElementById('tipo');
    const cotizacion = document.getElementById('cotizacion-fields');
    const prueba = document.getElementById('prueba-fields');
    const servicio = document.getElementById('servicio-fields');

    tipoSelect.addEventListener('change', () => {
      const tipo = tipoSelect.value;
      cotizacion.classList.add('hidden');
      prueba.classList.add('hidden');
      servicio.classList.add('hidden');

      if (tipo === 'Cotización') cotizacion.classList.remove('hidden');
      if (tipo === 'Prueba de manejo') prueba.classList.remove('hidden');
      if (tipo === 'Servicio') servicio.classList.remove('hidden');
    });
  </script>

</body>
</html>
