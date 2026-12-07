/**
 * Widget Typing Text — efek mengetik yang berganti frasa (typewriter).
 */
(function () {
	'use strict';

	function jalankan(el) {
		if (el.getAttribute('data-wce-siap')) { return; }
		el.setAttribute('data-wce-siap', '1');

		var cfg;
		try {
			cfg = JSON.parse(el.getAttribute('data-wce-typing'));
		} catch (e) {
			return;
		}

		var frasa = cfg.frasa || [];
		if (!frasa.length) { return; }

		// Hormati preferensi kurangi animasi HANYA jika diminta di pengaturan widget.
		if (cfg.hormati && window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
			el.textContent = frasa[0];
			return;
		}

		var idx = 0;       // frasa ke berapa
		var pos = 0;       // posisi karakter
		var hapus = false; // sedang menghapus?

		function langkah() {
			var teks = frasa[idx];

			if (!hapus) {
				pos++;
				el.textContent = teks.slice(0, pos);
				if (pos === teks.length) {
					// Selesai mengetik frasa
					if (frasa.length === 1 && !cfg.ulang) { return; }
					hapus = true;
					setTimeout(langkah, cfg.jeda);
					return;
				}
				setTimeout(langkah, cfg.ketik);
			} else {
				pos--;
				el.textContent = teks.slice(0, pos);
				if (pos === 0) {
					hapus = false;
					idx++;
					if (idx >= frasa.length) {
						if (!cfg.ulang) { el.textContent = frasa[frasa.length - 1]; return; }
						idx = 0;
					}
					setTimeout(langkah, cfg.ketik);
					return;
				}
				setTimeout(langkah, cfg.hapus);
			}
		}

		// Mulai dengan menghapus frasa pertama (yang sudah tampil dari server).
		el.textContent = frasa[0];
		pos = frasa[0].length;
		hapus = true;
		setTimeout(langkah, cfg.jeda);
	}

	function mulai(konteks) {
		var root = konteks || document;
		Array.prototype.forEach.call(
			root.querySelectorAll('.wce-tt__dinamis[data-wce-typing]'),
			jalankan
		);
	}

	// 1) Situs biasa
	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', function () { mulai(); });
	} else {
		mulai();
	}

	// 2) Editor Elementor & frontend Elementor (agar jalan di preview juga)
	if (window.elementorFrontend && elementorFrontend.hooks) {
		elementorFrontend.hooks.addAction(
			'frontend/element_ready/wce_typing_text.default',
			function ($scope) {
				var el = $scope && $scope[0] ? $scope[0] : null;
				if (el) { mulai(el); }
			}
		);
	}
})();
