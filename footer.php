<!-- Footer Styles -->
<link rel="stylesheet" href="css/global/footer.css">

<br/>
<br/>
<footer class="footer mt-5 py-5 text-white">

  <div class="container">
    <div class="row g-4">
      <div class="col-lg-3 col-md-6">
        <h5 class="fw-bold mb-3 border-bottom border-white pb-2">Síguenos!!</h5>
        <div class="social-icons d-flex gap-3">
          <a href="https://www.instagram.com/floreselnath?igsh=OTVlZjQ3dG1uMW1q" target="_blank" class="text-white">
            <i class="bi bi-instagram fs-2"></i>
          </a>
          <a href="https://wa.me/56946894771?text=Hola%20quiero%20más%20información" target="_blank" class="text-white">
            <i class="bi bi-whatsapp fs-2"></i>
          </a>
        </div>
      </div>

      <div class="col-lg-3 col-md-6">
        <h5 class="fw-bold mb-3 border-bottom border-white pb-2">Terapias</h5>
        <ul class="list-unstyled">
          <li class="mb-2">✅ FLORES DE BACH</li>
          <li class="mb-2">✅ GEOMETRÍA SAGRADA</li>
          <li class="mb-2">✅ REIKI</li>
          <li class="mb-2">✅ CRUZ DE ANKH</li>
          <li class="mb-2">✅ BIOMAGNETISMO</li>
          <li class="mb-2">✅ TAMEANA</li>
        </ul>
      </div>

      <div class="col-lg-3 col-md-6">
        <h5 class="fw-bold mb-3 border-bottom border-white pb-2">Contacto</h5>
        <ul class="list-unstyled">
          <li class="mb-2"><i class="bi bi-phone me-2"></i><a href="https://wa.me/56946894771" target="_blank" class="text-white text-decoration-none">+56946894771</a></li>
          <li class="mb-2"><i class="bi bi-envelope me-2"></i><a href="contacto.php" class="text-white text-decoration-none">Envíanos un mensaje</a></li>
          <li class="mb-2"><i class="bi bi-geo-alt-fill me-2"></i>Quilpué, Región de Valparaíso</li>
        </ul>
      </div>

      <div class="col-lg-3 col-md-6">
        <h5 class="fw-bold mb-3 border-bottom border-white pb-2">Legal</h5>
        <ul class="list-unstyled">
          <li class="mb-2"><i class="bi bi-shield-check me-1"></i> <a href="politica-privacidad.php" class="text-white text-decoration-none">Política de Privacidad</a></li>
          <li class="mb-2"><i class="bi bi-file-text me-1"></i> <a href="terminos.php" class="text-white text-decoration-none">Términos y Condiciones</a></li>
          <li class="mb-2"><i class="bi bi-cookie me-1"></i> <a href="politica-privacidad.php#cookies" class="text-white text-decoration-none">Política de Cookies</a></li>
          <li class="mb-2"><i class="bi bi-gear me-1"></i> <a href="admin/" class="text-white text-decoration-none">Administrar</a></li>
        </ul>
      </div>
    </div>

    <hr class="my-4 border-white opacity-25">

    <div class="text-center mb-3">
      <p class="small text-white-50 mb-2">
        <i class="bi bi-info-circle-fill"></i>
        Este sitio recopila información de navegación con fines estadísticos y de mejora del servicio.
        <br>
        Al utilizar este sitio, aceptas nuestra
        <a href="politica-privacidad.php" class="text-white text-decoration-underline">Política de Privacidad</a>
        y nuestros
        <a href="terminos.php" class="text-white text-decoration-underline">Términos y Condiciones</a>.
      </p>
    </div>

    <p class="text-center mb-0">&copy; 2025 FLORESELNATH. Todos los derechos reservados.</p>
  </div>
</footer>

<!-- Botón de WhatsApp Flotante -->
<a href="https://wa.me/56946894771?text=Hola%2C%20quiero%20más%20información" target="_blank" class="whatsapp-float-btn">
  <i class="bi bi-whatsapp"></i>
</a>

<!-- Botón Volver Arriba -->
<a href="#" class="back-to-top d-flex justify-content-center align-items-center">
  <i class="bi bi-arrow-up-short fs-3 text-white"></i>
</a>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Inicializar todos los dropdowns de Bootstrap
document.addEventListener('DOMContentLoaded', function() {
    console.log('Inicializando dropdowns...');

    // Método 1: Inicialización automática de Bootstrap
    var dropdownElementList = [].slice.call(document.querySelectorAll('[data-bs-toggle="dropdown"]'));
    console.log('Dropdowns encontrados:', dropdownElementList.length);

    var dropdownList = dropdownElementList.map(function(dropdownToggleEl) {
        return new bootstrap.Dropdown(dropdownToggleEl);
    });

    // Método 2: Forzar click manual en el dropdown del usuario
    const userDropdown = document.getElementById('userDropdown');
    if (userDropdown) {
        console.log('User dropdown encontrado, agregando listener manual');
        userDropdown.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            const menu = this.nextElementSibling;
            if (menu && menu.classList.contains('dropdown-menu')) {
                menu.classList.toggle('show');
                console.log('Toggled dropdown menu, show:', menu.classList.contains('show'));
            }
        });

        // Cerrar al hacer click fuera
        document.addEventListener('click', function(e) {
            if (!userDropdown.contains(e.target)) {
                const menu = userDropdown.nextElementSibling;
                if (menu && menu.classList.contains('show')) {
                    menu.classList.remove('show');
                }
            }
        });
    }
});
</script>
</body>
</html>
