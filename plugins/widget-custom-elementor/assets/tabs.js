/**
 * Widget Tabs — ganti tab aktif saat diklik.
 * Pakai event delegation di document agar tetap jalan di editor Elementor
 * meski widget di-render ulang.
 */
(function () {
	'use strict';

	document.addEventListener('click', function (e) {
		var tab = e.target.closest('.wce-tabs__tab');
		if (!tab) { return; }

		var root = tab.closest('.wce-tabs');
		if (!root) { return; }

		var index = tab.getAttribute('data-index');

		// Perbarui tombol tab
		root.querySelectorAll('.wce-tabs__tab').forEach(function (t) {
			var aktif = t === tab;
			t.classList.toggle('is-aktif', aktif);
			t.setAttribute('aria-selected', aktif ? 'true' : 'false');
		});

		// Perbarui panel isi
		root.querySelectorAll('.wce-tabs__panel').forEach(function (p) {
			var aktif = p.getAttribute('data-index') === index;
			p.classList.toggle('is-aktif', aktif);
			if (aktif) {
				p.removeAttribute('hidden');
			} else {
				p.setAttribute('hidden', '');
			}
		});
	});
})();
