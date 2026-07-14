// ============================================
// YAYASAN MIFTAHUL ILMI AL-FIKRI — main.js
// Vanilla JavaScript, no framework/library
// ============================================

document.addEventListener('DOMContentLoaded', () => {

  /* ---------- Navbar scroll state ---------- */
  const navbar = document.getElementById('navbar');
  const backToTop = document.getElementById('backToTop');

  function onScroll() {
    const scrolled = window.scrollY > 30;
    navbar.classList.toggle('scrolled', scrolled);
    backToTop.classList.toggle('visible', window.scrollY > 500);
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  backToTop.addEventListener('click', () => {
    window.scrollTo({ top: 0, behavior: 'smooth' });
  });

  /* ---------- Mobile nav toggle ---------- */
  const navToggle = document.getElementById('navToggle');
  const navLinks = document.getElementById('navLinks');

  navToggle.addEventListener('click', () => {
    const isOpen = navLinks.classList.toggle('mobile-open');
    navToggle.setAttribute('aria-expanded', String(isOpen));
  });

  // Close mobile menu after clicking a link
  navLinks.querySelectorAll('a').forEach(link => {
    link.addEventListener('click', () => {
      navLinks.classList.remove('mobile-open');
      navToggle.setAttribute('aria-expanded', 'false');
    });
  });

  /* ---------- Scroll-reveal animation ---------- */
  const revealEls = document.querySelectorAll('.reveal');
  const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('is-visible');
        revealObserver.unobserve(entry.target);
      }
    });
  }, { threshold: 0.15 });

  revealEls.forEach(el => revealObserver.observe(el));

  /* ---------- Social impact progress bars (animate when visible) ---------- */
  const progressBars = document.querySelectorAll('.progress-fill');
  const progressObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const target = entry.target;
        const pct = target.dataset.progress || 0;
        target.style.width = pct + '%';
        progressObserver.unobserve(target);
      }
    });
  }, { threshold: 0.4 });

  progressBars.forEach(bar => progressObserver.observe(bar));

  /* ---------- Program tabs (age groups) ---------- */
  const tabs = document.querySelectorAll('.age-tab');
  const panels = document.querySelectorAll('.program-panel');

  tabs.forEach(tab => {
    tab.addEventListener('click', () => {
      const target = tab.dataset.tab;

      tabs.forEach(t => {
        t.classList.toggle('active', t === tab);
        t.setAttribute('aria-selected', String(t === tab));
      });

      panels.forEach(panel => {
        panel.classList.toggle('active', panel.id === `panel-${target}`);
      });
    });
  });

  /* ---------- Registration form: validation + AJAX submit ---------- */
  const form = document.getElementById('registerForm');
  const submitBtn = document.getElementById('submitBtn');
  const feedback = document.getElementById('formFeedback');

  const validators = {
    nama: (val) => val.trim().length >= 3,
    usia: (val) => {
      const n = Number(val);
      return Number.isInteger(n) && n >= 4 && n <= 100;
    },
    whatsapp: (val) => /^[0-9+\s-]{9,15}$/.test(val.trim()),
    email: (val) => val.trim() === '' || /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val.trim()),
    kelompok: () => !!form.querySelector('input[name="kelompok"]:checked'),
    program: (val) => val.trim() !== ''
  };

  function setFieldState(fieldId, isValid) {
    const field = document.getElementById(fieldId);
    if (!field) return;
    field.classList.toggle('error', !isValid);
  }

  function validateField(name) {
    const el = form.elements[name];
    if (!el) return true;
    const value = el.value || '';
    const isValid = validators[name] ? validators[name](value) : true;
    setFieldState(`field-${name}`, isValid);
    return isValid;
  }

  // Live validation on blur
  ['nama', 'usia', 'whatsapp', 'email', 'program'].forEach(name => {
    const el = form.elements[name];
    if (el) {
      el.addEventListener('blur', () => validateField(name));
    }
  });

  form.querySelectorAll('input[name="kelompok"]').forEach(radio => {
    radio.addEventListener('change', () => validateField('kelompok'));
  });

  function showFeedback(type, message) {
    feedback.className = 'form-feedback ' + type;
    feedback.textContent = message;
    feedback.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
  }

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    feedback.className = 'form-feedback';
    feedback.textContent = '';

    const fieldsToCheck = ['nama', 'usia', 'whatsapp', 'email', 'kelompok', 'program'];
    const results = fieldsToCheck.map(validateField);
    const allValid = results.every(Boolean);

    if (!allValid) {
      showFeedback('error', 'Mohon periksa kembali data yang belum lengkap atau belum valid pada form di atas.');
      return;
    }

    const formData = new FormData(form);

    submitBtn.classList.add('loading');
    submitBtn.disabled = true;

    try {
      const response = await fetch('register.php', {
        method: 'POST',
        body: formData
      });

      const data = await response.json();

      if (data.success) {
        showFeedback('success', data.message || 'Pendaftaran berhasil! Tim kami akan menghubungi Anda via WhatsApp dalam 1-2 hari kerja.');
        form.reset();
      } else {
        showFeedback('error', data.message || 'Terjadi kesalahan saat mengirim pendaftaran. Silakan coba lagi.');
      }
    } catch (err) {
      showFeedback('error', 'Tidak dapat terhubung ke server. Pastikan website ini dijalankan melalui server PHP (bukan dibuka langsung sebagai file), lalu coba lagi.');
    } finally {
      submitBtn.classList.remove('loading');
      submitBtn.disabled = false;
    }
  });

});

const semuaTombol = document.querySelectorAll('.btn-baca');

semuaTombol.forEach(function(tombol) {
    tombol.addEventListener('click', function() {
        const teksElement = tombol.nextElementSibling; 

        if (teksElement) {
            // Kita gunakan toggle class 'hidden-text' bawaan HTML Anda
            teksElement.classList.toggle('hidden-text'); 
            
            // Atur perubahan teks tombolnya
            if (teksElement.classList.contains('hidden-text')) {
                tombol.textContent = 'Baca selanjutnya';
            } else {
                tombol.textContent = 'Sembunyikan';
            }
        }
    });
});


