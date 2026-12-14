<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$nav_name = (string) $this->session->userdata('user_name');
$active   = isset($active_menu) ? $active_menu : 'dashboard';
$menu = array(
	'dashboard'      => array('dashboard', 'bi-house', 'Beranda'),
	'mahasiswa'      => array('mahasiswa', 'bi-journal-text', 'Mahasiswa'),
	'mahasiswa-form' => array('mahasiswa/tambah', 'bi-person-plus', 'Tambah'),
	'profil'         => array('profil', 'bi-person-vcard', 'Profil'),
);
?>
<header class="masthead">
	<div class="wrap masthead-top">
		<a class="brand" href="<?= site_url('dashboard'); ?>">Buku Induk Mahasiswa</a>
		<div class="d-flex align-items-center gap-2">
			<div class="dropdown">
				<button class="btn btn-head" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Notifikasi"><i class="bi bi-bell"></i></button>
				<ul class="dropdown-menu dropdown-menu-end">
					<li><h6 class="dropdown-header">Notifikasi (contoh)</h6></li>
					<li><a class="dropdown-item" href="<?= site_url('mahasiswa'); ?>">3 mahasiswa baru menunggu verifikasi.</a></li>
					<li><a class="dropdown-item" href="<?= site_url('mahasiswa'); ?>">Data semester ini sudah diperbarui.</a></li>
				</ul>
			</div>
			<div class="dropdown">
				<button class="btn btn-head dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
					<span class="avatar avatar-sm"><?= html_escape(avatar_initials($nav_name)); ?></span>
					<span class="d-none d-sm-inline user-name"><?= html_escape($nav_name); ?></span>
				</button>
				<ul class="dropdown-menu dropdown-menu-end">
					<li><h6 class="dropdown-header"><?= html_escape($this->session->userdata('user_email')); ?></h6></li>
					<li><a class="dropdown-item" href="<?= site_url('profil'); ?>"><i class="bi bi-person me-2"></i>Profil saya</a></li>
					<li><a class="dropdown-item text-danger" href="<?= site_url('logout'); ?>"><i class="bi bi-box-arrow-right me-2"></i>Keluar</a></li>
				</ul>
			</div>
		</div>
	</div>
	<nav class="wrap tabs" aria-label="Menu utama">
		<?php foreach ($menu as $key => $item): ?>
			<a href="<?= site_url($item[0]); ?>" class="<?= $active === $key ? 'active' : ''; ?>" <?= $active === $key ? 'aria-current="page"' : ''; ?>>
				<i class="bi <?= $item[1]; ?>"></i><span><?= $item[2]; ?></span>
			</a>
		<?php endforeach; ?>
	</nav>
</header>
