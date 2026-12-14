<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!doctype html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?= html_escape(isset($title) ? $title : 'Beranda'); ?> | Buku Induk Mahasiswa</title>
	<link rel="stylesheet" href="<?= base_url('assets/bootstrap/css/bootstrap.min.css'); ?>">
	<link rel="stylesheet" href="<?= base_url('assets/bootstrap-icons/bootstrap-icons.min.css'); ?>">
	<link rel="stylesheet" href="<?= base_url('assets/css/custom.css'); ?>">
</head>
<body class="auth-body">
<main class="auth">
	<section class="auth-side">
		<p class="brand">Buku Induk Mahasiswa</p>
		<div>
			<p class="auth-headline">Satu nama, satu nomor, satu catatan.</p>
			<div class="npm" aria-label="NPM 23111100031">
				<?php foreach (str_split('23111100031') as $digit): ?><span aria-hidden="true"><?= $digit; ?></span><?php endforeach; ?>
			</div>
		</div>
		<p class="auth-note">Proyek praktikum Khoiruzzad, Informatika. Bukan situs resmi kampus.</p>
	</section>
	<section class="auth-main">
		<div class="auth-form">
			<?php $this->load->view('templates/flash_alert'); ?>
