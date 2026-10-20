// assets/js/main.js - small client-side helpers.
// Each block only runs if the matching element exists on the page.
// The server (PHP) still validates everything; this is for a better experience.

document.addEventListener('DOMContentLoaded', () => {

  // 1. Confirm before a dangerous action.
  //    Usage: <form method="post" data-confirm="Delete this listing?">
  document.querySelectorAll('[data-confirm]').forEach(el => {
    const eventName = el.tagName === 'FORM' ? 'submit' : 'click';
    el.addEventListener(eventName, e => {
      if (!confirm(el.dataset.confirm)) e.preventDefault();
    });
  });

  // 2. Image preview + basic check on the create/edit form.
  //    Usage: <input type="file" id="image" name="image"> and <img id="image-preview" hidden>
  const fileInput = document.getElementById('image');
  const preview = document.getElementById('image-preview');
  if (fileInput && preview) {
    fileInput.addEventListener('change', () => {
      const file = fileInput.files[0];
      if (!file) {
        preview.hidden = true;
        return;
      }
      if (!file.type.startsWith('image/') || file.size > 2 * 1024 * 1024) {
        alert('Please choose an image smaller than 2 MB.');
        fileInput.value = '';
        preview.hidden = true;
        return;
      }
      preview.src = URL.createObjectURL(file);
      preview.hidden = false;
    });
  }

  // 3. Rejection reason chips on the admin pending page.
  //    Usage: <button type="button" class="reason-chip" data-reason="Missing clear photo">
  //           and <textarea id="reject-reason">
  const reasonBox = document.getElementById('reject-reason');
  document.querySelectorAll('.reason-chip').forEach(chip => {
    chip.addEventListener('click', () => {
      if (reasonBox) reasonBox.value = chip.dataset.reason;
    });
  });

  // 4. Reload the browse results as soon as a dropdown changes.
  document.querySelectorAll('.search-form select').forEach(select => {
    select.addEventListener('change', () => select.form.submit());
  });

  // 5. Form validation before submitting.
  //    Usage: <form method="post" data-validate> with inputs named
  //    password, confirm_password, price (any that exist get checked).
  document.querySelectorAll('form[data-validate]').forEach(form => {
    form.addEventListener('submit', e => {
      const errors = [];

      form.querySelectorAll('[required]').forEach(field => {
        if (field.value.trim() === '') {
          errors.push((field.dataset.label || field.name) + ' is required.');
        }
      });

      const password = form.querySelector('[name="password"]');
      const confirm = form.querySelector('[name="confirm_password"]');
      if (password && confirm && password.value !== confirm.value) {
        errors.push('Passwords do not match.');
      }

      const price = form.querySelector('[name="price"]');
      if (price && Number(price.value) <= 0) {
        errors.push('Price must be greater than zero.');
      }

      if (errors.length > 0) {
        e.preventDefault();
        alert(errors.join('\n'));
      }
    });
  });

  // 6. Show / hide a password field.
  //    Usage: <button type="button" data-toggle-password="password"> next to <input id="password">
  document.querySelectorAll('[data-toggle-password]').forEach(button => {
    button.addEventListener('click', () => {
      const input = document.getElementById(button.dataset.togglePassword);
      if (input) {
        input.type = input.type === 'password' ? 'text' : 'password';
      }
    });
  });

});