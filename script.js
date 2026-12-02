/**
 * Kigali Hearth — Client-Side JavaScript
 * Handles: mobile navigation toggle, live menu search & category filtering,
 * and client-side form validation for Reservations & Contact forms.
 */

document.addEventListener('DOMContentLoaded', () => {
  /* ------------------------------------------------------------------------
     1. Mobile Navigation Drawer
     ------------------------------------------------------------------------ */
  const mobileMenuBtn = document.getElementById('mobileMenuBtn');
  const siteNav = document.getElementById('siteNav');

  if (mobileMenuBtn && siteNav) {
    mobileMenuBtn.addEventListener('click', () => {
      const isOpen = siteNav.classList.toggle('open');
      mobileMenuBtn.setAttribute('aria-expanded', String(isOpen));
    });
  }

  /* ------------------------------------------------------------------------
     2. Interactive Menu Search & Category Filtering (menu.php)
     ------------------------------------------------------------------------ */
  const menuGrid = document.getElementById('menuGrid');
  const searchInput = document.getElementById('menuSearchInput');
  const filterTabs = document.querySelectorAll('.filter-tab');
  const resultsCount = document.getElementById('menuResultsCount');
  const emptyState = document.getElementById('menuEmptyState');
  const resetBtn = document.getElementById('resetMenuFilterBtn');

  if (menuGrid) {
    let activeCategory = 'All';
    const initialActiveTab = document.querySelector('.filter-tab.active');
    if (initialActiveTab && initialActiveTab.dataset.category) {
      activeCategory = initialActiveTab.dataset.category;
    }

    const applyMenuFilters = () => {
      const query = searchInput ? searchInput.value.trim().toLowerCase() : '';
      const cards = menuGrid.querySelectorAll('.menu-card');
      let visibleCount = 0;

      cards.forEach((card) => {
        const cardCategory = card.dataset.category || '';
        const cardSearch = card.dataset.search || '';
        const matchesCategory = activeCategory === 'All' || cardCategory === activeCategory;
        const matchesQuery = query === '' || cardSearch.includes(query);

        if (matchesCategory && matchesQuery) {
          card.classList.remove('hidden');
          visibleCount++;
        } else {
          card.classList.add('hidden');
        }
      });

      if (resultsCount) {
        resultsCount.innerHTML = `Showing <span class="tabular-nums">${visibleCount}</span> ${visibleCount === 1 ? 'dish' : 'dishes'}`;
      }

      if (emptyState) {
        emptyState.classList.toggle('hidden', visibleCount > 0);
      }
    };

    filterTabs.forEach((tab) => {
      tab.addEventListener('click', () => {
        filterTabs.forEach((t) => t.classList.remove('active'));
        tab.classList.add('active');
        activeCategory = tab.dataset.category || 'All';
        applyMenuFilters();
      });
    });

    if (searchInput) {
      searchInput.addEventListener('input', applyMenuFilters);
    }

    if (resetBtn) {
      resetBtn.addEventListener('click', () => {
        activeCategory = 'All';
        if (searchInput) searchInput.value = '';
        filterTabs.forEach((t) => {
          t.classList.toggle('active', t.dataset.category === 'All');
        });
        applyMenuFilters();
      });
    }
  }

  /* ------------------------------------------------------------------------
     3. Client-Side Validation Helper
     ------------------------------------------------------------------------ */
  const setFieldError = (input, message) => {
    if (!input) return;
    const errorEl = input.parentElement?.querySelector('.field-error');
    if (message) {
      input.classList.add('input-error');
      if (errorEl) errorEl.textContent = message;
    } else {
      input.classList.remove('input-error');
      if (errorEl) errorEl.textContent = '';
    }
  };

  const isValidEmail = (value) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value);

  /* ------------------------------------------------------------------------
     4. Reservation Form Validation (reservation.php)
     ------------------------------------------------------------------------ */
  const reservationForm = document.getElementById('reservationForm');
  if (reservationForm) {
    const dateInput = document.getElementById('reservation_date');
    if (dateInput && !dateInput.min) {
      dateInput.min = new Date().toISOString().split('T')[0];
    }

    reservationForm.addEventListener('submit', (event) => {
      let valid = true;

      const nameInput = document.getElementById('customer_name');
      const emailInput = document.getElementById('email');
      const phoneInput = document.getElementById('phone');
      const guestsInput = document.getElementById('guests');
      const timeInput = document.getElementById('reservation_time');

      if (!nameInput.value.trim() || nameInput.value.trim().length < 2) {
        setFieldError(nameInput, 'Please enter your full name.');
        valid = false;
      } else {
        setFieldError(nameInput, '');
      }

      if (!isValidEmail(emailInput.value.trim())) {
        setFieldError(emailInput, 'Please enter a valid email address.');
        valid = false;
      } else {
        setFieldError(emailInput, '');
      }

      if (!/^\+?[0-9\s\-]{8,20}$/.test(phoneInput.value.trim())) {
        setFieldError(phoneInput, 'Please enter a valid phone number (e.g. +250791891191).');
        valid = false;
      } else {
        setFieldError(phoneInput, '');
      }

      const today = new Date().toISOString().split('T')[0];
      if (!dateInput.value || dateInput.value < today) {
        setFieldError(dateInput, 'Please select today or a future date.');
        valid = false;
      } else {
        setFieldError(dateInput, '');
      }

      if (!timeInput.value) {
        setFieldError(timeInput, 'Please choose a reservation time.');
        valid = false;
      } else {
        setFieldError(timeInput, '');
      }

      const guestsVal = parseInt(guestsInput.value, 10);
      if (Number.isNaN(guestsVal) || guestsVal < 1 || guestsVal > 20) {
        setFieldError(guestsInput, 'Guests must be between 1 and 20.');
        valid = false;
      } else {
        setFieldError(guestsInput, '');
      }

      if (!valid) {
        event.preventDefault();
      }
    });
  }

  /* ------------------------------------------------------------------------
     5. Contact Form Validation (contact.php)
     ------------------------------------------------------------------------ */
  const contactForm = document.getElementById('contactForm');
  if (contactForm) {
    contactForm.addEventListener('submit', (event) => {
      let valid = true;

      const nameInput = document.getElementById('contact_name');
      const emailInput = document.getElementById('contact_email');
      const subjectInput = document.getElementById('subject');
      const messageInput = document.getElementById('message');

      if (!nameInput.value.trim() || nameInput.value.trim().length < 2) {
        setFieldError(nameInput, 'Please enter your name.');
        valid = false;
      } else {
        setFieldError(nameInput, '');
      }

      if (!isValidEmail(emailInput.value.trim())) {
        setFieldError(emailInput, 'Please enter a valid email address.');
        valid = false;
      } else {
        setFieldError(emailInput, '');
      }

      if (!subjectInput.value.trim() || subjectInput.value.trim().length < 3) {
        setFieldError(subjectInput, 'Please enter a subject.');
        valid = false;
      } else {
        setFieldError(subjectInput, '');
      }

      if (!messageInput.value.trim() || messageInput.value.trim().length < 10) {
        setFieldError(messageInput, 'Please write a message of at least 10 characters.');
        valid = false;
      } else {
        setFieldError(messageInput, '');
      }

      if (!valid) {
        event.preventDefault();
      }
    });
  }
});
