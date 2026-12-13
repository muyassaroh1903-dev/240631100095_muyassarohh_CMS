
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dbtest extends CI_Controller {

    public function index()
    {
        if ($this->db->conn_id) {
            echo "KONEKSI DATABASE SIPEMA BERHASIL!";
        } else {
            echo "KONEKSI DATABASE GAGAL!";
        }
    }
}
