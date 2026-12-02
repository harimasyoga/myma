<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Bookmark extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if ($this->session->userdata('status') != 'login') {
            redirect('Login');
        }
        $this->load->database();
        $this->load->helper(array('url', 'security'));
    }

    public function index()
    {
        $data['folder'] = $this->db->order_by('folder_path', 'ASC')->get('bookmark_folders')->result();
        $data['judul'] = 'Bookmark';
        $this->load->view('header', $data);
        $this->load->view('Bookmark/v_bookmark', $data);
        $this->load->view('footer');
    }

    public function List()
    {
        $this->index();
    }

    public function load_data()
    {
        $keyword = trim((string)$this->input->post('search'));
        $folder_id = $this->input->post('folder_id');
        $this->db->select('b.id, b.judul, b.url, b.folder_id, b.folder_path, b.catatan, f.nama_folder');
        $this->db->from('bookmark_items b');
        $this->db->join('bookmark_folders f', 'f.id = b.folder_id', 'left');
        if ($keyword !== '') {
            $this->db->group_start()
                ->like('b.judul', $keyword)
                ->or_like('b.url', $keyword)
                ->or_like('b.folder_path', $keyword)
                ->or_like('b.catatan', $keyword)
                ->group_end();
        }
        if ($folder_id !== '' && $folder_id !== null) {
            $this->db->where('b.folder_id', (int)$folder_id);
        }
        $rows = $this->db->order_by('b.judul', 'ASC')->get()->result();
        $data = array();
        $no = 1;
        foreach ($rows as $r) {
            $data[] = array(
                'no' => $no++,
                'id' => (int)$r->id,
                'judul' => $r->judul,
                'url' => $r->url,
                'folder_path' => $r->folder_path,
                'catatan' => $r->catatan
            );
        }
        $this->output->set_content_type('application/json')->set_output(json_encode(array('data' => $data)));
    }

    public function detail($id = 0)
    {
        $row = $this->db->get_where('bookmark_items', array('id' => (int)$id))->row();
        if (!$row) {
            show_404();
            return;
        }
        $this->output->set_content_type('application/json')->set_output(json_encode($row));
    }

    public function simpan()
    {
        $id = (int)$this->input->post('id');
        $judul = trim((string)$this->input->post('judul'));
        $url = trim((string)$this->input->post('url'));
        $folder_id = (int)$this->input->post('folder_id');
        $catatan = trim((string)$this->input->post('catatan'));

        if ($judul === '' || $url === '') {
            return $this->json_response(false, 'Judul dan URL wajib diisi.');
        }
        if (!preg_match('/^(https?:\/\/|file:\/\/)/i', $url)) {
            return $this->json_response(false, 'URL harus diawali http://, https://, atau file://.');
        }

        $folder = $this->db->get_where('bookmark_folders', array('id' => $folder_id))->row();
        if (!$folder) {
            return $this->json_response(false, 'Folder tidak ditemukan.');
        }

        $record = array(
            'folder_id' => $folder->id,
            'folder_path' => $folder->folder_path,
            'judul' => $judul,
            'url' => $url,
            'catatan' => $catatan
        );

        if ($id > 0) {
            $this->db->where('id', $id)->update('bookmark_items', $record);
            return $this->json_response(true, 'Bookmark berhasil diperbarui.');
        }
        $this->db->insert('bookmark_items', $record);
        return $this->json_response(true, 'Bookmark berhasil ditambahkan.');
    }

    public function hapus($id = 0)
    {
        $this->db->delete('bookmark_items', array('id' => (int)$id));
        $this->json_response(true, 'Bookmark dihapus.');
    }

    private function json_response($success, $message)
    {
        $this->output->set_content_type('application/json')
            ->set_output(json_encode(array('success' => $success, 'message' => $message)));
    }
}
