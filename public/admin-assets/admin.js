(function () {
  var root = document.documentElement;
  var body = document.body;

  // Sidebar: collapse on desktop, slide-in on mobile
  document.querySelectorAll('[data-sidebar-toggle]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      if (window.innerWidth <= 900) {
        body.classList.toggle('open');
      } else {
        body.classList.toggle('collapsed');
        localStorage.setItem('admin-collapsed', body.classList.contains('collapsed') ? '1' : '');
      }
    });
  });
  document.querySelector('.overlay').addEventListener('click', function () { body.classList.remove('open'); });

  // Sidebar groups (Services / Blog)
  document.querySelectorAll('.nav-group-toggle').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var open = btn.parentElement.classList.toggle('open');
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  });

  // Light / dark theme
  var themeBtn = document.querySelector('[data-theme-toggle]');
  function syncIcon() {
    themeBtn.querySelector('i').className = root.dataset.theme === 'dark' ? 'fal fa-moon' : 'fal fa-sun';
  }
  themeBtn.addEventListener('click', function () {
    root.dataset.theme = root.dataset.theme === 'dark' ? 'light' : 'dark';
    localStorage.setItem('admin-theme', root.dataset.theme);
    syncIcon();
  });
  syncIcon();

  // Confirm before destructive actions
  document.querySelectorAll('form[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      if (!confirm(form.dataset.confirm)) e.preventDefault();
    });
  });
})();

// Repeater rows (service features / FAQ)
(function () {
  document.querySelectorAll('[data-add-row]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var name = btn.dataset.addRow;
      var list = document.querySelector('[data-repeater="' + name + '"]');
      var html = document.getElementById('tpl-' + name).innerHTML.replace(/__/g, Date.now());
      list.insertAdjacentHTML('beforeend', html);
      list.lastElementChild.querySelector('input, textarea').focus();
    });
  });
  document.addEventListener('click', function (e) {
    var btn = e.target.closest('[data-remove-row]');
    if (btn) btn.closest('.repeat-row').remove();
  });

  // Image preview before upload
  document.querySelectorAll('[data-preview-input]').forEach(function (input) {
    input.addEventListener('change', function () {
      var img = document.querySelector('[data-preview="' + input.dataset.previewInput + '"]');
      if (img && input.files[0]) { img.src = URL.createObjectURL(input.files[0]); img.classList.remove('is-empty'); }
    });
  });
})();
