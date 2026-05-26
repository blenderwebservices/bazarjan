<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Bazar Jan | Blancos, Toallas y Almohadas Premium de Hotel</title>

  <!-- SEO Meta Tags -->
  <meta name="description" content="Especialistas en blancos, sábanas, toallas, batas de baño y artículos de hotel de alta calidad a precios accesibles. Visita la Fábrica de Almohadas JAN.">
  <meta name="keywords" content="Bazar Jan, fábrica de almohadas, blancos de hotel, sábanas de algodón, toallas premium, artículos de hotel, batas de baño, CDMX">
  <meta name="author" content="Bazar Jan">

  <!-- Fonts & Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="/app.css">
</head>
<body>

  <!-- Barra de Navegación -->
  <nav class="navbar" id="navbar">
    <div class="container">
      <a href="#inicio" class="logo">
        <i class="fa-solid fa-hotel"></i> BAZAR <span>JAN</span>
      </a>
      <div class="nav-links" id="nav-links">
        <a href="#inicio" class="nav-link">Inicio</a>
        <a href="#sobre-nosotros" class="nav-link">Nosotros</a>
        <a href="#fabrica-jan" class="nav-link">Fábrica JAN</a>
        <a href="#portafolio" class="nav-link">Portafolio</a>
        <a href="#contacto" class="nav-link">Contacto</a>
        <a href="#contacto" class="btn btn-primary nav-cta">Cotizar</a>

        @auth
          <!-- Authenticated: show Dashboard link -->
          <a href="/admin" class="btn btn-secondary nav-cta" style="margin-left:6px;">
            <i class="fa-solid fa-gauge"></i> Dashboard
          </a>
        @else
          <!-- Guest: show Login link -->
          <a href="/admin/login" class="nav-link" style="margin-left:6px; font-weight:600; opacity:0.75;">
            <i class="fa-solid fa-lock"></i> Acceso Admin
          </a>
        @endauth
      </div>
      <button class="nav-toggle" id="nav-toggle" aria-label="Abrir menú">
        <i class="fa-solid fa-bars"></i>
      </button>
    </div>
  </nav>

  <!-- Sección Hero -->
  <header id="inicio" class="hero">
    <div class="container">
      <div class="hero-grid">
        <div class="hero-content">
          <div class="hero-badge">
            <i class="fa-solid fa-award"></i> Calidad Hotelera Garantizada
          </div>
          <h1 class="hero-title">
            Calidad de Hotel en el <span>Confort de tu Hogar</span>
          </h1>
          <p class="hero-description">
            Tienda física y online especializada en la venta de blancos, toallas, sábanas, almohadas y artículos hoteleros de alta gama a precios accesibles. Ofrecemos servicio personalizado y eficiente para cubrir todas tus necesidades.
          </p>
          <div class="hero-ctas">
            <a href="#portafolio" class="btn btn-primary">Ver Portafolio</a>
            <a href="#fabrica-jan" class="btn btn-secondary">Conocer la Fábrica</a>
          </div>
        </div>

        <div class="hero-visual">
          <div class="hero-image-wrapper">
            <img src="/assets/suzanne-rushton-GZ7jGdfbC64-unsplash.jpg" alt="Cama blanca confortable de hotel" class="hero-image active">
            <img src="/assets/toa-heftiba-vdkDyBti1Jo-unsplash.jpg" alt="Blancos y sábanas premium" class="hero-image">
            <img src="/assets/laura-chouette-UyRWAcDaHlU-unsplash.jpg" alt="Batas de baño y toallas de alta calidad" class="hero-image">
            <div class="hero-image-overlay"></div>
          </div>

          <div class="hero-stat-card">
            <div class="hero-stat-icon">
              <i class="fa-solid fa-star"></i>
            </div>
            <div>
              <div class="hero-stat-num">100%</div>
              <div class="hero-stat-txt">Algodón Premium e Hipoalergénico</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </header>

  <!-- Sección Sobre Nosotros -->
  <section id="sobre-nosotros" class="about">
    <div class="container">
      <div class="section-header">
        <span class="section-tag">Sobre Nosotros</span>
        <h2 class="section-title">Nuestra Filosofía de Servicio</h2>
        <p class="section-desc">Nos impulsa el deseo de ofrecer la mejor experiencia y los productos de mayor calidad al mejor precio del mercado.</p>
      </div>

      <div class="about-tabs-container">
        <div class="about-tabs">
          <button class="about-tab-btn active" data-tab="filosofia">Filosofía</button>
          <button class="about-tab-btn" data-tab="mision">Misión</button>
          <button class="about-tab-btn" data-tab="vision">Visión</button>
          <button class="about-tab-btn" data-tab="proposito">Propósito</button>
        </div>

        <div id="filosofia" class="about-tab-content active">
          <div class="about-tab-grid">
            <h3 class="about-item-title"><i class="fa-solid fa-lightbulb"></i> Filosofía Bazar Jan</h3>
            <p class="about-item-text">
              Nuestra filosofía se basa en ofrecer productos de alta calidad a precios sumamente accesibles, acompañados de un servicio personalizado y eficiente. Buscamos satisfacer las demandas más exigentes tanto de hogares como de la industria hotelera, adaptándonos a los requerimientos específicos de cada cliente.
            </p>
          </div>
        </div>

        <div id="mision" class="about-tab-content">
          <div class="about-tab-grid">
            <h3 class="about-item-title"><i class="fa-solid fa-bullseye"></i> Nuestra Misión</h3>
            <p class="about-item-text">
              Ofrecer productos de alta calidad a precios accesibles, con un servicio personalizado y eficiente, para satisfacer las necesidades de nuestros clientes, garantizando confort y durabilidad en cada uno de nuestros blancos y textiles.
            </p>
          </div>
        </div>

        <div id="vision" class="about-tab-content">
          <div class="about-tab-grid">
            <h3 class="about-item-title"><i class="fa-solid fa-eye"></i> Nuestra Visión</h3>
            <p class="about-item-text">
              Convertirnos en el proveedor de blancos, toallas y almohadas preferido a nivel nacional, siendo reconocidos por la excelencia de nuestros productos, la transparencia en nuestros precios de fábrica y la atención excepcional a clientes residenciales y hoteleros.
            </p>
          </div>
        </div>

        <div id="proposito" class="about-tab-content">
          <div class="about-tab-grid">
            <h3 class="about-item-title"><i class="fa-solid fa-heart"></i> Nuestro Propósito</h3>
            <p class="about-item-text">
              Mejorar la calidad del descanso y el bienestar diario de las personas, proveyendo textiles suaves, acogedores e higiénicos que transformen cualquier habitación en un santuario de relajación.
            </p>
          </div>
        </div>
      </div>

      <!-- Valores -->
      <h3 class="values-title-sec">Nuestros Valores Fundamentales</h3>
      <div class="values-grid">
        <div class="value-card">
          <div class="value-icon"><i class="fa-solid fa-shield-halved"></i></div>
          <h4 class="value-name">Calidad</h4>
          <p class="value-desc">Materiales certificados que garantizan suavidad, resistencia y durabilidad lavado tras lavado.</p>
        </div>
        <div class="value-card">
          <div class="value-icon"><i class="fa-solid fa-tags"></i></div>
          <h4 class="value-name">Precios</h4>
          <p class="value-desc">Costos accesibles directo de fabricante para optimizar tu presupuesto residencial u hostelero.</p>
        </div>
        <div class="value-card">
          <div class="value-icon"><i class="fa-solid fa-handshake-angle"></i></div>
          <h4 class="value-name">Servicio</h4>
          <p class="value-desc">Asesoría individualizada y atenta para guiarte en la mejor elección de tus blancos.</p>
        </div>
        <div class="value-card">
          <div class="value-icon"><i class="fa-solid fa-bolt"></i></div>
          <h4 class="value-name">Eficiencia</h4>
          <p class="value-desc">Procesos de entrega y cotización ágiles para asegurar la disponibilidad que necesitas.</p>
        </div>
        <div class="value-card">
          <div class="value-icon"><i class="fa-solid fa-sliders"></i></div>
          <h4 class="value-name">Personalización</h4>
          <p class="value-desc">Fabricación a la medida en almohadas, bordados de toallas y tallas especiales.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Sección Fábrica de Almohadas JAN -->
  <section id="fabrica-jan" class="factory">
    <div class="container">
      <div class="factory-grid">
        <div class="factory-image-container">
          <div class="factory-img-box tall">
            <img src="/assets/sincerely-media-ak4gJjFJLIU-unsplash.jpg" alt="Pila de almohadas JAN sumamente suaves">
          </div>
          <div class="factory-img-box">
            <img src="/assets/denny-muller-s9zGsWDiFO4-unsplash.jpg" alt="Relleno de fibra de algodón de alta calidad">
          </div>
          <div class="factory-img-box">
            <img src="/assets/sincerely-media-2P4jk-ma5EE-unsplash.jpg" alt="Almohada de hotel premium armada a mano">
          </div>
        </div>

        <div class="factory-info">
          <span class="factory-subtitle">Producción Especializada</span>
          <h2 class="factory-title">Fábrica de Almohadas JAN</h2>
          <p class="factory-text">
            En la <strong>Fábrica de Almohadas JAN</strong>, combinamos tecnología textil avanzada con mano de obra detallada para confeccionar almohadas que ofrecen el balance perfecto entre soporte y suavidad. Proveemos a grandes cadenas hoteleras y distribuidores, así como a clientes particulares que buscan mejorar su calidad de sueño.
          </p>

          <div class="factory-features">
            <div class="factory-feature">
              <div class="factory-feat-icon"><i class="fa-solid fa-feather"></i></div>
              <div>
                <h4 class="factory-feat-title">Fibras Siliconadas</h4>
                <p class="factory-feat-desc">Rellenos de microfibra tacto pluma altamente resilientes.</p>
              </div>
            </div>
            <div class="factory-feature">
              <div class="factory-feat-icon"><i class="fa-solid fa-leaf"></i></div>
              <div>
                <h4 class="factory-feat-title">Hipoalergénico</h4>
                <p class="factory-feat-desc">Fundas transpirables con tratamiento antiácaros y bacterias.</p>
              </div>
            </div>
            <div class="factory-feature">
              <div class="factory-feat-icon"><i class="fa-solid fa-arrows-left-right"></i></div>
              <div>
                <h4 class="factory-feat-title">Medidas Especiales</h4>
                <p class="factory-feat-desc">Fabricamos tamaños estándar, king, queen o medidas personalizadas.</p>
              </div>
            </div>
            <div class="factory-feature">
              <div class="factory-feat-icon"><i class="fa-solid fa-hotel"></i></div>
              <div>
                <h4 class="factory-feat-title">Grado Hotelero</h4>
                <p class="factory-feat-desc">Resisten lavados industriales constantes sin deformarse.</p>
              </div>
            </div>
          </div>

          <a href="#contacto" class="btn btn-gold"><i class="fa-solid fa-file-invoice-dollar"></i> Solicitar Cotización de Almohadas</a>
        </div>
      </div>
    </div>
  </section>

  <!-- Sección Portafolio de Proyectos -->
  <section id="portafolio" class="portfolio">
    <div class="container">
      <div class="section-header">
        <span class="section-tag">Proyectos Externos</span>
        <h2 class="section-title">Portafolio de Trabajos Realizados</h2>
        <p class="section-desc">Explora nuestros equipamientos textiles, surtido de blancos en hoteles boutique, corporativos e instalaciones residenciales premium.</p>
      </div>

      <!-- Filtros, Buscador y Vista -->
      <div class="portfolio-controls">
        <div class="portfolio-filters" id="portfolio-filters">
          <button class="filter-btn active" data-filter="all">Todos</button>
          <button class="filter-btn" data-filter="Hotelería">Hotelería</button>
          <button class="filter-btn" data-filter="Residencial">Residencial</button>
          <button class="filter-btn" data-filter="Corporativo">Corporativo</button>
          <button class="filter-btn" data-filter="Personalizado">Personalizado</button>
        </div>

        <div class="portfolio-actions">
          <div class="search-wrapper">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" id="portfolio-search" class="search-input" placeholder="Buscar proyecto...">
          </div>
          <div class="view-toggles">
            <button class="view-toggle-btn active" id="view-grid" title="Vista Cuadrícula">
              <i class="fa-solid fa-grip"></i>
            </button>
            <button class="view-toggle-btn" id="view-list" title="Vista Lista">
              <i class="fa-solid fa-list"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Contenedor dinámico de proyectos -->
      <div id="portfolio-container" class="portfolio-container grid-view">
        <!-- Cargado dinámicamente desde la API -->
      </div>

      <!-- Botón para abrir modal de agregar trabajo -->
      <div class="add-work-btn-container">
        <button class="btn btn-primary" id="open-add-modal">
          <i class="fa-solid fa-circle-plus"></i> Registrar Trabajo Realizado
        </button>
      </div>
    </div>
  </section>

  <!-- Modal para Agregar Trabajo Realizado -->
  <div class="modal-overlay" id="add-work-modal">
    <div class="modal-container">
      <div class="modal-header">
        <h3 class="modal-title">Agregar Trabajo Realizado</h3>
        <button class="modal-close" id="close-add-modal"><i class="fa-solid fa-xmark"></i></button>
      </div>
      <form id="add-work-form">
        @csrf
        <div class="modal-body">
          <div class="form-group">
            <label for="proj-title" class="form-label">Título del Proyecto *</label>
            <input type="text" id="proj-title" class="form-control" placeholder="Ej. Equipamiento de Blancos - Hotel Colonial" required>
          </div>
          <div class="form-group">
            <label for="proj-desc" class="form-label">Descripción *</label>
            <textarea id="proj-desc" class="form-control" placeholder="Describe los productos entregados, cantidades y el impacto del proyecto." required></textarea>
          </div>
          <div class="form-group">
            <label for="proj-category" class="form-label">Categoría *</label>
            <select id="proj-category" class="form-control" required>
              <option value="Hotelería">Hotelería</option>
              <option value="Residencial">Residencial</option>
              <option value="Corporativo">Corporativo</option>
              <option value="Personalizado">Personalizado</option>
            </select>
          </div>
          <div class="form-group">
            <label for="proj-tags" class="form-label">Etiquetas (separadas por comas)</label>
            <input type="text" id="proj-tags" class="form-control" placeholder="Ej. sabanas, toallas, algodon, hotel">
          </div>
          <div class="form-group">
            <label for="proj-image-select" class="form-label">Imagen Ilustrativa *</label>
            <select id="proj-image-select" class="form-control" required>
              <option value="/assets/suzanne-rushton--N8Mc8yGwKQ-unsplash.jpg">Cama y Almohadas Clásicas</option>
              <option value="/assets/toa-heftiba-vdkDyBti1Jo-unsplash.jpg">Habitación con sábanas de lino</option>
              <option value="/assets/laura-chouette-UyRWAcDaHlU-unsplash.jpg">Bata de Baño y Amenities</option>
              <option value="/assets/lisha-riabinina-8BKCTwQLEHs-unsplash.jpg">Cojines y mantas decorativas</option>
              <option value="/assets/nicole-logan-hYIX_IoQ0V0-unsplash.jpg">Toallas de baño dobladas</option>
              <option value="/assets/sincerely-media-ak4gJjFJLIU-unsplash.jpg">Pila de Almohadas JAN</option>
              <option value="custom">Ingresar URL personalizada...</option>
            </select>
          </div>
          <div class="form-group" id="proj-image-url-group" style="display:none;">
            <label for="proj-image-url" class="form-label">URL de Imagen Personalizada</label>
            <input type="url" id="proj-image-url" class="form-control" placeholder="https://ejemplo.com/imagen.jpg">
          </div>
          <div class="form-group">
            <label for="proj-url" class="form-label">Enlace al Proyecto (Opcional)</label>
            <input type="url" id="proj-url" class="form-control" placeholder="https://hotelcolonial.com">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" id="cancel-add-modal">Cancelar</button>
          <button type="submit" class="btn btn-primary">Guardar Trabajo</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Sección de Contacto -->
  <section id="contacto" class="contact">
    <div class="container">
      <div class="contact-grid">
        <div class="contact-info">
          <div>
            <span class="section-tag">Contacto</span>
            <h2 class="section-title" style="text-align:left; margin-left:0;">¿Listo para equipar tu espacio?</h2>
            <p class="section-desc" style="text-align:left; margin-left:0;">Estamos a tus órdenes para brindarte cotizaciones personalizadas y muestras de telas sin costo para proyectos hoteleros y comerciales.</p>
          </div>

          <div class="contact-methods">
            <div class="contact-method-card">
              <div class="contact-method-icon"><i class="fa-solid fa-map-pin"></i></div>
              <div>
                <h4 class="contact-method-title">Dirección de Tienda y Oficinas</h4>
                <p class="contact-method-value">Av. Jose Antonio Torres 646, Col. Algarin, CP. 06898, Delegacion Cuauhtemoc, C.D.MX.</p>
              </div>
            </div>
            <div class="contact-method-card">
              <div class="contact-method-icon"><i class="fa-solid fa-phone"></i></div>
              <div>
                <h4 class="contact-method-title">Línea Telefónica</h4>
                <p class="contact-method-value">55-8942-1279</p>
              </div>
            </div>
            <div class="contact-method-card">
              <div class="contact-method-icon"><i class="fa-solid fa-envelope"></i></div>
              <div>
                <h4 class="contact-method-title">Correo Electrónico</h4>
                <p class="contact-method-value">ventas@bazarjan.mx</p>
              </div>
            </div>
          </div>

          <div class="contact-map-mockup">
            <div class="contact-map-content">
              <i class="fa-solid fa-location-dot"></i>
              <div class="contact-map-address">Av. Jose Antonio Torres 646, Algarin, CDMX</div>
              <p style="font-size:0.75rem; color:var(--text-secondary); margin-top:8px;">Ubicación en el corazón textil de la CDMX</p>
            </div>
            <div style="position:absolute; inset:0; background:linear-gradient(135deg, rgba(253,252,247,0.45), rgba(197,168,128,0.15)); pointer-events:none;"></div>
          </div>
        </div>

        <div class="contact-form-container">
          <h3 class="about-item-title" style="margin-bottom:24px;"><i class="fa-solid fa-paper-plane"></i> Envíanos un Mensaje</h3>
          <form id="contact-form">
            <div class="form-group">
              <label for="contact-name" class="form-label">Nombre Completo *</label>
              <input type="text" id="contact-name" class="form-control" placeholder="Tu nombre" required>
            </div>
            <div class="form-group">
              <label for="contact-email" class="form-label">Correo Electrónico *</label>
              <input type="email" id="contact-email" class="form-control" placeholder="ejemplo@correo.com" required>
            </div>
            <div class="form-group">
              <label for="contact-phone" class="form-label">Teléfono</label>
              <input type="tel" id="contact-phone" class="form-control" placeholder="55-1234-5678">
            </div>
            <div class="form-group">
              <label for="contact-message" class="form-label">Mensaje *</label>
              <textarea id="contact-message" class="form-control" placeholder="¿En qué productos estás interesado?" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%; margin-top:10px;">Enviar Consulta</button>
          </form>
        </div>
      </div>
    </div>
  </section>

  <!-- Pie de Página -->
  <footer class="footer">
    <div class="container">
      <div class="footer-grid">
        <div class="footer-brand">
          <h3>BAZAR JAN</h3>
          <p>Líderes en blancos, toallas y almohadas de alta calidad a precios accesibles directo de fabricante.</p>
          <div class="footer-socials">
            <a href="#" class="social-link"><i class="fa-brands fa-facebook-f"></i></a>
            <a href="#" class="social-link"><i class="fa-brands fa-instagram"></i></a>
            <a href="#" class="social-link"><i class="fa-brands fa-whatsapp"></i></a>
          </div>
        </div>

        <div class="footer-links">
          <h4>Navegación</h4>
          <ul class="footer-links-list">
            <li><a href="#inicio">Inicio</a></li>
            <li><a href="#sobre-nosotros">Sobre Nosotros</a></li>
            <li><a href="#fabrica-jan">Fábrica JAN</a></li>
            <li><a href="#portafolio">Portafolio</a></li>
            <li><a href="#contacto">Contacto</a></li>
          </ul>
        </div>

        <div class="footer-links">
          <h4>Nuestros Productos</h4>
          <ul class="footer-links-list">
            <li><a href="#fabrica-jan">Almohadas JAN</a></li>
            <li><a href="#inicio">Sábanas de Algodón</a></li>
            <li><a href="#inicio">Toallas Premium</a></li>
            <li><a href="#inicio">Batas de Baño</a></li>
            <li><a href="#inicio">Artículos de Hotel</a></li>
          </ul>
        </div>

        <div class="footer-links">
          <h4>Administración</h4>
          <ul class="footer-links-list">
            @auth
              <li><a href="/admin"><i class="fa-solid fa-gauge" style="width:14px;"></i> Dashboard</a></li>
              <li>
                <form method="POST" action="{{ route('filament.admin.auth.logout') }}" style="display:inline;">
                  @csrf
                  <button type="submit" style="background:none; border:none; color:inherit; cursor:pointer; font-size:inherit; padding:0;">
                    <i class="fa-solid fa-right-from-bracket" style="width:14px;"></i> Cerrar Sesión
                  </button>
                </form>
              </li>
            @else
              <li><a href="/admin/login"><i class="fa-solid fa-lock" style="width:14px;"></i> Acceso Admin</a></li>
            @endauth
          </ul>
        </div>
      </div>

      <div class="footer-bottom">
        <p>&copy; {{ date('Y') }} Bazar Jan. Todos los derechos reservados. Ubicados en Algarín, Delegación Cuauhtémoc, C.D.MX.</p>
        <div class="footer-bottom-links">
          <a href="#">Aviso de Privacidad</a>
          <a href="#">Términos de Servicio</a>
        </div>
      </div>
    </div>
  </footer>

  <!-- Chatbot Inteligente Flotante -->
  <div class="chatbot-widget" id="chatbot-widget">
    <button class="chatbot-trigger" id="chatbot-trigger" aria-label="Abrir asistente de compras">
      <i class="fa-solid fa-message"></i>
      <span class="chatbot-tooltip">¿Te asesoro en tu compra?</span>
    </button>

    <div class="chat-window" id="chat-window">
      <div class="chat-header">
        <div class="chat-header-profile">
          <div class="chat-header-avatar">
            <i class="fa-solid fa-robot"></i>
          </div>
          <div class="chat-header-info">
            <h4>Asistente Bazar Jan</h4>
            <div class="chat-header-status">
              <div class="chat-status-dot"></div>
              <span>En línea</span>
            </div>
          </div>
        </div>
        <button class="chat-close-btn" id="chat-close-btn"><i class="fa-solid fa-xmark"></i></button>
      </div>

      <div class="chat-messages" id="chat-messages">
        <!-- Dinámico en JS -->
      </div>

      <div class="chat-footer">
        <div class="chat-input-wrapper">
          <input type="text" id="chat-input" class="chat-input" placeholder="Escribe tu consulta aquí..." autocomplete="off">
          <button class="chat-send-btn" id="chat-send-btn" disabled><i class="fa-solid fa-paper-plane"></i></button>
        </div>
      </div>
    </div>
  </div>

  <script src="/app.js"></script>
</body>
</html>
