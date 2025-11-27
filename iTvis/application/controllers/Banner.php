<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Banner extends MY_Controller {

       public function __construct() {
        parent::__construct();
        $this->load->model('common_model'); // your shared model
        $this->load->library('form_validation');
    }


    // Load Add Banner Page
public function add() {
    $this->load->library('form_validation');

    $this->form_validation->set_rules('title', 'Title', 'required');
    // $this->form_validation->set_rules('description', 'Description', 'required');

    if ($this->form_validation->run() == FALSE) {
        $this->load->view('admin/header');
        $this->load->view('admin/sidebar');
        $this->load->view('admin/add_banner');
        $this->load->view('admin/footer');
    } else {
        $config['upload_path']   = './uploads/banner/';
        $config['allowed_types'] = 'gif|jpg|jpeg|png|webp';
        $config['encrypt_name']  = TRUE;

        $this->load->library('upload', $config);
// var_dump($_FILES['banner_img']);  
// exit;

        if (!$this->upload->do_upload('banner_img')) {
            $data['upload_error'] = $this->upload->display_errors();
            $this->load->view('admin/header');
            $this->load->view('admin/sidebar');
            $this->load->view('admin/add_banner', $data);
            $this->load->view('admin/footer');
        }  else {
    $upload_data = $this->upload->data();

    $insertData = [
        'title'       => $this->input->post('title'),
        'alt'         => $this->input->post('alt'),
        'banner_img'  => $upload_data['file_name'],
        'added_date'  => date('Y-m-d H:i:s')
    ];

    if (!$this->common_model->insert('banner', $insertData)) {
        echo $this->db->last_query();
        echo $this->db->error()['message'];
        exit;
    }

    redirect('banner/manage');
}
}
}

    // Handle Add Banner Form Submission

    // List Banners
   public function manage() {
    $data['banner'] = $this->common_model->getAll('banner', 'id', 'DESC');
      $this->load->view('admin/header');
    $this->load->view('admin/sidebar');
    $this->load->view('admin/manage_banner', $data); // Adjust the view path as per your folder structure
    $this->load->view('admin/footer');
}


public function edit_banner($id) {
    $data['banner'] = $this->common_model->getWhere('banner', ['id' => $id]);
     $this->load->view('admin/header');
    $this->load->view('admin/sidebar');
    $this->load->view('admin/edit_banner', $data); // update path to your actual view
    $this->load->view('admin/footer');
}

public function update_banner($id) {
    $this->form_validation->set_rules('title', 'Title', 'required');

    if ($this->form_validation->run() == FALSE) {
        $this->edit_banner($id);
    } else {
        $current = $this->common_model->getRow('banner', ['id' => $id]);
        $image = $current->banner_img;

                if (!empty($_FILES['banner_img']['name'])) {   // ✅ change here
            $config['upload_path']   = './uploads/banner/';
          $config['allowed_types'] = 'gif|jpg|jpeg|png|webp';
            $config['encrypt_name']  = TRUE;
        
            $this->load->library('upload', $config);

            if ($this->upload->do_upload('banner_img')) {   // ✅ change here
                if (file_exists('./uploads/banner/' . $image)) {
                    unlink('./uploads/banner/' . $image);
                }
                $upload_data = $this->upload->data();
                $image = $upload_data['file_name'];
            } else {
                $this->session->set_flashdata('error', $this->upload->display_errors());
                redirect('Banner/edit_banner/' . $id);
            }
        }

        $data = [
            'title' => $this->input->post('title'),
            'alt' => $this->input->post('alt'),
            'banner_img' => $image,
            'added_date' => date('Y-m-d H:i:s')
        ];

        $this->common_model->update('banner', $data, ['id' => $id]);
        $this->session->set_flashdata('success', 'Banner updated successfully.');
        redirect('Banner/manage');
    }
}

public function delete_banner($id) {
    $banner = $this->common_model->getRow('banner', ['id' => $id]);

    if (!empty($banner->banner_img) && file_exists('./uploads/banner/' . $banner->banner_img)) {
        unlink('./uploads/banner/' . $banner->banner_img);
    }

    $this->common_model->delete('banner', ['id' => $id]);
    $this->session->set_flashdata('success', 'Banner deleted successfully.');
    redirect('Banner/manage');
}




}
