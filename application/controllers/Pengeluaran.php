
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengeluaran extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        // Memanggil Model Pengeluaran
        $this->load->model('Pengeluaran_model');

        // Memanggil library
        $this->load->library(array('form_validation', 'session'));
    }

    // Menampilkan seluruh data pengeluaran
    public function index()
    {
        $data['pengeluaran'] = $this->Pengeluaran_model->get_all();

        $this->load->view('pengeluaran/index', $data);
    }

    // Menampilkan form tambah
    public function tambah()
    {
        $this->load->view('pengeluaran/tambah');
    }

    // Menyimpan data baru
    public function simpan()
    {
        $this->form_validation->set_rules('tanggal', 'Tanggal', 'required');
        $this->form_validation->set_rules('kategori', 'Kategori', 'required');
        $this->form_validation->set_rules('keterangan', 'Keterangan', 'required');
        $this->form_validation->set_rules('nominal', 'Nominal', 'required|numeric|greater_than[0]');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('pengeluaran/tambah');
        }

        $data = array(
            'tanggal'    => $this->input->post('tanggal', TRUE),
            'kategori'   => $this->input->post('kategori', TRUE),
            'keterangan' => $this->input->post('keterangan', TRUE),
            'nominal'    => $this->input->post('nominal', TRUE)
        );

        $this->Pengeluaran_model->insert($data);

        $this->session->set_flashdata(
            'success',
            'Data pengeluaran berhasil ditambahkan!'
        );

        redirect('pengeluaran');
    }

    // Menampilkan form edit
    public function edit($id)
    {
        $data['pengeluaran'] = $this->Pengeluaran_model->get_by_id($id);

        if (!$data['pengeluaran']) {
            show_404();
        }

        $this->load->view('pengeluaran/edit', $data);
    }

    // Memperbarui data
    public function update($id)
    {
        $this->form_validation->set_rules('tanggal', 'Tanggal', 'required');
        $this->form_validation->set_rules('kategori', 'Kategori', 'required');
        $this->form_validation->set_rules('keterangan', 'Keterangan', 'required');
        $this->form_validation->set_rules('nominal', 'Nominal', 'required|numeric|greater_than[0]');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('pengeluaran/edit/' . $id);
        }

        $data = array(
            'tanggal'    => $this->input->post('tanggal', TRUE),
            'kategori'   => $this->input->post('kategori', TRUE),
            'keterangan' => $this->input->post('keterangan', TRUE),
            'nominal'    => $this->input->post('nominal', TRUE)
        );

        $this->Pengeluaran_model->update($id, $data);

        $this->session->set_flashdata(
            'success',
            'Data pengeluaran berhasil diperbarui!'
        );

        redirect('pengeluaran');
    }

    // Menghapus data
    public function hapus($id)
    {
        $pengeluaran = $this->Pengeluaran_model->get_by_id($id);

        if (!$pengeluaran) {
            show_404();
        }

        $this->Pengeluaran_model->delete($id);

        $this->session->set_flashdata(
            'success',
            'Data pengeluaran berhasil dihapus!'
        );

        redirect('pengeluaran');
    }
}
