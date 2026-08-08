'use strict';

document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('[data-password-target]').forEach((button) => {
    button.addEventListener('click', () => {
      const field = document.getElementById(button.dataset.passwordTarget);
      if (!field) return;
      const visible = field.type === 'text'; field.type = visible ? 'password' : 'text';
      button.setAttribute('aria-label', visible ? 'Show password' : 'Hide password');
      button.querySelector('i')?.classList.toggle('fa-eye-slash', !visible);
      button.querySelector('i')?.classList.toggle('fa-eye', visible);
    });
  });
  document.querySelectorAll('form[data-loading-form]').forEach((form) => {
    form.addEventListener('submit', () => { const button = form.querySelector('button[type="submit"]'); if (button) { button.disabled = true; const text = button.querySelector('span'); if (text) text.textContent = 'Please wait…'; } });
  });
  document.querySelectorAll('a[href^="#"]').forEach((link) => {
    link.addEventListener('click', (event) => {
      const target = document.querySelector(link.getAttribute('href'));
      if (target) { event.preventDefault(); target.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
    });
  });
});
