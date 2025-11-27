<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pdf_model extends CI_Model {

    public function get_all(){
        return $this->db->get('page_pdfs')->result_array();
    }

    public function get($id){
        return $this->db->get_where('page_pdfs', ['id'=>$id])->row_array();
    }

   public function insert_or_update($page_name, $pdf_file){
    $exists = $this->db->get_where('page_pdfs', ['page_name'=>$page_name])->row_array();
    $data = [
        'pdf_file'   => $pdf_file,
        'created_at' => date('Y-m-d H:i:s')
    ];
    if($exists){
        $this->db->where('page_name', $page_name);
        $this->db->update('page_pdfs', $data);
    } else {
        $data['page_name'] = $page_name;
        $this->db->insert('page_pdfs', $data);
    }
}


    public function delete($id){
        $this->db->delete('page_pdfs', ['id'=>$id]);
    }
}
