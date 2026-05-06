</main>
</div>
</div>
<script>
(function () {
  var cb = document.getElementById('app-sidebar-toggle');
  if (!cb) return;

  var scrim = document.querySelector('.sidebar-scrim');
  var menuBtn = document.querySelector('.sidebar-menu-btn');

  function syncDrawerAria() {
    if (menuBtn) {
      menuBtn.setAttribute('aria-expanded', cb.checked ? 'true' : 'false');
    }
    if (scrim) {
      scrim.tabIndex = cb.checked ? 0 : -1;
    }
  }

  /* ใช้ปุ่มแทน <label for> — ลดบั๊กที่ label หลายตัวชี้ checkbox เดียวกันทำให้คลิกเมนูสลับไปโยงกับ control แทน <a href> */
  if (scrim) {
    scrim.addEventListener('click', function (e) {
      e.preventDefault();
      e.stopPropagation();
      cb.checked = false;
      syncDrawerAria();
    });
  }

  if (menuBtn) {
    menuBtn.addEventListener('click', function (e) {
      e.preventDefault();
      e.stopPropagation();
      cb.checked = !cb.checked;
      syncDrawerAria();
    });
  }

  cb.addEventListener('change', syncDrawerAria);
  syncDrawerAria();

  var sidebar = document.querySelector('.sidebar');
  if (sidebar) {
    sidebar.addEventListener('click', function (e) {
      var a = e.target.closest('a');
      if (!a || !sidebar.contains(a)) return;
      try {
        if (!window.matchMedia('(max-width: 900px)').matches) return;
        setTimeout(function () {
          cb.checked = false;
          syncDrawerAria();
        }, 0);
      } catch (err) {}
    });
  }
})();
</script>
