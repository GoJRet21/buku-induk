<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<main class="wrap page">

		<?php $this->load->view('templates/flash_alert'); ?>

		<div class="page-head">
			<div>
				<h1 class="page-title">Profil saya</h1>
				<p class="lead-text">Informasi akun dan data pribadi.</p>
			</div>
		</div>

		<div class="row g-4">
			<div class="col-lg-4">
				<div class="id-card">
					<span class="avatar avatar-lg"><?= html_escape(avatar_initials($profil['nama'])); ?></span>
					<h2><?= html_escape($profil['nama']); ?></h2>
					<p><?= html_escape($profil['prodi']); ?><br><?= html_escape($profil['kampus']); ?></p>
					<div class="npm npm-sm" aria-label="NPM <?= html_escape($profil['nim']); ?>">
						<?php foreach (str_split($profil['nim']) as $digit): ?><span aria-hidden="true"><?= html_escape($digit); ?></span><?php endforeach; ?>
					</div>
				</div>
				<dl class="facts">
					<div><dt>Angkatan</dt><dd><?= html_escape($profil['angkatan']); ?></dd></div>
					<div><dt>Semester</dt><dd><?= html_escape($profil['semester']); ?></dd></div>
					<div><dt>Status</dt><dd><?= status_badge($profil['status']); ?></dd></div>
				</dl>
			</div>

			<!-- Kartu form profil -->
			<div class="col-lg-8">
				<div class="sheet sheet-flush">
					<div class="sheet-head d-flex justify-content-between align-items-center py-3">
						<h2 class="section-title mb-0">Edit Data Profil</h2>
						<span class="count">Mode Demo</span>
					</div>
					<div class="sheet-body">
						<form action="<?= site_url('profil'); ?>" method="post" class="needs-validation" novalidate>
							<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
							<div class="row g-3">
								<div class="col-md-6">
									<label for="profil-nama" class="form-label">Nama Lengkap</label>
									<input type="text" class="form-control" id="profil-nama" name="nama" autocomplete="name"
										value="<?= html_escape($profil['nama']); ?>" required>
									<div class="invalid-feedback">Nama wajib diisi.</div>
								</div>

								<div class="col-md-6">
									<label for="profil-nim" class="form-label">NPM</label>
									<input type="text" class="form-control" id="profil-nim" name="nim" autocomplete="off"
										value="<?= html_escape($profil['nim']); ?>" readonly>
									<div class="form-text">NPM tidak dapat diubah melalui halaman ini.</div>
								</div>

								<div class="col-md-6">
									<label for="profil-prodi" class="form-label">Program Studi</label>
									<select class="form-select" id="profil-prodi" name="prodi" required>
										<option value="Informatika" <?= $profil['prodi'] === 'Informatika' ? 'selected' : ''; ?>>Informatika</option>
										<option value="Teknik Informatika" <?= $profil['prodi'] === 'Teknik Informatika' ? 'selected' : ''; ?>>Teknik Informatika</option>
										<option value="Sistem Informasi" <?= $profil['prodi'] === 'Sistem Informasi' ? 'selected' : ''; ?>>Sistem Informasi</option>
										<option value="Teknik Komputer" <?= $profil['prodi'] === 'Teknik Komputer' ? 'selected' : ''; ?>>Teknik Komputer</option>
										<option value="Teknologi Informasi" <?= $profil['prodi'] === 'Teknologi Informasi' ? 'selected' : ''; ?>>Teknologi Informasi</option>
									</select>
									<div class="invalid-feedback">Pilih program studi.</div>
								</div>

								<div class="col-md-6">
									<label for="profil-email" class="form-label">Email</label>
									<input type="email" class="form-control" id="profil-email" name="email" autocomplete="email"
										value="<?= html_escape($profil['email']); ?>" required>
									<div class="invalid-feedback">Masukkan email yang valid.</div>
								</div>

								<div class="col-md-6">
									<label for="profil-telepon" class="form-label">Nomor Telepon</label>
									<input type="tel" class="form-control" id="profil-telepon" name="telepon" autocomplete="tel"
										value="<?= html_escape($profil['telepon']); ?>" pattern="[0-9+\-\s]{8,20}" required>
									<div class="invalid-feedback">Masukkan nomor telepon yang valid.</div>
								</div>

								<div class="col-md-6">
									<label for="profil-status" class="form-label">Status Akademik</label>
									<input type="text" class="form-control" id="profil-status" name="status"
										value="<?= html_escape($profil['status']); ?>" readonly>
								</div>

								<div class="col-12">
									<label for="profil-alamat" class="form-label">Alamat</label>
									<textarea class="form-control" id="profil-alamat" name="alamat" autocomplete="street-address" rows="3" required><?= html_escape($profil['alamat']); ?></textarea>
									<div class="invalid-feedback">Alamat wajib diisi.</div>
								</div>
							</div>

							<p class="form-text mt-3 mb-0">Mode demo: perubahan tidak disimpan dan kembali ke nilai awal setelah halaman dimuat ulang.</p>

							<div class="mt-4"></div>

							<div class="d-flex flex-column flex-sm-row gap-2 justify-content-end">
								<button type="reset" class="btn btn-outline-secondary">
									<i class="bi bi-arrow-counterclockwise me-1"></i> Reset
								</button>
								<button type="submit" class="btn btn-primary">
									<i class="bi bi-save me-1"></i> Simpan Perubahan
								</button>
							</div>
						</form>
					</div>
				</div>
			</div>

		</div>
</main>

