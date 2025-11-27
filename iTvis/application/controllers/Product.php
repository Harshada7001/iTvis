<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Product extends MY_Controller  {
public function __construct() {
        parent::__construct();
        $this->load->model('common_model');
    }
public function add()
{
    $image = '';
    $pdf   = '';

    if ($this->input->post()) {
        // Make sure upload folders exist and are writable
        $imgDir = FCPATH . 'uploads/';
        $pdfDir = FCPATH . 'uploads/pdf/';
        if (!is_dir($imgDir)) { @mkdir($imgDir, 0755, true); }
        if (!is_dir($pdfDir)) { @mkdir($pdfDir, 0755, true); }

        // Load upload lib once
        $this->load->library('upload');

        /* ---------- IMAGE UPLOAD (optional) ---------- */
        if (!empty($_FILES['product_img']['name'])) {
            $config_img = [
                'upload_path'      => $imgDir,
                'allowed_types'    => 'gif|jpg|jpeg|png|webp',
                'max_size'         => 10240,             // 10MB
                'file_ext_tolower' => true,
                'remove_spaces'    => true,
                'encrypt_name'     => true,
            ];
            $this->upload->initialize($config_img);

            if (!$this->upload->do_upload('product_img')) {
                // Fail early with a visible message
                $this->session->set_flashdata('error', 'Image upload failed: ' . $this->upload->display_errors('', ''));
                redirect('product/add');
                return;
            }
            $image = $this->upload->data('file_name');
        }

        /* ---------- PDF UPLOAD (optional) ---------- */
        if (!empty($_FILES['product_pdf']['name'])) {
            $config_pdf = [
                'upload_path'      => $pdfDir,
                'allowed_types'    => 'pdf',
                'max_size'         => 20480,             // 20MB
                'file_ext_tolower' => true,
                'remove_spaces'    => true,
                'encrypt_name'     => true,
            ];
            $this->upload->initialize($config_pdf);

            if (!$this->upload->do_upload('product_pdf')) {
                // Fail early with a visible message
                $this->session->set_flashdata('error', 'PDF upload failed: ' . $this->upload->display_errors('', ''));
                redirect('product/add');
                return;
            }
            $pdf = $this->upload->data('file_name');
        }

        /* ---------- INSERT TO DB ---------- */
        $dataArray = [
            'product_name'        => $this->input->post('product_name'),
            'product_description' => $this->input->post('product_description'),
            'product_img'         => $image,
            'product_pdf'         => $pdf, // <-- stored here
            'category_id'         => $this->input->post('category_id'),
            'subcategory_id'      => $this->input->post('subcategory_id'),
             'product_img_link'   => $this->input->post('product_img_link')
            // 'product_type'        => $this->input->post('product_type'),
            // 'allow_boq'           => $this->input->post('allow_boq') ? 1 : 0,
        ];

        // Use your model or raw DB—both fine
        if ($this->common_model->insert_data('product', $dataArray)) {
            $this->session->set_flashdata('success', 'Product added successfully.');
            redirect('product/manage');
            return;
        } else {
            $this->session->set_flashdata('error', 'Error inserting product.');
            redirect('product/add');
            return;
        }
    }

    // Load dropdown data
    $data['categories']    = $this->db->get('category')->result();
    $data['subcategories'] = $this->db->get('subcategory')->result();

    // Views
    $this->load->view('admin/header');
    $this->load->view('admin/sidebar');
    $this->load->view('admin/add_product', $data);
    $this->load->view('admin/footer');
}



public function edit_product($product_id)
{
    $this->load->model('common_model');

    // Fetch product data
    $data['product'] = $this->db->where('product_id', $product_id)->get('product')->row();

    // Keep old files
    $product_img = $data['product']->product_img;
    $pdf         = $data['product']->product_pdf;

    if ($this->input->post()) {
        // -------- Upload Image --------
        if (!empty($_FILES['product_img']['name'])) {
            $config_img['upload_path']   = './uploads/';
            $config_img['allowed_types'] = 'gif|jpg|jpeg|png|webp';
            $config_img['max_size']      = 10240;

            $this->load->library('upload', $config_img, 'imgupload');
            if ($this->imgupload->do_upload('product_img')) {
                $upload_data = $this->imgupload->data();
                $product_img = $upload_data['file_name'];
            }
        }

        // -------- Upload PDF --------
        if (!empty($_FILES['product_pdf']['name'])) {
            $config_pdf['upload_path']   = './uploads/pdf/';
            $config_pdf['allowed_types'] = 'pdf';
            $config_pdf['max_size']      = 20480;

            $this->load->library('upload', $config_pdf, 'pdfupload');
            if ($this->pdfupload->do_upload('product_pdf')) {
                $upload_data = $this->pdfupload->data();
                $pdf         = $upload_data['file_name'];
            }
        }

        // -------- Update DB --------
        $dataUpdate = array(
            'category_id'        => implode(',', (array) $this->input->post('category_id')),
            'subcategory_id'     => implode(',', (array) $this->input->post('subcategory_id')),
            'product_name'       => $this->input->post('product_name'),
            'product_type'       => $this->input->post('product_type'),
            'product_img_link'   => $this->input->post('product_img_link'),
            'product_description'=> $this->input->post('product_description'),
            'product_pdf'        => $pdf,   // ✅ correct column name
            'product_img'        => $product_img,
            'allow_boq'          => $this->input->post('allow_boq') ? 1 : 0
        );

        if ($this->common_model->update_data('product', 'product_id', $product_id, $dataUpdate)) {
            redirect(base_url('product/manage'));
        } else {
            echo 'Error while editing product.';
        }
    }

     $data['categories']    = $this->common_model->get_all_categories();
    $data['subcategories'] = $this->db->get('subcategory')->result(); 

    $this->load->view('admin/header');
    $this->load->view('admin/sidebar');
    $this->load->view('admin/edit_products', $data);
    $this->load->view('admin/footer');
}


	function delete_product ($product_id){
		/* $delete = $this->db->where('listing_id', $listing_id)->delete('tbl_listings');
			
			if($delete == true){
				echo 'successfully deleted';
			redirect(base_url('listings/add'));
			}else{
				echo 'error while delete';
			} */
			$delete = $this->common_model->delete_data('product','product_id', $product_id);
		
			if($delete == true){
				//echo 'successfully deleted';
			redirect(base_url('product/manage'));
			}else{
				echo 'error while delete';
			} 
			
			
		}
	
	
	
// public function get_subcategories()
// {
//     $category_id = $this->input->post('category_id');
//     $subcategories = $this->db
//         ->where('category_id', $category_id)
//         ->get('subcategory')
//         ->result();

//     echo '<option value="">-- Select Subcategory --</option>';
//     foreach ($subcategories as $sub) {
//         echo '<option value="' . $sub->id . '">' . $sub->subcategory_name . '</option>';
//     }
// }


public function get_subcategories()
{
    $category_id = $this->input->post('category_id');
    $this->load->model('common_model'); // Make sure model is loaded

    $subcategories = $this->common_model->getSubcategories($category_id);

    if (!empty($subcategories)) {
        foreach ($subcategories as $subcategory) {
            echo '<option value="' . $subcategory->id . '">' . $subcategory->subcategory_name . '</option>';
        }
    }
}


function manage()
{
    $this->db->select('product.*, GROUP_CONCAT(category.category_name SEPARATOR ", ") as category_names, GROUP_CONCAT(subcategory.subcategory_name SEPARATOR ", ") as subcategory_names');
    $this->db->from('product');
    $this->db->join('subcategory', 'FIND_IN_SET(subcategory.id, product.subcategory_id)', 'left');
    $this->db->join('category', 'FIND_IN_SET(category.id, product.category_id)', 'left');
    $this->db->group_by('product.product_id');
    $this->db->order_by('product.product_id', 'DESC'); 
    $data['product'] = $this->db->get()->result();
    
    $this->load->view('admin/header');
    $this->load->view('admin/sidebar');
    $this->load->view('admin/manage_product', $data);
    $this->load->view('admin/footer');
}



public function manage_downloads()
{
    $this->load->model('common_model');
    $data['products'] = $this->common_model->get_all('download');
     $this->load->view('admin/header');
          $this->load->view('admin/sidebar');
    $this->load->view('admin/manage_downloads', $data);
       $this->load->view('admin/footer');
}

// public function add_download()
// {
//     if ($_POST) {
//         $config['upload_path'] = './uploads/';
//         $config['allowed_types'] = 'jpg|jpeg|png|gif';
//         $this->load->library('upload', $config);

//         if ($this->upload->do_upload('product_img')) {
//             $uploadData = $this->upload->data();
//             $image_name = $uploadData['file_name'];
//         } else {
//             $image_name = '';
//         }

//         $data = [
//             'product_name' => $this->input->post('product_name'),
//             // 'product_description' => $this->input->post('product_description'),
//             'product_img' => $image_name,
//             'category' => $this->input->post('category') // optional if you want tab-wise products
//         ];

//         $this->common_model->insert('download', $data);
//         redirect('product/manage_downloads');
//     } else {
//          $this->load->view('admin/header');
//           $this->load->view('admin/sidebar');
//         $this->load->view('admin/add_download');
//          $this->load->view('admin/footer');
//     }
// }

public function add_download()
{
    if ($_POST) {
        $this->load->library('upload');

        // Upload image
        $config['upload_path'] = './uploads/';
        $config['allowed_types'] = 'jpg|jpeg|png|gif';
        $this->upload->initialize($config);

        if ($this->upload->do_upload('product_img')) {
            $uploadData = $this->upload->data();
            $image_name = $uploadData['file_name'];
        } else {
            $image_name = '';
        }

        // Upload PDF
        $pdf_name = '';
        if (!empty($_FILES['product_pdf']['name'])) {
            $config['upload_path'] = './uploads/';
            $config['allowed_types'] = 'pdf';
            $this->upload->initialize($config);

            if ($this->upload->do_upload('product_pdf')) {
                $uploadData = $this->upload->data();
                $pdf_name = $uploadData['file_name'];
            }
        }

        $data = [
            'product_name' => $this->input->post('product_name'),
            // 'product_description' => $this->input->post('product_description'),
            'product_img'  => $image_name,
            'product_pdf'  => $pdf_name,
            'category'     => $this->input->post('category')
        ];

        $this->common_model->insert('download', $data);
        redirect('product/manage_downloads');
    } else {
        $this->load->view('admin/header');
        $this->load->view('admin/sidebar');
        $this->load->view('admin/add_download');
        $this->load->view('admin/footer');
    }
}




public function edit_download($id)
{
    $this->load->model('common_model');
    $data['product'] = $this->common_model->get_by_field('download', 'id', $id);


    $this->load->view('admin/header');
    $this->load->view('admin/sidebar');
    $this->load->view('admin/edit_download', $data);
    $this->load->view('admin/footer');
}


public function update_download($id) {
    $data = [
        'product_name' => $this->input->post('product_name'),
        'category'     => $this->input->post('category'),
    ];

    // Handle image update
    if (!empty($_FILES['product_img']['name'])) {
        $config['upload_path']   = './uploads/';
        $config['allowed_types'] = 'jpg|jpeg|png|gif';
        $this->load->library('upload', $config);

        if ($this->upload->do_upload('product_img')) {
            $uploadData = $this->upload->data();
            $data['product_img'] = $uploadData['file_name'];
        }
    } else {
        $data['product_img'] = $this->input->post('old_img');
    }

    // Handle PDF update
    if (!empty($_FILES['product_pdf']['name'])) {
        $config['upload_path']   = './uploads/';
        $config['allowed_types'] = 'pdf';
        $this->load->library('upload', $config);

        if ($this->upload->do_upload('product_pdf')) {
            $uploadData = $this->upload->data();
            $data['product_pdf'] = $uploadData['file_name'];
        }
    } else {
        $data['product_pdf'] = $this->input->post('old_pdf');
    }

    // Update DB
    $this->common_model->update('download', $data, 'id', $id);

    redirect('product/manage_downloads');
}


public function delete_download($id)
{
    $this->load->model('common_model');
    $product = $this->common_model->get_by_field('download', 'id', $id);

    if (!empty($product->product_img) && file_exists('./uploads/'.$product->product_img)) {
        unlink('./uploads/'.$product->product_img);
    }

    if (!empty($product->product_pdf) && file_exists('./uploads/'.$product->product_pdf)) {
        unlink('./uploads/'.$product->product_pdf);
    }

    $this->common_model->delete('download', ['id' => $id]);
    redirect('product/manage_downloads');
}


// public function product_slider() {
//     $this->load->model('common_model');
//     $data['products'] = $this->common_model->get_five_products();

//     echo '<pre>';
//     print_r($data['products']);
//     exit;
// }



	
}
