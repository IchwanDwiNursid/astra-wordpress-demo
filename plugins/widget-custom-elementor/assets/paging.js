/**
 * Widget Paging — mode "kartu": membagi elemen (default: widget Kartu Pelatihan)
 * di halaman yang sama menjadi beberapa halaman.
 */
(function () {
	'use strict';

	var PANAH_KIRI = '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M15 6l-6 6 6 6" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>';
	var PANAH_KANAN = '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M9 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>';

	// Sama dengan WCE_Paging::daftar_halaman() di PHP.
	function daftarHalaman(aktif, total) {
		var hasil = [], i, mulai, akhir;
		if (total <= 7) {
			for (i = 1; i <= total; i++) { hasil.push(i); }
			return hasil;
		}
		hasil.push(1);
		mulai = Math.max(2, aktif - 1);
		akhir = Math.min(total - 1, aktif + 1);
		if (aktif <= 3) { mulai = 2; akhir = 4; }
		else if (aktif >= total - 2) { mulai = total - 3; akhir = total - 1; }
		if (mulai > 2) { hasil.push('…'); }
		for (i = mulai; i <= akhir; i++) { hasil.push(i); }
		if (akhir < total - 1) { hasil.push('…'); }
		hasil.push(total);
		return hasil;
	}

	function tombol(isi, label, opsi) {
		var b = document.createElement('button');
		b.type = 'button';
		b.className = 'wce-paging__item' + (opsi.panah ? ' wce-paging__panah' : '') + (opsi.aktif ? ' is-aktif' : '') + (opsi.nonaktif ? ' is-nonaktif' : '');
		b.innerHTML = isi;
		if (label) { b.setAttribute('aria-label', label); }
		if (opsi.aktif) { b.setAttribute('aria-current', 'page'); }
		if (opsi.nonaktif) { b.disabled = true; }
		if (opsi.halaman) { b.setAttribute('data-halaman', opsi.halaman); }
		return b;
	}

	/**
	 * Cari container induk terdekat (Elementor section/container/column)
	 * yang menampung widget paging ini. Kartu yang dikontrol hanya yang
	 * ada di dalam container itu, bukan seluruh halaman.
	 */
	function cariInduk(nav) {
		var el = nav.parentElement;
		while (el && el !== document.body) {
			// Elementor section, container, atau column
			if (
				el.classList.contains('elementor-section') ||
				el.classList.contains('elementor-element') && el.getAttribute('data-element_type') === 'container' ||
				el.classList.contains('e-con') ||
				el.classList.contains('elementor-column')
			) {
				// Pastikan ini bukan wrapper tipis dari widget paging itu sendiri
				if (!el.classList.contains('elementor-widget-wce_paging') && !el.classList.contains('elementor-widget')) {
					return el;
				}
			}
			el = el.parentElement;
		}
		return document.body;
	}

	function pasang(nav) {
		if (nav.getAttribute('data-wce-siap')) { return; }
		nav.setAttribute('data-wce-siap', '1');

		var per = Math.max(1, parseInt(nav.getAttribute('data-per'), 10) || 6);
		var selector = nav.getAttribute('data-target') || '.elementor-widget-wce_kartu_pelatihan';
		var gulir = nav.getAttribute('data-gulir') === '1';
		var item;

		// Cari kartu hanya di dalam container induk terdekat
		var induk = cariInduk(nav);

		try {
			item = Array.prototype.slice.call(induk.querySelectorAll(selector));
		} catch (e) {
			return; // selector tidak valid
		}

		var total = Math.ceil(item.length / per);
		if (total <= 1) {
			nav.style.display = 'none';
			return;
		}

		var aktif = 1;

		function tampilkan(hal, dariKlik) {
			aktif = Math.min(Math.max(1, hal), total);
			var awal = (aktif - 1) * per, akhir = awal + per;

			item.forEach(function (el, i) {
				el.classList.toggle('wce-paging-sembunyi', i < awal || i >= akhir);
			});

			nav.innerHTML = '';
			nav.appendChild(tombol(PANAH_KIRI, 'Sebelumnya', { panah: true, nonaktif: aktif === 1, halaman: aktif - 1 }));
			daftarHalaman(aktif, total).forEach(function (n) {
				if (n === '…') {
					var t = document.createElement('span');
					t.className = 'wce-paging__titik';
					t.setAttribute('aria-hidden', 'true');
					t.textContent = '…';
					nav.appendChild(t);
				} else {
					nav.appendChild(tombol(String(n), 'Halaman ' + n, { aktif: n === aktif, halaman: n }));
				}
			});
			nav.appendChild(tombol(PANAH_KANAN, 'Berikutnya', { panah: true, nonaktif: aktif === total, halaman: aktif + 1 }));

			if (dariKlik && gulir && item[awal]) {
				var atas = item[awal].getBoundingClientRect().top + window.pageYOffset - 120;
				window.scrollTo({ top: Math.max(0, atas), behavior: 'smooth' });
			}
		}

		nav.addEventListener('click', function (e) {
			var b = e.target.closest('button[data-halaman]');
			if (!b || b.disabled || b.classList.contains('is-aktif')) { return; }
			tampilkan(parseInt(b.getAttribute('data-halaman'), 10), true);
		});

		tampilkan(1, false);
	}

	function mulai() {
		// Di editor Elementor semua kartu tetap ditampilkan agar mudah diedit.
		if (document.body.classList.contains('elementor-editor-active')) { return; }
		Array.prototype.forEach.call(document.querySelectorAll('.wce-paging[data-mode="kartu"]'), pasang);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', mulai);
	} else {
		mulai();
	}
})();
