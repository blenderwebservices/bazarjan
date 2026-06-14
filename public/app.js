document.addEventListener('DOMContentLoaded', () => {

  // ==========================================
  // 1. HERO IMAGE CAROUSEL
  // ==========================================
  const heroImages = document.querySelectorAll('.hero-image');
  let currentHeroIndex = 0;

  if (heroImages.length > 0) {
    setInterval(() => {
      heroImages[currentHeroIndex].classList.remove('active');
      currentHeroIndex = (currentHeroIndex + 1) % heroImages.length;
      heroImages[currentHeroIndex].classList.add('active');
    }, 4000);
  }

  // ==========================================
  // 2. STICKY NAVBAR EFFECT
  // ==========================================
  const navbar = document.getElementById('navbar');
  window.addEventListener('scroll', () => {
    if (window.scrollY > 50) {
      navbar.classList.add('scrolled');
    } else {
      navbar.classList.remove('scrolled');
    }
  });

  // Mobile Menu Toggle
  const navToggle = document.getElementById('nav-toggle');
  const navLinks = document.getElementById('nav-links');

  navToggle.addEventListener('click', () => {
    const isVisible = navLinks.style.display === 'flex';
    navLinks.style.display = isVisible ? 'none' : 'flex';
    navLinks.style.flexDirection = isVisible ? 'row' : 'column';
    navLinks.style.position = isVisible ? 'static' : 'absolute';
    navLinks.style.top = isVisible ? 'auto' : '100%';
    navLinks.style.left = isVisible ? 'auto' : '0';
    navLinks.style.width = isVisible ? 'auto' : '100%';
    navLinks.style.backgroundColor = isVisible ? 'transparent' : 'var(--bg-primary)';
    navLinks.style.padding = isVisible ? '0' : '20px';
    navLinks.style.borderBottom = isVisible ? 'none' : '1px solid var(--border-color)';
    
    // Toggle Icon
    const icon = navToggle.querySelector('i');
    if (isVisible) {
      icon.className = 'fa-solid fa-bars';
    } else {
      icon.className = 'fa-solid fa-xmark';
    }
  });

  // ==========================================
  // 3. ABOUT US TABS SYSTEM
  // ==========================================
  const tabButtons = document.querySelectorAll('.about-tab-btn');
  const tabContents = document.querySelectorAll('.about-tab-content');

  tabButtons.forEach(button => {
    button.addEventListener('click', () => {
      tabButtons.forEach(btn => btn.classList.remove('active'));
      tabContents.forEach(content => content.classList.remove('active'));
      button.classList.add('active');
      const targetId = button.getAttribute('data-tab');
      document.getElementById(targetId).classList.add('active');
    });
  });

  // ==========================================
  // 4. PORTFOLIO — LOADS FROM API
  // ==========================================
  const portfolioContainer = document.getElementById('portfolio-container');
  const searchInput = document.getElementById('portfolio-search');
  const filterButtons = document.querySelectorAll('.filter-btn');
  const viewGridBtn = document.getElementById('view-grid');
  const viewListBtn = document.getElementById('view-list');

  let allProjects = [];
  let activeFilter = 'all';
  let searchTerm = '';
  let viewMode = 'grid';

  // Fetch from the Laravel API
  async function loadProjects() {
    portfolioContainer.innerHTML = `
      <div style="grid-column:1/-1; text-align:center; padding:40px;">
        <i class="fa-solid fa-circle-notch fa-spin" style="font-size:2rem; color:var(--accent-primary);"></i>
        <p style="margin-top:12px; color:var(--text-secondary);">Cargando portafolio...</p>
      </div>`;
    try {
      const res = await fetch('/api/v1/projects');
      if (!res.ok) throw new Error('API error');
      allProjects = await res.json();
      renderPortfolio();
    } catch (err) {
      portfolioContainer.innerHTML = `
        <div style="grid-column:1/-1; text-align:center; padding:60px 20px; background:var(--bg-card); border-radius:var(--radius-lg); border:2px dashed var(--border-color);">
          <i class="fa-solid fa-triangle-exclamation" style="font-size:3rem; color:var(--accent-gold); margin-bottom:16px; display:block;"></i>
          <h3 style="font-size:1.1rem; margin-bottom:8px;">No se pudieron cargar los proyectos</h3>
          <p style="color:var(--text-secondary); font-size:0.95rem;">Intenta recargar la página.</p>
        </div>`;
    }
  }

  function renderPortfolio() {
    portfolioContainer.style.opacity = '0';
    setTimeout(() => {
      portfolioContainer.innerHTML = '';

      const filtered = allProjects.filter(project => {
        const matchesFilter = activeFilter === 'all' || project.category === activeFilter;
        const term = searchTerm.toLowerCase();
        const matchesSearch =
          project.title.toLowerCase().includes(term) ||
          (project.description || '').toLowerCase().includes(term) ||
          (project.tags || []).some(tag => tag.toLowerCase().includes(term));
        return matchesFilter && matchesSearch;
      });

      if (filtered.length === 0) {
        portfolioContainer.innerHTML = `
          <div style="grid-column:1/-1; text-align:center; padding:60px 20px; background:var(--bg-card); border-radius:var(--radius-lg); border:2px dashed var(--border-color);">
            <i class="fa-solid fa-folder-open" style="font-size:3rem; color:var(--accent-gold); margin-bottom:16px; display:block;"></i>
            <h3 style="font-size:1.25rem; font-weight:700; margin-bottom:8px;">No se encontraron trabajos</h3>
            <p style="color:var(--text-secondary); font-size:0.95rem;">Intenta con otros filtros o términos de búsqueda.</p>
          </div>`;
        portfolioContainer.style.opacity = '1';
        return;
      }

      portfolioContainer.className = viewMode === 'grid' ? 'portfolio-container grid-view' : 'portfolio-container list-view';

      filtered.forEach(project => {
        const tagsHtml = (project.tags || []).map(tag => `<span class="project-tag">#${tag}</span>`).join(' ');
        const linkHtml = project.url
          ? `<a href="${project.url}" target="_blank" class="project-link">Visitar sitio <i class="fa-solid fa-arrow-up-right-from-square"></i></a>`
          : `<span class="project-link" style="cursor:default;opacity:0.5;">Entrega Finalizada</span>`;
        const featuredBadge = project.is_featured
          ? `<span style="position:absolute;top:8px;left:8px;background:var(--accent-gold);color:#fff;font-size:0.7rem;font-weight:700;padding:3px 10px;border-radius:20px;"><i class="fa-solid fa-star"></i> Destacado</span>`
          : '';

        const card = document.createElement('div');
        card.className = 'project-card';
        card.innerHTML = `
          <div class="project-img-wrapper">
            <img src="${project.image}" alt="${project.title}" class="project-img" onerror="this.src='https://images.unsplash.com/photo-1541888946425-d81bb19480c5?auto=format&fit=crop&q=80'">
            <span class="project-badge">${project.category}</span>
            ${featuredBadge}
          </div>
          <div class="project-info">
            <h3 class="project-title">${project.title}</h3>
            <p class="project-desc">${project.description || ''}</p>
            <div class="project-tags">${tagsHtml}</div>
            ${linkHtml}
          </div>
        `;
        portfolioContainer.appendChild(card);
      });

      portfolioContainer.style.opacity = '1';
    }, 300);
  }

  // Filter Buttons
  filterButtons.forEach(btn => {
    btn.addEventListener('click', () => {
      filterButtons.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      activeFilter = btn.getAttribute('data-filter');
      renderPortfolio();
    });
  });

  // Search
  searchInput.addEventListener('input', e => {
    searchTerm = e.target.value;
    renderPortfolio();
  });

  // View Mode Toggles
  viewGridBtn.addEventListener('click', () => {
    viewGridBtn.classList.add('active');
    viewListBtn.classList.remove('active');
    viewMode = 'grid';
    renderPortfolio();
  });

  viewListBtn.addEventListener('click', () => {
    viewListBtn.classList.add('active');
    viewGridBtn.classList.remove('active');
    viewMode = 'list';
    renderPortfolio();
  });

  loadProjects();

  // ==========================================
  // 5. ADD WORK MODAL (posts to API)
  // ==========================================
  const addModal = document.getElementById('add-work-modal');
  const openModalBtn = document.getElementById('open-add-modal');
  const closeModalBtn = document.getElementById('close-add-modal');
  const cancelModalBtn = document.getElementById('cancel-add-modal');
  const addForm = document.getElementById('add-work-form');
  const imageSelect = document.getElementById('proj-image-select');
  const customImageGroup = document.getElementById('proj-image-url-group');
  const customImageUrl = document.getElementById('proj-image-url');

  imageSelect && imageSelect.addEventListener('change', () => {
    if (imageSelect.value === 'custom') {
      customImageGroup.style.display = 'block';
      customImageUrl.setAttribute('required', 'true');
    } else {
      customImageGroup.style.display = 'none';
      customImageUrl.removeAttribute('required');
    }
  });

  openModalBtn && openModalBtn.addEventListener('click', () => {
    addModal.classList.add('active');
    document.body.style.overflow = 'hidden';
  });

  function closeModal() {
    addModal.classList.remove('active');
    document.body.style.overflow = 'auto';
    addForm.reset();
    if (customImageGroup) customImageGroup.style.display = 'none';
    if (customImageUrl) customImageUrl.removeAttribute('required');
  }

  closeModalBtn && closeModalBtn.addEventListener('click', closeModal);
  cancelModalBtn && cancelModalBtn.addEventListener('click', closeModal);

  addModal && addModal.addEventListener('click', e => {
    if (e.target === addModal) closeModal();
  });

  addForm && addForm.addEventListener('submit', async e => {
    e.preventDefault();

    const title       = document.getElementById('proj-title').value;
    const description = document.getElementById('proj-desc').value;
    const category    = document.getElementById('proj-category').value;
    const tagsString  = document.getElementById('proj-tags').value;
    const url         = document.getElementById('proj-url').value;
    const tags        = tagsString
      ? tagsString.split(',').map(t => t.trim().toLowerCase()).filter(t => t.length > 0)
      : [];

    const submitBtn = addForm.querySelector('[type="submit"]');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> Guardando...';

    try {
      const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
      const res = await fetch('/api/v1/projects', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': csrfToken || '',
          'Accept': 'application/json',
        },
        body: JSON.stringify({ title, description, category, url, tags }),
      });

      if (!res.ok) {
        const err = await res.json();
        throw new Error(JSON.stringify(err));
      }

      const newProject = await res.json();
      allProjects.unshift(newProject);
      renderPortfolio();
      closeModal();
      showNotification('¡Trabajo registrado exitosamente en el portafolio!');
    } catch (err) {
      console.error(err);
      showNotification('Error al guardar el trabajo. Por favor intenta de nuevo.', 'error');
    } finally {
      submitBtn.disabled = false;
      submitBtn.innerHTML = 'Guardar Trabajo';
    }
  });

  // ==========================================
  // 6. CONTACT FORM
  // ==========================================
  const contactForm = document.getElementById('contact-form');
  contactForm && contactForm.addEventListener('submit', async e => {
    e.preventDefault();

    const name = document.getElementById('contact-name').value;
    const email = document.getElementById('contact-email').value;
    const phone = document.getElementById('contact-phone').value;
    const message = document.getElementById('contact-message').value;

    const submitBtn = contactForm.querySelector('[type="submit"]');
    const originalBtnText = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> Enviando...';

    try {
      const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
      const res = await fetch('/contact', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': csrfToken || '',
          'Accept': 'application/json',
        },
        body: JSON.stringify({ name, email, phone, message }),
      });

      if (!res.ok) {
        const err = await res.json();
        throw new Error(err.message || 'Error al enviar');
      }

      showNotification('¡Consulta enviada! Nos pondremos en contacto contigo en breve.');
      contactForm.reset();
    } catch (err) {
      console.error(err);
      showNotification('Hubo un error al enviar tu consulta. Por favor, intenta más tarde.', 'error');
    } finally {
      submitBtn.disabled = false;
      submitBtn.innerHTML = originalBtnText;
    }
  });


  // ==========================================
  // NOTIFICATION TOAST
  // ==========================================
  function showNotification(message, type = 'success') {
    const toast = document.createElement('div');
    toast.style.cssText = `
      position:fixed; bottom:30px; left:30px;
      background:${type === 'error' ? '#e53e3e' : 'var(--accent-primary)'};
      color:#fff; padding:16px 28px; border-radius:30px;
      box-shadow:var(--shadow-lg); font-family:var(--font-title);
      font-weight:600; font-size:0.9rem; z-index:2000;
      display:flex; align-items:center; gap:10px;
      animation: messageSlideIn 0.3s ease, fadeOut 0.3s ease 3.7s forwards;
    `;
    const icon = type === 'error' ? 'fa-triangle-exclamation' : 'fa-circle-check';
    toast.innerHTML = `<i class="fa-solid ${icon}" style="color:var(--accent-gold);"></i> ${message}`;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 4000);
  }

  // ==========================================
  // 7. INTELLIGENT SIMULATED CHATBOT
  // ==========================================
  const chatTrigger   = document.getElementById('chatbot-trigger');
  const chatWindow    = document.getElementById('chat-window');
  const chatCloseBtn  = document.getElementById('chat-close-btn');
  const chatMessages  = document.getElementById('chat-messages');
  const chatInput     = document.getElementById('chat-input');
  const chatSendBtn   = document.getElementById('chat-send-btn');

  const chatHistory = [
    {
      role: 'bot',
      text: '¡Hola! Bienvenido a **Bazar Jan** y **Fábrica de Almohadas JAN**. Soy tu asistente virtual.\n\n¿En qué puedo ayudarte hoy? Te puedo asesorar sobre:\n- 🛏️ **Sábanas** de algodón de hotel\n- 🧼 **Toallas** premium\n- 💤 **Almohadas JAN** de fábrica\n- 📍 **Dirección** de nuestra tienda en CDMX\n- 📝 **Cotizaciones** y pedidos mayoristas'
    }
  ];

  chatTrigger && chatTrigger.addEventListener('click', () => {
    chatWindow.classList.add('active');
    renderChatMessages();
  });

  chatCloseBtn && chatCloseBtn.addEventListener('click', () => {
    chatWindow.classList.remove('active');
  });

  chatInput && chatInput.addEventListener('input', () => {
    chatSendBtn.disabled = chatInput.value.trim().length === 0;
  });

  chatInput && chatInput.addEventListener('keypress', e => {
    if (e.key === 'Enter') sendMessage();
  });

  chatSendBtn && chatSendBtn.addEventListener('click', sendMessage);

  function sendMessage() {
    const text = chatInput.value.trim();
    if (!text) return;
    chatHistory.push({ role: 'user', text });
    chatInput.value = '';
    chatSendBtn.disabled = true;
    renderChatMessages();
    showTypingIndicator();
    setTimeout(() => {
      removeTypingIndicator();
      chatHistory.push({ role: 'bot', text: generateBotResponse(text) });
      renderChatMessages();
    }, 1200);
  }

  function showTypingIndicator() {
    const loader = document.createElement('div');
    loader.className = 'chat-msg bot chat-typing-indicator';
    loader.innerHTML = `
      <div class="chat-msg-avatar"><i class="fa-solid fa-robot"></i></div>
      <div class="chat-msg-bubble chat-bubble-loading">
        <div class="chat-loading-dot"></div>
        <div class="chat-loading-dot"></div>
        <div class="chat-loading-dot"></div>
      </div>
    `;
    chatMessages.appendChild(loader);
    chatMessages.scrollTop = chatMessages.scrollHeight;
  }

  function removeTypingIndicator() {
    const loader = chatMessages.querySelector('.chat-typing-indicator');
    if (loader) loader.remove();
  }

  function parseMarkdown(text) {
    let html = text;
    html = html.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
    html = html.replace(/^- (.*?)$/gm, '<li>$1</li>');
    html = html.replace(/(<li>.*?<\/li>)/gs, '<ul>$1</ul>');
    html = html.replace(/<\/ul>\s*<ul>/g, '');
    html = html.replace(/\n\n/g, '</p><p>');
    html = html.replace(/\n/g, '<br>');
    return `<p>${html}</p>`;
  }

  function renderChatMessages() {
    chatMessages.innerHTML = '';
    chatHistory.forEach(msg => {
      const bubble = document.createElement('div');
      bubble.className = `chat-msg ${msg.role === 'bot' ? 'bot' : 'user'}`;
      const avatarIcon = msg.role === 'bot' ? 'fa-robot' : 'fa-user';
      const parsedText = msg.role === 'bot' ? parseMarkdown(msg.text) : msg.text;
      bubble.innerHTML = `
        <div class="chat-msg-avatar"><i class="fa-solid ${avatarIcon}"></i></div>
        <div class="chat-msg-bubble">${parsedText}</div>
      `;
      chatMessages.appendChild(bubble);
    });
    chatMessages.scrollTop = chatMessages.scrollHeight;
  }

  function generateBotResponse(input) {
    const q = input.toLowerCase().trim();

    if (q.match(/hola|buenos\s*d[ií]as|buenas\s*tardes|buenas\s*noches/)) {
      return '¡Hola! Qué gusto saludarte. Soy el asesor de **Bazar Jan**.\n\n¿En qué puedo asistirte? Puedo brindarte precios, ubicaciones o cotizaciones de nuestros blancos.';
    }
    if (q.match(/almohad|f[aá]brica|jan/)) {
      return 'En la **Fábrica de Almohadas JAN** elaboramos almohadas de nivel hotelero con relleno de microfibra siliconada tacto pluma.\n\nSon hipoalergénicas, antiácaros y conservan su forma y esponjosidad por mucho más tiempo.\n\nOfrecemos:\n- Tamaño Estándar, Queen y King.\n- Confección a la medida de tu proyecto.\n- Precios de mayoreo sumamente competitivos.\n\n¿Deseas cotizar algún tamaño y cantidad en particular?';
    }
    if (q.match(/donde|ubicaci[oó]n|direcci[oó]n|c[oó]mo llegar|sucursal/)) {
      return 'Nuestra tienda **Bazar Jan** se encuentra en:\n📍 **Av. Jose Antonio Torres 646, Col. Algarin, CP. 06898, Delegacion Cuauhtemoc, C.D.MX.**\n\nEstamos en la zona textil de la CDMX. Horario: lunes a sábado 9:00 AM – 6:00 PM. ¡Te esperamos!';
    }
    if (q.match(/s[aá]bana|hilos|cama|percal|sat[ií]n/)) {
      return 'Contamos con sábanas de percal y satín, con densidades de **200, 300 y 400 hilos** en 100% Algodón o mezcla Algodón-Poliéster.\n\nOptimizadas para resistir lavados constantes de lavandería hotelera sin perder suavidad.\n\n¿Buscas para cama Individual, Matrimonial, Queen o King Size?';
    }
    if (q.match(/toalla|felpa|ba[ñn]o|spa/)) {
      return 'Nuestras toallas son 100% Algodón de gramaje pesado (**desde 450g hasta 650g**), con gran absorción y durabilidad.\n\nDisponemos de:\n- Toallas de baño completo, medio baño, manos y faciales.\n- Tapetes de baño peinados.\n- Servicio de bordado con logotipo personalizado.\n\n¿Quieres que coticemos algún color o tamaño?';
    }
    if (q.match(/bata|waffle|kimono/)) {
      return 'Confeccionamos **batas de baño** tipo kimono o cuello shawl, en felpa gruesa absorbente y tela waffle para climas cálidos y spas.\n\nPodemos añadir bordados institucionales de alta calidad. ¿Cuántas piezas requieres cotizar?';
    }
    if (q.match(/contacto|tel[eé]fono|email|correo|escribir|llamar/)) {
      return 'Puedes contactarnos a través de:\n- 📞 Teléfono: **55-8598-2163**\n- 📧 Correo: **ventas@bazarjan.mx**\n\nO escríbenos en el formulario de contacto de esta página y un ejecutivo te enviará una propuesta formal.';
    }
    if (q.match(/precio|costo|cu[aá]nto|cotizar|cotizaci[oó]n/)) {
      return 'Ofrecemos precios muy competitivos con tarifas especiales de fábrica por mayoreo.\n\nPara cotizarte, indícame:\n1. Qué producto necesitas (almohadas, sábanas, toallas…)\n2. Las medidas requeridas\n3. La cantidad aproximada de piezas\n\n¿Qué artículo te gustaría cotizar primero?';
    }
    if (q.match(/gracias|enterado|ok|perfecto|listo/)) {
      return '¡De nada! Es un placer ayudarte. Si tienes más preguntas, estaré aquí. ¡Buen día!';
    }

    return 'Entiendo tu interés. Como especialistas en blancos y almohadas de hotel, contamos con una gran variedad de soluciones.\n\n¿Podrías detallarme qué producto de **Bazar Jan** estás buscando? (por ejemplo: almohadas por caja, sábanas de 300 hilos, o toallas bordadas).';
  }

});
