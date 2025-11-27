<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends MY_Controller  {

    public function __construct() {
        parent::__construct();
        // Ensure the common_model is loaded
        $this->load->model('common_model');
    }

   public function index() {

    // Fixed Admin Credentials
    $admin_email = "info@itvisinnovations.com";
    $admin_password = "itvis@123"; 

   if ($this->input->method() === 'post') {

        $email = $this->input->post('email');
        $password = $this->input->post('password');

        if ($email == $admin_email && $password == $admin_password) {

            $this->session->set_userdata('admin_login', true);
            redirect('admin/dashboard');

        } else {
            // store error only on actual wrong login
            $this->session->set_flashdata('message', '<span style="color:red;">Invalid login details</span>');
            redirect('admin');
        }
    }

    // ✅ Load login view (no error here)
    $this->load->view('admin/login');
}
           public function dashboard() {
        
            if(!$this->session->userdata('admin_login')){
                redirect('admin/login');
            }

            $this->load->view('admin/header');
            $this->load->view('admin/sidebar');
            $this->load->view('admin/dashboard');
            $this->load->view('admin/footer');
        }

      public function category() {
        $this->load->view('admin/header');
        $this->load->view('admin/sidebar');
        $this->load->view('admin/dashboard');
        $this->load->view('admin/footer');
    }
    
    public function logout() {
        $this->session->sess_destroy();
        redirect(base_url('admin'));
    }
}
