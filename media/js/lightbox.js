document.addEventListener('DOMContentLoaded', () => {
 const modal = document.getElementById('dg-lightbox');
 if (!modal || !window.bootstrap?.Modal) return;
 const allLinks = [...document.querySelectorAll('[data-dg-image]')]; let index = 0; let activeLinks = allLinks;
 const image = modal.querySelector('[data-dg-full]');
 const getVisible = () => allLinks.filter(l => !l.closest('.d-none, [hidden]'));
 const show = i => { activeLinks = getVisible(); if (!activeLinks.length) return; index = (i + activeLinks.length) % activeLinks.length; const link = activeLinks[index]; image.src = link.href; image.alt = link.querySelector('img')?.alt || ''; modal.querySelector('.modal-title').textContent = link.dataset.title || ''; };
 allLinks.forEach(link => link.addEventListener('click', e => { e.preventDefault(); const vis = getVisible(); const i = vis.indexOf(link); show(i >= 0 ? i : 0); bootstrap.Modal.getOrCreateInstance(modal).show(); }));
 modal.querySelector('[data-dg-prev]').addEventListener('click', () => show(index - 1));
 modal.querySelector('[data-dg-next]').addEventListener('click', () => show(index + 1));
 modal.addEventListener('keydown', e => { if (e.key === 'ArrowLeft') show(index - 1); if (e.key === 'ArrowRight') show(index + 1); });
 modal.addEventListener('hidden.bs.modal', () => { image.removeAttribute('src'); });
});
