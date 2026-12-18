<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Mahasiswa_model - akses tabel `mahasiswa` (database db_ci3_auth).
 */
class Mahasiswa_model extends CI_Model {

	/**
	 * Seluruh data mahasiswa dummy.
	 *
	 * @return array
	 */
	public function get_all()
	{
		return $this->data_mahasiswa();
	}

	/**
	 * Mengambil sejumlah data terbaru (diurutkan dari NIM terbesar).
	 *
	 * @param int $limit
	 * @return array
	 */
	public function get_latest($limit = 5)
	{
		$mahasiswa = $this->data_mahasiswa();

		// Urutkan dari NIM terbesar, lalu ambil sejumlah $limit data.
		usort($mahasiswa, function ($a, $b) {
			return strcmp($b['nim'], $a['nim']);
		});

		return array_slice($mahasiswa, 0, (int) $limit);
	}

	/**
	 * Mengambil data mahasiswa dengan pagination sederhana.
	 *
	 * @param int $limit
	 * @param int $offset
	 * @return array
	 */
	public function get_paginated($limit, $offset)
	{
		return array_slice($this->data_mahasiswa(), (int) $offset, (int) $limit);
	}

	/**
	 * Menghitung seluruh mahasiswa.
	 *
	 * @return int
	 */
	public function count_all()
	{
		return count($this->data_mahasiswa());
	}

	/**
	 * Menghitung mahasiswa berdasarkan status.
	 *
	 * @param string $status
	 * @return int
	 */
	public function count_by_status($status)
	{
		$jumlah = 0;

		foreach ($this->data_mahasiswa() as $row)
		{
			if ($row['status'] === $status)
			{
				$jumlah++;
			}
		}

		return $jumlah;
	}

	/** Pertemuan 12: satu mahasiswa berdasarkan id. */
	public function get_by_id($id)
	{
		$this->db->where('id', $id);
		return $this->db->get('mahasiswa')->row();
	}

	/** Pertemuan 13: perbarui satu baris. */
	public function update_data($id, $data)
	{
		$this->db->where('id', $id);
		return $this->db->update('mahasiswa', $data);
	}

	/** Seluruh data dari tabel `mahasiswa`, urut NIM. */
	private function data_mahasiswa()
	{
		return $this->db->order_by('nim', 'ASC')->get('mahasiswa')->result_array();
	}
}
