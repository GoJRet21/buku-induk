(function () {
	'use strict';

	// Validasi form Bootstrap
	document.querySelectorAll('.needs-validation').forEach(function (form) {
		form.addEventListener('submit', function (event) {
			if (!form.checkValidity()) {
				event.preventDefault();
				event.stopPropagation();
			}
			form.classList.add('was-validated');
		});
	});

	// Peta status: tampilkan nama mahasiswa dari kotak yang dipilih
	var info = document.getElementById('seatInfo');
	document.querySelectorAll('.seat').forEach(function (seat) {
		['click', 'focus', 'mouseenter'].forEach(function (type) {
			seat.addEventListener(type, function () { info.textContent = seat.dataset.label; });
		});
	});
})();
