<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$mulai = $total_data > 0 ? $offset + 1 : 0;
$selesai = min($offset + $per_page, $total_data);
?>
<main class="wrap page">

		<!-- Judul halaman -->
		<div class="page-head">
			<div>
				<h1 class="page-title">Data Mahasiswa</h1>
				<p class="lead-text">Daftar mahasiswa beserta status akademiknya.</p>
			</div>
			<a href="<?= site_url('mahasiswa/tambah'); ?>" class="btn btn-primary d-inline-flex align-items-center gap-2">
				<i class="bi bi-plus-lg"></i> Tambah Mahasiswa
			</a>
		</div>

		<!-- Notifikasi setelah form berhasil divalidasi -->
		<?php if ($this->session->flashdata('success')): ?>
			<div class="alert alert-success alert-dismissible fade show d-flex align-items-start gap-2 mt-3" role="alert">
				<i class="bi bi-check-circle-fill mt-1"></i>
				<div><?= html_escape($this->session->flashdata('success')); ?></div>
				<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
			</div>
		<?php endif; ?>

		<section class="sheet" aria-labelledby="judulCari">
		<h2 id="judulCari" class="section-title">Cari dan ubah data</h2>
		<label for="cari_id" class="form-label">ID mahasiswa (lihat kolom ID di tabel)</label>
		<div class="d-flex gap-2 mb-2">
			<input type="text" id="cari_id" class="form-control" inputmode="numeric" placeholder="Contoh: 1">
			<button type="button" id="btn_cari" class="btn btn-primary">Cari</button>
		</div>
		<div id="info_mahasiswa" class="fw-semibold" role="status"></div>

		<div id="form_update" class="row g-3 mt-1 d-none">
			<input type="hidden" id="id">
			<div class="col-md-4"><label for="nim" class="form-label">NIM</label><input type="text" id="nim" class="form-control" maxlength="20"></div>
			<div class="col-md-4"><label for="nama" class="form-label">Nama</label><input type="text" id="nama" class="form-control" maxlength="100"></div>
			<div class="col-md-4"><label for="email" class="form-label">Email</label><input type="email" id="email" class="form-control" maxlength="100"></div>
			<div class="col-12"><button type="button" id="btn_simpan" class="btn btn-primary">Simpan perubahan</button></div>
		</div>
	</section>

	<div class="sheet sheet-flush">
			<div class="sheet-head d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 py-3">
				<div class="d-flex align-items-center gap-2">
					<h2 class="section-title mb-0">Daftar Mahasiswa</h2>
					<span class="count"><?= (int) $total_data; ?> data</span>
				</div>
				<span class="small text-secondary">
					Menampilkan <?= (int) $mulai; ?>&ndash;<?= (int) $selesai; ?> dari <?= (int) $total_data; ?> mahasiswa
				</span>
			</div>

			<div class="table-responsive">
				<table class="table table-hover align-middle mb-0 table-stack">
					<thead>
						<tr>
							<th scope="col" style="width: 3rem;">ID</th>
							<th scope="col">NIM</th>
							<th scope="col">Nama</th>
							<th scope="col" class="d-none d-md-table-cell">Program Studi</th>
							<th scope="col" class="d-none d-lg-table-cell">Email</th>
							<th scope="col">Status</th>
							<th scope="col" class="text-end">Aksi</th>
						</tr>
					</thead>
					<tbody>
						<?php if (empty($mahasiswa)): ?>
							<tr>
								<td colspan="7" class="text-center py-5">
									<i class="bi bi-inbox display-6 text-secondary d-block mb-2"></i>
									<span class="text-secondary">Belum ada data mahasiswa pada halaman ini.</span>
								</td>
							</tr>
						<?php else: ?>
							<?php foreach ($mahasiswa as $i => $m): ?>
								<tr data-id="<?= (int) $m['id']; ?>">
									<td data-label="No" class="text-secondary small"><?= (int) $m['id']; ?></td>
									<td data-label="NIM" class="num cell-nim"><?= html_escape($m['nim']); ?></td>
									<td>
										<div class="d-flex align-items-center gap-2">
											<span class="avatar avatar-sm"><?= html_escape(avatar_initials($m['nama'])); ?></span>
											<span class="fw-semibold cell-nama"><?= html_escape($m['nama']); ?></span>
										</div>
									</td>
									<td class="text-secondary"><?= html_escape($m['prodi']); ?></td>
									<td class="d-none d-lg-table-cell col-email">
										<a href="mailto:<?= html_escape($m['email']); ?>" class="text-decoration-none small">
											<?= html_escape($m['email']); ?>
										</a>
									</td>
									<td><?= status_badge($m['status']); ?></td>
									<td class="text-end">
										<a href="mailto:<?= html_escape($m['email']); ?>"
											class="btn btn-sm btn-outline-secondary" title="Kirim email ke <?= html_escape($m['nama']); ?>">
											<i class="bi bi-envelope"></i>
											<span class="d-none d-xl-inline ms-1">Email</span>
										</a>
									</td>
								</tr>
							<?php endforeach; ?>
						<?php endif; ?>
					</tbody>
				</table>
			</div>

			<?php if ($total_pages > 1): ?>
				<div class="sheet-foot d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 py-3">
					<span class="small text-secondary">Halaman <?= (int) $page; ?> dari <?= (int) $total_pages; ?></span>
					<nav aria-label="Navigasi halaman mahasiswa">
						<ul class="pagination pagination-sm mb-0">
							<li class="page-item <?= $page <= 1 ? 'disabled' : ''; ?>">
								<a class="page-link" href="<?= site_url('mahasiswa/page/'.max(1, $page - 1)); ?>"
									<?= $page <= 1 ? 'tabindex="-1" aria-disabled="true"' : ''; ?>>
									<i class="bi bi-chevron-left"></i>
									<span class="d-none d-sm-inline ms-1">Sebelumnya</span>
								</a>
							</li>

							<?php for ($i = 1; $i <= $total_pages; $i++): ?>
								<li class="page-item <?= $i === (int) $page ? 'active' : ''; ?>">
									<a class="page-link" href="<?= site_url('mahasiswa/page/'.$i); ?>"
										<?= $i === (int) $page ? 'aria-current="page"' : ''; ?>>
										<?= $i; ?>
									</a>
								</li>
							<?php endfor; ?>

							<li class="page-item <?= $page >= $total_pages ? 'disabled' : ''; ?>">
								<a class="page-link" href="<?= site_url('mahasiswa/page/'.min($total_pages, $page + 1)); ?>"
									<?= $page >= $total_pages ? 'tabindex="-1" aria-disabled="true"' : ''; ?>>
									<span class="d-none d-sm-inline me-1">Berikutnya</span>
									<i class="bi bi-chevron-right"></i>
								</a>
							</li>
						</ul>
					</nav>
				</div>
			<?php endif; ?>
		</div>

</main>

<script src="<?= base_url('assets/js/jquery.min.js'); ?>"></script>
<script>
$(document).ready(function () {
	function pesan(teks) { $('#info_mahasiswa').text(teks); }

	$('#btn_cari').click(function () {
		var id = $.trim($('#cari_id').val());
		$('#form_update').addClass('d-none');
		if (!/^[0-9]+$/.test(id)) { pesan('ID harus berupa angka'); return; }

		$.ajax({
			url: '<?= site_url('mahasiswa/get_mahasiswa'); ?>/' + encodeURIComponent(id),
			method: 'GET',
			dataType: 'json',
			success: function (data) {
				if (!data || data.error) { pesan('Data tidak ditemukan'); return; }
				$('#id').val(data.id);
				$('#nim').val(data.nim);
				$('#nama').val(data.nama);
				$('#email').val(data.email);
				$('#form_update').removeClass('d-none');
				pesan('Data ditemukan');
			},
			error: function () { pesan('Terjadi kesalahan request. Coba muat ulang dan masuk lagi.'); }
		});
	});

	$('#cari_id').on('keydown', function (e) {
		if (e.key === 'Enter') { $('#btn_cari').click(); }
	});

	$('#btn_simpan').click(function () {
		var data = {
			id: $('#id').val(),
			nim: $.trim($('#nim').val()),
			nama: $.trim($('#nama').val()),
			email: $.trim($('#email').val()),
			// Token CSRF wajib karena csrf_protection aktif
			'<?= $this->security->get_csrf_token_name(); ?>': '<?= $this->security->get_csrf_hash(); ?>'
		};

		$.ajax({
			url: '<?= site_url('mahasiswa/update'); ?>',
			method: 'POST',
			dataType: 'json',
			data: data,
			success: function (res) {
				pesan(res.pesan);
				if (res.status) {
					// Perbarui baris tabel tanpa reload
					var baris = $('tr[data-id="' + data.id + '"]');
					baris.find('.cell-nim').text(data.nim);
					baris.find('.cell-nama').text(data.nama);
					baris.find('.avatar').text(data.nama.split(/\s+/).slice(0, 2).map(function (k) { return k.charAt(0).toUpperCase(); }).join(''));
					baris.find('a[href^="mailto:"]').attr('href', 'mailto:' + data.email);
					baris.find('.col-email a').text(data.email);
				}
			},
			error: function () { pesan('Request gagal. Coba muat ulang dan masuk lagi.'); }
		});
	});
});
</script>
