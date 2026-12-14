<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<main class="wrap wrap-narrow page">

		<div class="page-head">
			<div>
				<h1 class="page-title">Tambah mahasiswa</h1>
				<p class="lead-text">Semua kolom wajib diisi. Dalam mode demo, data diperiksa tetapi tidak disimpan.</p>
			</div>
			<a href="<?= site_url('mahasiswa'); ?>" class="btn btn-outline-secondary">Kembali ke daftar</a>
		</div>

		<?php if (validation_errors()): ?>
			<div class="alert alert-danger d-flex align-items-start gap-2 mt-3" role="alert">
				<i class="bi bi-exclamation-triangle-fill mt-1"></i>
				<div>
					<strong>Periksa kembali data yang diisi.</strong>
					<?= validation_errors('<div class="small">', '</div>'); ?>
				</div>
			</div>
		<?php endif; ?>

		<div class="row g-3 mt-1">

			<!-- Kolom form -->
			<div class="col-12">
				<div class="sheet">
					<div class="sheet-body">

						<!--
							needs-validation + novalidate = validasi HTML5 memakai gaya Bootstrap.
							JavaScript di assets/js/app.js akan menambahkan class was-validated.
						-->
						<form action="<?= site_url('mahasiswa/tambah'); ?>" method="post" class="needs-validation" novalidate>
							<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

							<div class="row g-3">
								<div class="col-md-6">
									<label for="nim" class="form-label">NIM <span class="text-danger">*</span></label>
									<div class="input-group has-validation">
										<input type="text" class="form-control <?= form_error('nim') ? 'is-invalid' : ''; ?>"
											id="nim" name="nim" value="<?= set_value('nim'); ?>" autocomplete="off"
											placeholder="Contoh: 20230015" inputmode="numeric" pattern="[0-9]{8,12}"
											minlength="8" maxlength="12" required>
										<div class="invalid-feedback">NIM wajib diisi, berupa 8&ndash;12 digit angka.</div>
									</div>
									<?php if (form_error('nim')): ?>
										<div class="text-danger small mt-1"><?= form_error('nim'); ?></div>
									<?php endif; ?>
								</div>

								<div class="col-md-6">
									<label for="nama" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
									<div class="input-group has-validation">
										<input type="text" class="form-control <?= form_error('nama') ? 'is-invalid' : ''; ?>"
											id="nama" name="nama" value="<?= set_value('nama'); ?>" autocomplete="name"
											placeholder="Contoh: Rina Marlina" minlength="3" maxlength="100" required>
										<div class="invalid-feedback">Nama wajib diisi minimal 3 karakter.</div>
									</div>
									<?php if (form_error('nama')): ?>
										<div class="text-danger small mt-1"><?= form_error('nama'); ?></div>
									<?php endif; ?>
								</div>

								<div class="col-md-6">
									<label for="prodi" class="form-label">Program Studi <span class="text-danger">*</span></label>
									<select class="form-select <?= form_error('prodi') ? 'is-invalid' : ''; ?>"
										id="prodi" name="prodi" required>
										<option value="" <?= set_value('prodi') === '' ? 'selected' : ''; ?> disabled>-- Pilih Program Studi --</option>
										<?php foreach ($prodi_options as $prodi): ?>
											<option value="<?= html_escape($prodi); ?>" <?= set_select('prodi', $prodi); ?>>
												<?= html_escape($prodi); ?>
											</option>
										<?php endforeach; ?>
									</select>
									<div class="invalid-feedback">Silakan pilih program studi.</div>
									<?php if (form_error('prodi')): ?>
										<div class="text-danger small mt-1"><?= form_error('prodi'); ?></div>
									<?php endif; ?>
								</div>

								<div class="col-md-6">
									<label for="email" class="form-label">Email <span class="text-danger">*</span></label>
									<div class="input-group has-validation">
										<input type="email" class="form-control <?= form_error('email') ? 'is-invalid' : ''; ?>"
											id="email" name="email" value="<?= set_value('email'); ?>" autocomplete="email"
											placeholder="nama@example.com" required>
										<div class="invalid-feedback">Masukkan alamat email yang valid.</div>
									</div>
									<?php if (form_error('email')): ?>
										<div class="text-danger small mt-1"><?= form_error('email'); ?></div>
									<?php endif; ?>
								</div>
							</div>

							<div class="mt-4"></div>

							<div class="d-flex flex-column flex-sm-row gap-2 justify-content-end">
								<a href="<?= site_url('mahasiswa'); ?>" class="btn btn-outline-secondary">
									<i class="bi bi-x-lg me-1"></i> Batal
								</a>
								<button type="submit" class="btn btn-primary">
									<i class="bi bi-save me-1"></i> Periksa data
								</button>
							</div>
						</form>

					</div>
				</div>
			</div>

		</div>
</main>
