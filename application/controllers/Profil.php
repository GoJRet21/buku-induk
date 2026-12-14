<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Controller Profil
 *
 * Menampilkan profil mahasiswa menggunakan komponen Card, Grid,
 * Form, dan Button Bootstrap.
 */
class Profil extends Auth_Controller {

	public function index()
	{
		// Simulasi proses simpan profil (tanpa database).
		if ($this->input->method() === 'post')
		{
			$this->session->set_flashdata(
				'success',
				'Perubahan profil berhasil divalidasi. Mode demo: data belum disimpan ke database.'
			);

			redirect('profil');
		}

		$data = array(
			'title'       => 'Profil Mahasiswa',
			'active_menu' => 'profil',
			'profil'      => array(
				'nim'      => '23111100031',
				'nama'     => 'Khoiruzzad',
				'prodi'    => 'Informatika',
				'email'    => 'khoiruzzad@example.com',
				'telepon'  => '0812-0000-0000',
				'kampus'   => 'Universitas PGRI Yogyakarta',
				'angkatan' => '2023',
				'semester' => 'Ganjil 2026/2027',
				'status'   => 'Aktif',
				'alamat'   => 'Yogyakarta',
			),
		);

		// Nama & email diambil dari session hasil login.
		$data['profil']['nama']  = $this->session->userdata('user_name');
		$data['profil']['email'] = $this->session->userdata('user_email');

		$this->load->view('templates/header', $data);
		$this->load->view('templates/navbar', $data);
		$this->load->view('profil/index', $data);
		$this->load->view('templates/footer', $data);
		$this->load->view('templates/scripts', $data);
	}
}
