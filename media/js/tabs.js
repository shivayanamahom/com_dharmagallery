document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('[data-dg-tabs]').forEach((tabBar) => {
    const container = tabBar.closest('.com-dharmagallery');
    if (!container) return;
    const grid = container.querySelector('[data-dg-tab-grid]');
    if (!grid) return;

    const buttons = [...tabBar.querySelectorAll('[data-dg-tab]')];
    const items = [...grid.querySelectorAll('[data-dg-album]')];

    const activate = (target) => {
      buttons.forEach((btn) => {
        const isActive = btn.dataset.dgTab === target;
        btn.classList.toggle('active', isActive);
        btn.setAttribute('aria-selected', isActive ? 'true' : 'false');
      });

      items.forEach((el) => {
        const visible = target === 'all' || el.dataset.dgAlbum === target;
        el.classList.toggle('d-none', !visible);
      });
    };

    buttons.forEach((btn) => {
      btn.addEventListener('click', () => {
        activate(btn.dataset.dgTab || 'all');
      });
    });
  });
});
