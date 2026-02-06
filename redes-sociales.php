<style>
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

<!-- Sección Redes Sociales -->
<section id="social-networks" class="py-4">
  <div class="container text-center">
    <h2 class="mb-4 fw-bold">Síguenos en nuestras redes sociales oficiales</h2>
    <ul class="social-networks-buttons d-flex justify-content-center gap-3">
      <li>
        <a href="https://www.facebook.com/Honda-Uruapan/" target="_blank">
          <i class="fa-brands fa-facebook-f"></i>
        </a>
      </li>
      <li>
        <a href="https://www.youtube.com/user/hondademexico" target="_blank">
          <i class="fa-brands fa-youtube"></i>
        </a>
      </li>
      <li>
        <a href="https://www.instagram.com/hondauruapan/" target="_blank">
          <i class="fa-brands fa-instagram"></i>
        </a>
      </li>
    </ul>
  </div>
</section>