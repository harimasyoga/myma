<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Menu Buku II - Basis Pengetahuan Buku II 2026
 * CodeIgniter 3
 *
 * Sumber data: lapisan teks PDF Buku II yang diunggah pengguna.
 * Pencarian awal dilakukan pada unit halaman agar nomor halaman PDF
 * dan nomor halaman tercetak tetap dapat ditelusuri.
 */
class Buku_ii extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        if ($this->session->userdata('status') != 'login') {
            redirect(base_url('Login'));
        }

        $this->load->database();
    }

    public function index()
    {
        $this->List();
    }

    public function List()
    {
        $data = array('judul' => 'Buku II - Basis Pengetahuan');

        $this->load->view('header', $data);
        $this->load->view('Buku_ii/v_buku_ii', $data);
        $this->load->view('footer');
    }

    /**
     * Pencarian seluruh unit halaman.
     * Setiap kata dalam query harus ditemukan pada teks halaman yang sama.
     */
    public function cari()
    {
        $this->output->set_content_type('application/json');

        $kata = trim((string) $this->input->get('q', true));
        $id_topik = (int) $this->input->get('id_topik');
        $query = $this->db
            ->select('h.id_halaman, h.halaman_pdf, h.halaman_cetak, h.isi_teks')
            ->from('buku_ii_halaman h')
            ->where('h.aktif', 1);

        if ($id_topik > 0) {
            $query->join(
                'buku_ii_topik_halaman th',
                'th.id_halaman = h.id_halaman',
                'inner'
            )->where('th.id_topik', $id_topik);
        }

        if ($kata !== '') {
            $kata = mb_substr($kata, 0, 150, 'UTF-8');
            $terms = preg_split('/\s+/u', $kata, -1, PREG_SPLIT_NO_EMPTY);

            foreach ($terms as $term) {
                $query->group_start()
                    ->like('h.isi_teks', $term)
                    ->or_like('h.halaman_cetak', $term)
                    ->or_like('h.halaman_pdf', $term)
                    ->group_end();
            }
        } elseif ($id_topik < 1) {
            // Jangan memuat semua halaman ketika pengguna belum mencari.
            echo json_encode(array('data' => array(), 'total' => 0));
            return;
        }

        $rows = $query
            ->distinct()
            ->order_by('h.halaman_pdf', 'ASC')
            ->limit(500)
            ->get()->result_array();

        $data = array();
        $no = 1;

        foreach ($rows as $row) {
            $plain = preg_replace('/\s+/u', ' ', strip_tags($row['isi_teks']));
            $excerpt = $this->_excerpt($plain, $kata);

            $data[] = array(
                'no' => $no++,
                'id_halaman' => (int) $row['id_halaman'],
                'halaman_pdf' => (int) $row['halaman_pdf'],
                'halaman_cetak' => $row['halaman_cetak'] === null ? '-' : $row['halaman_cetak'],
                'cuplikan' => $excerpt
            );
        }

        echo json_encode(array(
            'data' => $data,
            'total' => count($data),
            'dibatasi' => count($data) >= 500
        ));
    }

    private function _excerpt($text, $query)
    {
        if ($text === '') {
            return '[Tidak ada lapisan teks pada halaman ini. Periksa PDF asli.]';
        }

        $position = false;
        if ($query !== '') {
            $terms = preg_split('/\s+/u', trim($query), -1, PREG_SPLIT_NO_EMPTY);
            foreach ($terms as $term) {
                $position = mb_stripos($text, $term, 0, 'UTF-8');
                if ($position !== false) {
                    break;
                }
            }
        }

        if ($position === false) {
            return mb_substr($text, 0, 420, 'UTF-8') . (mb_strlen($text, 'UTF-8') > 420 ? '...' : '');
        }

        $start = max(0, $position - 150);
        $excerpt = mb_substr($text, $start, 480, 'UTF-8');

        return ($start > 0 ? '...' : '') . $excerpt .
            (mb_strlen($text, 'UTF-8') > ($start + 480) ? '...' : '');
    }

    public function detail($id = null)
    {
        $this->output->set_content_type('application/json');

        if (!is_numeric($id) || (int) $id < 1) {
            $this->output->set_status_header(400);
            echo json_encode(array('status' => false, 'message' => 'ID halaman tidak valid.'));
            return;
        }

        $halaman = $this->db
            ->where('id_halaman', (int) $id)
            ->where('aktif', 1)
            ->get('buku_ii_halaman')
            ->row_array();

        if (!$halaman) {
            $this->output->set_status_header(404);
            echo json_encode(array('status' => false, 'message' => 'Halaman tidak ditemukan.'));
            return;
        }

        $halaman['topik'] = $this->db
            ->select('t.id_topik, t.nama_topik')
            ->from('buku_ii_topik_halaman th')
            ->join('buku_ii_topik t', 't.id_topik = th.id_topik')
            ->where('th.id_halaman', (int) $id)
            ->where('t.aktif', 1)
            ->order_by('t.nama_topik', 'ASC')
            ->get()->result_array();

        echo json_encode(array('status' => true, 'data' => $halaman));
    }

    public function daftar_topik()
    {
        $this->output->set_content_type('application/json');

        $rows = $this->db
            ->select('id_topik, nama_topik, deskripsi')
            ->from('buku_ii_topik')
            ->where('aktif', 1)
            ->order_by('nama_topik', 'ASC')
            ->get()->result_array();

        echo json_encode(array('data' => $rows));
    }

    /** Tambah atau ubah label topik yang dikurasi pengguna. */
    public function simpan_topik()
    {
        $this->output->set_content_type('application/json');

        $nama = trim((string) $this->input->post('nama_topik', true));
        $deskripsi = trim((string) $this->input->post('deskripsi', true));
        $id = (int) $this->input->post('id_topik');

        if ($nama === '' || mb_strlen($nama, 'UTF-8') > 180) {
            echo json_encode($this->_response(false, 'Nama topik wajib diisi (maksimal 180 karakter).'));
            return;
        }

        $data = array(
            'nama_topik' => $nama,
            'deskripsi' => $deskripsi
        );

        if ($id > 0) {
            $exists = $this->db->where('id_topik', $id)->get('buku_ii_topik')->row();
            if (!$exists) {
                echo json_encode($this->_response(false, 'Topik tidak ditemukan.'));
                return;
            }
            $this->db->where('id_topik', $id)->update('buku_ii_topik', $data);
        } else {
            $this->db->insert('buku_ii_topik', $data);
        }

        if ($this->db->error()['code'] !== 0) {
            echo json_encode($this->_response(false, 'Topik tidak tersimpan. Nama topik mungkin sudah digunakan.'));
            return;
        }

        echo json_encode($this->_response(true, 'Topik berhasil disimpan.'));
    }

    /** Hubungkan halaman sumber dengan topik pilihan pengguna. */
    public function hubungkan_topik()
    {
        $this->output->set_content_type('application/json');

        $id_halaman = (int) $this->input->post('id_halaman');
        $id_topik = (int) $this->input->post('id_topik');
        $catatan = trim((string) $this->input->post('catatan_konteks', true));

        $halaman = $this->db->where('id_halaman', $id_halaman)->get('buku_ii_halaman')->row();
        $topik = $this->db->where('id_topik', $id_topik)->where('aktif', 1)->get('buku_ii_topik')->row();

        if (!$halaman || !$topik) {
            echo json_encode($this->_response(false, 'Halaman atau topik tidak ditemukan.'));
            return;
        }

        $exists = $this->db->where('id_halaman', $id_halaman)
            ->where('id_topik', $id_topik)
            ->get('buku_ii_topik_halaman')->row();

        if (!$exists) {
            $this->db->insert('buku_ii_topik_halaman', array(
                'id_halaman' => $id_halaman,
                'id_topik' => $id_topik,
                'catatan_konteks' => $catatan
            ));
        }

        echo json_encode($this->_response(true, 'Topik berhasil dihubungkan dengan halaman sumber.'));
    }

    public function hapus_hubungan_topik()
    {
        $this->output->set_content_type('application/json');

        $id_halaman = (int) $this->input->post('id_halaman');
        $id_topik = (int) $this->input->post('id_topik');

        $this->db->where('id_halaman', $id_halaman)
            ->where('id_topik', $id_topik)
            ->delete('buku_ii_topik_halaman');

        echo json_encode($this->_response(true, 'Hubungan topik dihapus.'));
    }

    private function _response($status, $message)
    {
        return array(
            'status' => $status,
            'message' => $message,
            'csrf_name' => $this->security->get_csrf_token_name(),
            'csrf_hash' => $this->security->get_csrf_hash()
        );
    }
}
