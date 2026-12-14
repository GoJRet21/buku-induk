<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$rekap = array('Aktif' => $total_aktif, 'Cuti' => $total_cuti, 'Lulus' => $total_lulus,
	'Non-Aktif' => $total_mahasiswa - $total_aktif - $total_cuti - $total_lulus);
$urut = array();
foreach (array_keys($rekap) as $status)
{
	foreach ($semua_mahasiswa as $m)
	{
		if ($m['status'] === $status) $urut[] = $m;
	}
}
?>
<main class="wrap page">
	<?php $this->load->view('templates/flash_alert'); ?>

	<div class="page-head">
		<div>
			<h1 class="page-title">Halo, <?= html_escape($this->session->userdata('user_name')); ?></h1>
			<p class="lead-text">Ada <?= (int) $total_mahasiswa; ?> mahasiswa tercatat. Ini keadaannya sekarang.</p>
		</div>
		<a href="<?= site_url('mahasiswa/tambah'); ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah mahasiswa</a>
	</div>

	<section class="sheet" aria-labelledby="peta">
		<h2 id="peta" class="section-title">Peta status</h2>
		<div class="seats">
			<?php foreach ($urut as $m): ?>
				<?php $label = $m['nama'].', '.$m['status']; ?>
				<button type="button" class="seat status-<?= strtolower($m['status']); ?>" title="<?= html_escape($label); ?>"
					aria-label="<?= html_escape($label); ?>" data-label="<?= html_escape($label); ?>"><?= html_escape(avatar_initials($m['nama'])); ?></button>
			<?php endforeach; ?>
		</div>
		<p class="seat-info" id="seatInfo" aria-live="polite">Satu kotak untuk satu mahasiswa. Pilih kotak untuk melihat namanya.</p>
		<dl class="legend">
			<?php foreach ($rekap as $status => $jumlah): ?>
				<div>
					<dt><span class="key status-<?= strtolower($status); ?>"></span><?= $status; ?></dt>
					<dd><?= (int) $jumlah; ?> <small><?= $total_mahasiswa > 0 ? round($jumlah / $total_mahasiswa * 100) : 0; ?>%</small></dd>
				</div>
			<?php endforeach; ?>
		</dl>
	</section>

	<section class="sheet sheet-flush" aria-labelledby="terbaru">
		<div class="sheet-head">
			<h2 id="terbaru" class="section-title mb-0">Mahasiswa terbaru</h2>
			<a href="<?= site_url('mahasiswa'); ?>">Lihat semua</a>
		</div>
		<ul class="roll">
			<?php foreach ($mahasiswa_terbaru as $m): ?>
				<li>
					<span class="avatar"><?= html_escape(avatar_initials($m['nama'])); ?></span>
					<span class="who"><strong><?= html_escape($m['nama']); ?></strong><small><?= html_escape($m['nim']); ?>, <?= html_escape($m['prodi']); ?></small></span>
					<?= status_badge($m['status']); ?>
				</li>
			<?php endforeach; ?>
		</ul>
	</section>
</main>
