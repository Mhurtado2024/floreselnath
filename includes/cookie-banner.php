<!-- Banner de Cookies -->
<div id="cookie-banner" class="cookie-banner" style="display: none;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 col-md-7 mb-3 mb-md-0">
                <p class="mb-0">
                    <i class="bi bi-cookie"></i>
                    <strong>Este sitio utiliza cookies</strong> para mejorar tu experiencia de navegación y realizar análisis estadísticos.
                    Al continuar navegando, aceptas nuestra
                    <a href="politica-privacidad.php" class="text-white text-decoration-underline" target="_blank">Política de Privacidad</a>.
                </p>
            </div>
            <div class="col-lg-4 col-md-5 text-md-end">
                <button class="btn btn-light btn-sm me-2" onclick="acceptCookies()">
                    <i class="bi bi-check-circle"></i> Aceptar
                </button>
                <button class="btn btn-outline-light btn-sm" onclick="rejectCookies()">
                    <i class="bi bi-x-circle"></i> Rechazar
                </button>
            </div>
        </div>
    </div>
</div>

<style>
.cookie-banner {
    position: fixed;
    bottom: 0;
    left: 0;
    right: 0;
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.98) 0%, rgba(118, 75, 162, 0.98) 100%);
    color: white;
    padding: 1.5rem 0;
    box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.3);
    z-index: 9999;
    animation: slideUp 0.5s ease-out;
}

@keyframes slideUp {
    from {
        transform: translateY(100%);
    }
    to {
        transform: translateY(0);
    }
}

.cookie-banner p {
    font-size: 0.95rem;
    line-height: 1.6;
}

.cookie-banner a {
    color: white;
    font-weight: 600;
}

.cookie-banner a:hover {
    color: #FFD700;
}

.cookie-banner .btn {
    font-weight: 600;
    padding: 0.5rem 1.5rem;
    border-radius: 25px;
}

.cookie-banner .btn-light:hover {
    background: #FFD700;
    color: #764ba2;
}

.cookie-banner .btn-outline-light:hover {
    background: rgba(255, 255, 255, 0.2);
}

@media (max-width: 768px) {
    .cookie-banner p {
        font-size: 0.85rem;
        text-align: center;
    }

    .cookie-banner .btn {
        width: 48%;
        padding: 0.4rem 1rem;
        font-size: 0.9rem;
    }
}
</style>

<script>
// Verificar si el usuario ya aceptó/rechazó las cookies
document.addEventListener('DOMContentLoaded', function() {
    const cookieConsent = localStorage.getItem('cookieConsent');

    if (!cookieConsent) {
        // Mostrar el banner después de 2 segundos
        setTimeout(function() {
            document.getElementById('cookie-banner').style.display = 'block';
        }, 2000);
    }
});

function acceptCookies() {
    localStorage.setItem('cookieConsent', 'accepted');
    hideCookieBanner();

    // Aquí puedes activar cookies de analytics si las tienes
    console.log('Cookies aceptadas');
}

function rejectCookies() {
    localStorage.setItem('cookieConsent', 'rejected');
    hideCookieBanner();

    // Aquí puedes desactivar cookies no esenciales
    console.log('Cookies rechazadas - Solo cookies esenciales activas');
}

function hideCookieBanner() {
    const banner = document.getElementById('cookie-banner');
    banner.style.animation = 'slideDown 0.5s ease-out';

    setTimeout(function() {
        banner.style.display = 'none';
    }, 500);
}

// Animación de salida
const slideDownKeyframes = `
@keyframes slideDown {
    from {
        transform: translateY(0);
    }
    to {
        transform: translateY(100%);
    }
}
`;

const style = document.createElement('style');
style.textContent = slideDownKeyframes;
document.head.appendChild(style);
</script>
