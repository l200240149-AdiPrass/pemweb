/**
 * RUANGKAMPUS — JAVASCRIPT ANTARMUKA
 * Menangani interaksi kecil di browser seperti menu navigasi,
 * dialog pamflet, tombol kembali ke atas, dan fallback gambar.
 * Logika bisnis dan penyimpanan data tetap berada di Laravel/PHP.
 */
for (const image of document.querySelectorAll('img[data-fallback]')) {
  const hide = () => { image.hidden = true; };
  image.addEventListener('error', hide);
  if (image.complete && !image.naturalWidth) hide();
}

for (const trigger of document.querySelectorAll('[data-dialog]')) {
  const dialog = document.getElementById(trigger.dataset.dialog);
  if (typeof dialog?.showModal !== 'function') continue;
  trigger.addEventListener('click', (event) => {
    event.preventDefault();
    dialog.showModal();
  });
  dialog.addEventListener('close', () => trigger.focus());
}
