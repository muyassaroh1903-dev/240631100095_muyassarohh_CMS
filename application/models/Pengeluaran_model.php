
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengeluaran_model extends CI_Model {

    // Mengambil seluruh data pengeluaran
    public function get_all()
    {
        $this->db->order_by('tanggal', 'DESC');
        return $this->db->get('pengeluaran')->result();
    }

    // Mengambil data berdasarkan ID
    public function get_by_id($id)
    {
        return $this->db->get_where('pengeluaran', array(
            'id' => $id
        ))->row();
    }

    // Menambahkan data pengeluaran
    public function insert($data)
    {
        return $this->db->insert('pengeluaran', $data);
    }

    // Mengubah data pengeluaran
    public function update($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('pengeluaran', $data);
    }

    // Menghapus data pengeluaran
    public function delete($id)
    {
        return $this->db->delete('pengeluaran', array(
            'id' => $id
        ));
    }
}
