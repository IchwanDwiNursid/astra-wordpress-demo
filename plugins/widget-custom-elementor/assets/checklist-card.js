/**
 * Widget Checklist Card — buka/tutup saat judul diklik (mode "dapat dilipat").
 * Event delegation agar tetap jalan di editor Elementor.
 */
(function () {
	'use strict';

	document.addEventListener('click', function (e) {
		var tombol = e.target.closest('.wce-cl--lipat .wce-cl__judul-wrap');
		if (!tombol) { return; }

		var kartu = tombol.closest('.wce-cl');
		var isi = kartu.querySelector('.wce-cl__isi');
		var tutup = kartu.classList.toggle('is-tutup');

		tombol.setAttribute('aria-expanded', tutup ? 'false' : 'true');
		if (isi) {
			if (tutup) {
				isi.setAttribute('hidden', '');
			} else {
				isi.removeAttribute('hidden');
			}
		}
	});
})();
