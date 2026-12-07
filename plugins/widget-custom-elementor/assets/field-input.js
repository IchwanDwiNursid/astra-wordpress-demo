/**
 * Widget Field Input — validasi field wajib, email & nomor HP.
 * - Field wajib: error bila kosong.
 * - Email / nomor HP: error bila format salah.
 * Memvalidasi saat blur, saat diketik setelah error, dan saat form disubmit.
 * Event delegation agar tetap jalan di editor Elementor.
 */
(function () {
	'use strict';

	var RE_EMAIL = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

	function cekTel(nilai) {
		// Ambil hanya digit (abaikan +, spasi, -, tanda kurung).
		var digit = nilai.replace(/[^0-9]/g, '');
		return digit.length >= 8 && digit.length <= 15;
	}

	/**
	 * Periksa satu input. Mengembalikan null jika valid,
	 * atau kode pesan: 'wajib' / 'format'.
	 */
	function periksa(input) {
		var nilai = input.value.trim();
		var wajib = input.getAttribute('data-wce-wajib') === '1';
		var tipe = input.getAttribute('data-wce-validasi');

		// Kosong
		if (nilai === '') {
			return wajib ? 'wajib' : null;
		}

		// Ada isi → cek format bila perlu
		if (tipe === 'email' && !RE_EMAIL.test(nilai)) { return 'format'; }
		if (tipe === 'tel' && !cekTel(nilai)) { return 'format'; }

		return null;
	}

	function tampilkan(input) {
		var field = input.closest('.wce-fi');
		if (!field) { return true; }
		var err = field.querySelector('.wce-fi__error');
		var kode = periksa(input);
		var ok = kode === null;

		field.classList.toggle('is-error', !ok);
		if (err) {
			if (ok) {
				err.hidden = true;
				err.textContent = '';
			} else {
				var pesan = kode === 'wajib'
					? (err.getAttribute('data-pesan-wajib') || 'Field ini wajib diisi.')
					: (err.getAttribute('data-pesan') || 'Isian tidak valid.');
				err.textContent = pesan;
				err.hidden = false;
			}
		}
		return ok;
	}

	// Validasi saat keluar dari field.
	document.addEventListener('blur', function (e) {
		var input = e.target;
		if (input.matches && input.matches('.wce-fi__input[data-wce-cek]')) {
			tampilkan(input);
		}
	}, true);

	// Saat sudah error, perbarui seketika ketika pengguna mengetik.
	document.addEventListener('input', function (e) {
		var input = e.target;
		if (input.matches && input.matches('.wce-fi__input[data-wce-cek]')) {
			var field = input.closest('.wce-fi');
			if (field && field.classList.contains('is-error')) {
				tampilkan(input);
			}
		}
	});

	// Cegah submit form jika ada field yang tidak valid.
	document.addEventListener('submit', function (e) {
		var form = e.target;
		var inputs = form.querySelectorAll ? form.querySelectorAll('.wce-fi__input[data-wce-cek]') : [];
		var pertamaError = null;
		Array.prototype.forEach.call(inputs, function (input) {
			if (!tampilkan(input) && !pertamaError) { pertamaError = input; }
		});
		if (pertamaError) {
			e.preventDefault();
			pertamaError.focus();
		}
	}, true);
})();
