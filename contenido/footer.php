<!-- BOTÓN FLOTANTE WHATSAPP -->
<div class="whatsapp-float">
  <input type="checkbox" id="whatsapp-toggle">
  <label for="whatsapp-toggle" class="whatsapp-btn">
    <i class="fa fa-whatsapp"></i>
  </label>

  <div class="whatsapp-options">
    <a href="https://wa.me/5213312345678?text=Hola%2C%20quiero%20una%20cotización" target="_blank">
      <i class="fa fa-file-invoice-dollar"></i> Cotización
    </a>
    <a href="https://wa.me/5213312345678?text=Hola%2C%20quiero%20información%20de%20postventa" target="_blank">
      <i class="fa fa-tools"></i> Postventa
    </a>
    <a href="https://wa.me/5213312345678?text=Hola%2C%20quiero%20agendar%20una%20prueba%20de%20manejo" target="_blank">
      <i class="fa fa-car"></i> Prueba de manejo
    </a>
  </div>
</div>

<style>
/* ===== BOTÓN PRINCIPAL ===== */
.whatsapp-float {
  position: fixed;
  bottom: 20px;
  right: 20px;
  z-index: 2000;
}
.whatsapp-btn {
  background-color: #25d366; 
  color: white;
  font-size: 28px;
  width: 60px;
  height: 60px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  box-shadow: 0 4px 8px rgba(0,0,0,0.3);
  transition: transform 0.3s;
}
.whatsapp-btn:hover {
  transform: scale(1.1);
}

/* ===== OPCIONES DESPLEGABLES ===== */
.whatsapp-options {
  display: flex;
  flex-direction: column;
  position: absolute;
  bottom: 70px;
  right: 0;
  opacity: 0;
  visibility: hidden;
  transition: all 0.3s ease-in-out;
}
.whatsapp-options a {
  background: white;
  color: #333;
  text-decoration: none;
  padding: 10px 14px;
  border-radius: 8px;
  margin-bottom: 10px;
  font-size: 14px;
  display: flex;
  align-items: center;
  gap: 6px;
  box-shadow: 0 3px 6px rgba(0,0,0,0.2);
  transition: background 0.2s;
}
.whatsapp-options a:hover {
  background: #f5f5f5;
}

/* ===== TOGGLE ===== */
#whatsapp-toggle {
  display: none;
}
#whatsapp-toggle:checked ~ .whatsapp-options {
  opacity: 1;
  visibility: visible;
  transform: translateY(0);
}
</style>

<!-- FOOTER -->
<footer class="honda-footer bg-honda-gray-footer text-white">
  <div class="container py-5">
    <div class="footer-columns">

      <!-- Columna 1: Opciones del header -->
      <div class="footer-column">
        <h5>Opciones</h5>
        <ul class="list-unstyled">
          <li><a href="/autos">Autos Nuevos</a></li>
          <li><a href="/acura">Financiamiento</a></li>
          <li><a href="/servicio.php">Servicio Postventa</a></li>
          <li><a href="https://www.fameseminuevos.com/#/home/fameseminuevos">Seminuevos</a></li>
          <li><a href="/cotizacion.php">Cotización</a></li>
          <li><a href="/prueba-manejo.php">Prueba de manejo</a></li>
          <li><a href="nosotros.php">Nosotros</a></li>
        </ul>
      </div>

      <!-- Columna 2: Modelos Honda -->
      <div class="footer-column">
        <h5>Modelos Honda</h5>
        <ul class="list-unstyled">
          <?php
          // Filtrar solo Honda usando la variable $autos cargada en index
          $autosHonda = array_filter($autos, fn($a) => isset($a['marca']) && trim($a['marca']) === 'Honda');
          foreach ($autosHonda as $auto_item): ?>
            <li>
              <a href="/configurador.php?id=<?= htmlspecialchars($auto_item['id']) ?>">
                <i class="fa fa-car"></i> <?= htmlspecialchars($auto_item['modelo']) ?>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>

      <!-- Columna 3: Ubicación, redes, teléfono -->
      <div class="footer-column">
        <h5>Contacto</h5> 
        <p>Paseo Lázaro Cárdenas #451 Col. Morelos.<br>Uruapan, Michoacán.</p>
        <p>Tel: <a href="tel:+524525247500">(452) 524 7500 EXT 309</a></p>
        <ul class="list-inline">
          <li class="list-inline-item"><a href="https://www.facebook.com/people/Honda-Uruapan/" target="_blank"><i class="fa fa-facebook"></i></a></li>
          <li class="list-inline-item"><a href="https://www.instagram.com/hondauruapan/" target="_blank"><i class="fa fa-instagram"></i></a></li>
        </ul>
        <p><a href="/privacy.aspx">Aviso de privacidad</a></p>
      </div>

    </div>
  </div>

  <div class="footer-bottom text-center py-3">
    <p>2025 © Honda - Todos los derechos reservados.</p>
  </div>
</footer>
