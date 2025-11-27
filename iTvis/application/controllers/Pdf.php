<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pdf extends CI_Controller {
     public $Pdf_model;
    // Declare properties to prevent dynamic property warnings in PHP 8.2+
    public $session;
    public $upload;
    public $form_validation;
    public $email;
    public $benchmark;
    public $hooks;
    public $config;
    public $log;
    public $utf8;
    public $uri;
    public $router;
    public $output;
    public $security;
    public $input;
    public $lang;
    public $load;
    public $db; // <-- changed from protected to public
    public function __construct()
    {
    
        parent::__construct();
        $this->load->model('Pdf_model');
        $this->load->library('form_validation');
        $this->load->library('session');
        $this->load->library('email');
        $this->load->library('upload');
        $this->load->database();
    }


    public function add_pdf() {
    $data['pdfs'] = $this->Pdf_model->get_all(); // optional: show existing PDFs
    $this->load->view('admin/header');
		$this->load->view('admin/sidebar');
    $this->load->view('admin/add_pdf', $data);
        $this->load->view('admin/footer');
}


    public function manage_pdf() {
        $data['pdfs'] = $this->Pdf_model->get_all();
        $this->load->view('admin/header');
		$this->load->view('admin/sidebar');
		$this->load->view('admin/manage_pdf', $data);
        $this->load->view('admin/footer');
    }

public function save() {
    $page_name = $this->input->post('name', TRUE);

if (empty($page_name)) {
    $this->session->set_flashdata('error', 'Page name is required!');
    redirect('pdf/add_pdf');
}


    if (!empty($_FILES['pdf_file']['name'])) {

        $_FILES['file']['name']     = $_FILES['pdf_file']['name'];
        $_FILES['file']['type']     = $_FILES['pdf_file']['type'];
        $_FILES['file']['tmp_name'] = $_FILES['pdf_file']['tmp_name'];
        $_FILES['file']['error']    = $_FILES['pdf_file']['error'];
        $_FILES['file']['size']     = $_FILES['pdf_file']['size'];

        $config['upload_path']   = FCPATH . 'uploads/pdf/';
        $config['allowed_types'] = 'pdf';
        $config['encrypt_name']  = TRUE;
        $config['max_size']      = 10240;

        $this->load->library('upload', $config);
        $this->upload->initialize($config);

        if ($this->upload->do_upload('file')) {
            $uploadData = $this->upload->data();

            // Pass exactly 2 arguments as expected by the model
            $this->Pdf_model->insert_or_update($page_name, $uploadData['file_name']);

            $this->session->set_flashdata('success', 'PDF uploaded successfully!');
            redirect('pdf/manage_pdf');
        } else {
            echo "Upload failed: " . $this->upload->display_errors();
            exit;
        }

    } else {
        echo "No PDF file selected.";
        exit;
    }
}



    public function delete($id){
        $this->Pdf_model->delete($id);
        redirect('pdf/manage_pdf');
    }
}
