<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller
{
     public $common_model;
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

        $this->load->model('common_model');
        $this->load->library('form_validation');
        $this->load->library('session');
        $this->load->library('email');
        $this->load->library('upload');
        $this->load->database();

        // DO NOT assign libraries to properties manually (e.g., $this->session = ...)
    }



public function subcategory($subcategory_id)
{
    $this->load->helper('text');
    $this->load->model('common_model');

    if (!isset($_SESSION['session_id'])) {
        $_SESSION['session_id'] = rand(1, 999);
    }

    $data['subcategory'] = $this->db
        ->where('id', $subcategory_id)
        ->get('subcategory')
        ->row();

    // Products under this subcategory
    $data['product'] = $this->db
        ->where("FIND_IN_SET('$subcategory_id', subcategory_id) >", 0)
        ->get('product')
        ->result();

    // Subcategories for sidebar or dropdown
    $data['all_subcategories'] = $this->common_model->getSubcategory();

    // ✅ Add header data like subproduct page
    $categories = $this->db->get('category')->result();
    foreach ($categories as &$cat) {
        $cat->subcategories = $this->db
            ->where('category_id', $cat->id)
            ->get('subcategory')
            ->result();
    }
    $data['categories'] = $categories;
    $data['products'] = $this->common_model->get_homepage_products(5);
    $data['logos'] = $this->common_model->get_all_logos();

    $this->load->view('home/header', $data);
    $this->load->view('home/subcategory', $data);
    $this->load->view('home/footer');
}


public function subproduct($category_id = null)
{
    $this->load->model('common_model');
    $this->load->helper('text');
$categories = $this->db->get('category')->result();
    // Get all categories with subcategories
    $categories = $this->db->get('category')->result();
    foreach ($categories as &$cat) {
        $cat->subcategories = $this->db
            ->where('category_id', $cat->id)
            ->get('subcategory')
            ->result();
    }
$data['product'] = $this->db
    ->like('category_id', $category_id)
    ->get('product')
    ->result();

    $data['categories'] = $categories;
      $data['products'] = $this->common_model->get_homepage_products(5);
    $data['logos'] = $this->common_model->get_all_logos();

    // Fetch selected category details
    if ($category_id !== null) {
        $data['category'] = $this->db->where('id', $category_id)->get('category')->row();
        $data['products'] = $this->common_model->get_products_by_category($category_id);
        $data['category_name'] = $this->common_model->get_category_name($category_id);
    } else {
        $data['category'] = null;
        $data['products'] = [];
        $data['category_name'] = '';
    }
 

    $this->load->view('home/header', $data);
    $this->load->view('home/subproduct', $data);
    $this->load->view('home/footer');
}
	
     public function privacy() 
     {
          $data = [];
    if ($this->session->userdata('logged_in')) {
        $data['is_logged_in'] = true;
        $data['username'] = $this->session->userdata('username');
    } else {
        $data['is_logged_in'] = false;
    }
    $user_id = $this->session->userdata('id');
        $this->load->view('home/header',$data);    
        $this->load->view('home/privacy');
        $this->load->view('home/footer');
    }
    
    
// 	public function download() 
//      {
//           $data = [];
//     if ($this->session->userdata('logged_in')) {
//         $data['is_logged_in'] = true;
//         $data['username'] = $this->session->userdata('username');
//     } else {
//         $data['is_logged_in'] = false;
//     }
//     $user_id = $this->session->userdata('id');
//         $this->load->view('home/header',$data);    
//         $this->load->view('home/download');
//         $this->load->view('home/footer');
//     }
// public function download()
// {
//     $this->load->model('common_model');
//     // Fetch all products from 'download' table
//     $data['productdata'] = $this->common_model->getAll('download', 'id', 'DESC');
//     $this->load->view('home/header',$data);
//     $this->load->view('home/download', $data);
//       $this->load->view('home/footer');
// }

public function download()
{
    $this->load->model('common_model');
$data['first_tab_products']  = $this->common_model->get_products_by_category('first tab');
    $data['second_tab_products'] = $this->common_model->get_products_by_category('second tab');

    // Fetch all products from 'download' table
    $allProducts = $this->common_model->get_all('download');

    // Group products by category (assuming you have a 'category' field in your table)
    $productsByCategory = [];
    if (!empty($allProducts)) {
        foreach ($allProducts as $p) {
            $productsByCategory[$p->category][] = $p;
        }
    }

    // Pass to view
    $data['productsByCategory'] = $productsByCategory;
 // Fetch all categories
    $categories = $this->db->get('category')->result();

    // Attach subcategories for each category
    foreach ($categories as &$category) {
        $category->subcategories = $this->db
            ->where('category_id', $category->id)
            ->get('subcategory')
            ->result();
    }

    $data['categories'] = $categories;
    $this->load->view('home/header', $data);
    $this->load->view('home/download', $data);
    $this->load->view('home/footer');
}

public function about()
{
    // $data['categories'] = $this->common_model->get_all_categories(); // Adjust method name if different
        $this->load->model('common_model');

    // Fetch all categories
    $categories = $this->db->get('category')->result();

    // Attach subcategories for each category
    foreach ($categories as &$category) {
        $category->subcategories = $this->db
            ->where('category_id', $category->id)
            ->get('subcategory')
            ->result();
    }

    $data['categories'] = $categories;
    $data['products'] = $this->common_model->get_homepage_products(5);
    $data['logos'] = $this->common_model->get_all_logos();


    $this->load->view('home/header', $data);
    $this->load->view('home/about'); // Your about view file
    $this->load->view('home/footer');
}


// public function index() {
//     $this->load->model('common_model');
//     $data['categories'] = $this->db->get('category')->result(); 
//     $data['products'] = $this->common_model->get_homepage_products(5); // limit to 5 products
//      $data['logos'] = $this->common_model->get_all_logos();
//     $this->load->view('home/header', $data);
//     $this->load->view('home/index', $data);
//     $this->load->view('home/footer');
// }

public function index() {
    $this->load->model('common_model');

    // Fetch all categories
    $categories = $this->db->get('category')->result();

    // Attach subcategories for each category
    foreach ($categories as &$category) {
        $category->subcategories = $this->db
            ->where('category_id', $category->id)
            ->get('subcategory')
            ->result();
    }

    $data['categories'] = $categories;
    $data['products'] = $this->common_model->get_homepage_products(5);
    $data['logos'] = $this->common_model->get_all_logos();
    $data['banner'] = $this->common_model->getAll('banner', 'id', 'DESC');
    $this->load->view('home/header', $data);
    $this->load->view('home/index', $data);
    $this->load->view('home/footer');
}

// public function product_slider() {
//     $this->load->database();
//     $query = $this->db->get('product')->result();

//     echo '<pre>';
//     print_r($query);
//     exit;
// }


// public function product_slider() {
//     $this->load->model('common_model');
//     $data['products'] = $this->common_model->get_five_products_from_different_categories();
//     $this->load->view('home/index', $data);
// }






	public function contact()
{
    $this->load->model('common_model');

    // Fetch all categories
    $categories = $this->db->get('category')->result();

    // Attach subcategories for each category
    foreach ($categories as &$category) {
        $category->subcategories = $this->db
            ->where('category_id', $category->id)
            ->get('subcategory')
            ->result();
    }

    $data['categories'] = $categories;
    $data['products'] = $this->common_model->get_homepage_products(5);
    $data['logos'] = $this->common_model->get_all_logos();

    
    // 	$data['categories'] = $this->db->get('category')->result(); 
        $this->load->view('home/header',$data);    
        $this->load->view('home/contact');
        $this->load->view('home/footer');
}

	public function industries()
{
   
   $this->load->model('common_model');

    // Fetch all categories
    $categories = $this->db->get('category')->result();

    // Attach subcategories for each category
    foreach ($categories as &$category) {
        $category->subcategories = $this->db
            ->where('category_id', $category->id)
            ->get('subcategory')
            ->result();
    }

    $data['categories'] = $categories;
    $data['products'] = $this->common_model->get_homepage_products(5);
    $data['logos'] = $this->common_model->get_all_logos();

    // 	$data['categories'] = $this->db->get('category')->result(); 
        $this->load->view('home/header',$data);    
        $this->load->view('home/industries');
        $this->load->view('home/footer');
}


	public function switching_automation()
{
   $this->load->model('common_model');

    // Fetch all categories
    $categories = $this->db->get('category')->result();

    // Attach subcategories for each category
    foreach ($categories as &$category) {
        $category->subcategories = $this->db
            ->where('category_id', $category->id)
            ->get('subcategory')
            ->result();
    }

    $data['categories'] = $categories;
    $data['products'] = $this->common_model->get_homepage_products(5);
    $data['logos'] = $this->common_model->get_all_logos();

    // 	$data['categories'] = $this->db->get('category')->result(); 
        $this->load->view('home/header',$data);    
        $this->load->view('home/switching_automation');
        $this->load->view('home/footer');
}

	public function light_hvac_light_fan()
{
   $this->load->model('common_model');

    // Fetch all categories
    $categories = $this->db->get('category')->result();

    // Attach subcategories for each category
    foreach ($categories as &$category) {
        $category->subcategories = $this->db
            ->where('category_id', $category->id)
            ->get('subcategory')
            ->result();
    }

    $data['categories'] = $categories;
    $data['products'] = $this->common_model->get_homepage_products(5);
    $data['logos'] = $this->common_model->get_all_logos();

    // 	$data['categories'] = $this->db->get('category')->result(); 
        $this->load->view('home/header',$data);    
        $this->load->view('home/light-hvac-light-fan');
        $this->load->view('home/footer');
}
	public function dusk_dawn_automated_switching()
{
   $this->load->model('common_model');

    // Fetch all categories
    $categories = $this->db->get('category')->result();

    // Attach subcategories for each category
    foreach ($categories as &$category) {
        $category->subcategories = $this->db
            ->where('category_id', $category->id)
            ->get('subcategory')
            ->result();
    }

    $data['categories'] = $categories;
    $data['products'] = $this->common_model->get_homepage_products(5);
    $data['logos'] = $this->common_model->get_all_logos();

    // 	$data['categories'] = $this->db->get('category')->result(); 
        $this->load->view('home/header',$data);    
        $this->load->view('home/dusk-dawn-automated-switching');
        $this->load->view('home/footer');
}

	public function indoor()
{
   $this->load->model('common_model');

    // Fetch all categories
    $categories = $this->db->get('category')->result();

    // Attach subcategories for each category
    foreach ($categories as &$category) {
        $category->subcategories = $this->db
            ->where('category_id', $category->id)
            ->get('subcategory')
            ->result();
    }

    $data['categories'] = $categories;
    $data['products'] = $this->common_model->get_homepage_products(5);
    $data['logos'] = $this->common_model->get_all_logos();

    // 	$data['categories'] = $this->db->get('category')->result(); 
        $this->load->view('home/header',$data);    
        $this->load->view('home/indoor');
        $this->load->view('home/footer');
}

	public function industrial_plants_warehouses()
{
    $this->load->model('common_model');

    // Fetch all categories
    $categories = $this->db->get('category')->result();

    // Attach subcategories for each category
    foreach ($categories as &$category) {
        $category->subcategories = $this->db
            ->where('category_id', $category->id)
            ->get('subcategory')
            ->result();
    }

    $data['categories'] = $categories;
    $data['products'] = $this->common_model->get_homepage_products(5);
    $data['logos'] = $this->common_model->get_all_logos();

   
    // 	$data['categories'] = $this->db->get('category')->result(); 
        $this->load->view('home/header',$data);    
        $this->load->view('home/industrial-plants-warehouses');
        $this->load->view('home/footer');
}



	public function dali_wired_solutions()
{
   $this->load->model('common_model');

    // Fetch all categories
    $categories = $this->db->get('category')->result();

    // Attach subcategories for each category
    foreach ($categories as &$category) {
        $category->subcategories = $this->db
            ->where('category_id', $category->id)
            ->get('subcategory')
            ->result();
    }

    $data['categories'] = $categories;
    $data['products'] = $this->common_model->get_homepage_products(5);
    $data['logos'] = $this->common_model->get_all_logos();

    // 	$data['categories'] = $this->db->get('category')->result(); 
        $this->load->view('home/header',$data);    
        $this->load->view('home/dali-wired-solutions');
        $this->load->view('home/footer');
}


	public function human_centric_lighting()
{
   $this->load->model('common_model');

    // Fetch all categories
    $categories = $this->db->get('category')->result();

    // Attach subcategories for each category
    foreach ($categories as &$category) {
        $category->subcategories = $this->db
            ->where('category_id', $category->id)
            ->get('subcategory')
            ->result();
    }

    $data['categories'] = $categories;
    $data['products'] = $this->common_model->get_homepage_products(5);
    $data['logos'] = $this->common_model->get_all_logos();

    // 	$data['categories'] = $this->db->get('category')->result(); 
        $this->load->view('home/header',$data);    
        $this->load->view('home/human-centric-lighting');
        $this->load->view('home/footer');
}


	public function dalli_duo_technology()
{
   $this->load->model('common_model');

    // Fetch all categories
    $categories = $this->db->get('category')->result();

    // Attach subcategories for each category
    foreach ($categories as &$category) {
        $category->subcategories = $this->db
            ->where('category_id', $category->id)
            ->get('subcategory')
            ->result();
    }

    $data['categories'] = $categories;
    $data['products'] = $this->common_model->get_homepage_products(5);
    $data['logos'] = $this->common_model->get_all_logos();

    // 	$data['categories'] = $this->db->get('category')->result(); 
        $this->load->view('home/header',$data);    
        $this->load->view('home/dalli-duo-technology');
        $this->load->view('home/footer');
}

	public function lms_by_dali_2_apc()
{
   $this->load->model('common_model');

    // Fetch all categories
    $categories = $this->db->get('category')->result();

    // Attach subcategories for each category
    foreach ($categories as &$category) {
        $category->subcategories = $this->db
            ->where('category_id', $category->id)
            ->get('subcategory')
            ->result();
    }

    $data['categories'] = $categories;
    $data['products'] = $this->common_model->get_homepage_products(5);
    $data['logos'] = $this->common_model->get_all_logos();

    // 	$data['categories'] = $this->db->get('category')->result(); 
        $this->load->view('home/header',$data);    
        $this->load->view('home/lms-by-dali-2-apc');
        $this->load->view('home/footer');
}
	public function lighting_management_systems()
{
   $this->load->model('common_model');

    // Fetch all categories
    $categories = $this->db->get('category')->result();

    // Attach subcategories for each category
    foreach ($categories as &$category) {
        $category->subcategories = $this->db
            ->where('category_id', $category->id)
            ->get('subcategory')
            ->result();
    }

    $data['categories'] = $categories;
    $data['products'] = $this->common_model->get_homepage_products(5);
    $data['logos'] = $this->common_model->get_all_logos();

    // 	$data['categories'] = $this->db->get('category')->result(); 
        $this->load->view('home/header',$data);    
        $this->load->view('home/lighting-management-systems');
        $this->load->view('home/footer');
}
	public function ccms()
{
   $this->load->model('common_model');

    // Fetch all categories
    $categories = $this->db->get('category')->result();

    // Attach subcategories for each category
    foreach ($categories as &$category) {
        $category->subcategories = $this->db
            ->where('category_id', $category->id)
            ->get('subcategory')
            ->result();
    }

    $data['categories'] = $categories;
    $data['products'] = $this->common_model->get_homepage_products(5);
    $data['logos'] = $this->common_model->get_all_logos();

    // 	$data['categories'] = $this->db->get('category')->result(); 
        $this->load->view('home/header',$data);    
        $this->load->view('home/ccms');
        $this->load->view('home/footer');
}

	public function uvgi()
{
   $this->load->model('common_model');

    // Fetch all categories
    $categories = $this->db->get('category')->result();

    // Attach subcategories for each category
    foreach ($categories as &$category) {
        $category->subcategories = $this->db
            ->where('category_id', $category->id)
            ->get('subcategory')
            ->result();
    }

    $data['categories'] = $categories;
    $data['products'] = $this->common_model->get_homepage_products(5);
    $data['logos'] = $this->common_model->get_all_logos();

    // 	$data['categories'] = $this->db->get('category')->result(); 
        $this->load->view('home/header',$data);    
        $this->load->view('home/uvgi');
        $this->load->view('home/footer');
}
	public function maintained_non_maintained_emergency_lighting()
{
    $this->load->model('common_model');

    // Fetch all categories
    $categories = $this->db->get('category')->result();

    // Attach subcategories for each category
    foreach ($categories as &$category) {
        $category->subcategories = $this->db
            ->where('category_id', $category->id)
            ->get('subcategory')
            ->result();
    }

    $data['categories'] = $categories;
    $data['products'] = $this->common_model->get_homepage_products(5);
    $data['logos'] = $this->common_model->get_all_logos();

   
    // 	$data['categories'] = $this->db->get('category')->result(); 
        $this->load->view('home/header',$data);    
        $this->load->view('home/maintained-non-maintained-emergency-lighting.php');
        $this->load->view('home/footer');
}


	public function warehouses()
{
   $this->load->model('common_model');

    // Fetch all categories
    $categories = $this->db->get('category')->result();

    // Attach subcategories for each category
    foreach ($categories as &$category) {
        $category->subcategories = $this->db
            ->where('category_id', $category->id)
            ->get('subcategory')
            ->result();
    }

    $data['categories'] = $categories;
    $data['products'] = $this->common_model->get_homepage_products(5);
    $data['logos'] = $this->common_model->get_all_logos();

    // 	$data['categories'] = $this->db->get('category')->result(); 
        $this->load->view('home/header',$data);    
        $this->load->view('home/warehouses');
        $this->load->view('home/footer');
}


	public function offices()
{
    $this->load->model('common_model');

    // Fetch all categories
    $categories = $this->db->get('category')->result();

    // Attach subcategories for each category
    foreach ($categories as &$category) {
        $category->subcategories = $this->db
            ->where('category_id', $category->id)
            ->get('subcategory')
            ->result();
    }

    $data['categories'] = $categories;
    $data['products'] = $this->common_model->get_homepage_products(5);
    $data['logos'] = $this->common_model->get_all_logos();

   
    // 	$data['categories'] = $this->db->get('category')->result(); 
        $this->load->view('home/header',$data);    
        $this->load->view('home/offices');
        $this->load->view('home/footer');
}



	public function retail_show_room()
{
   $this->load->model('common_model');

    // Fetch all categories
    $categories = $this->db->get('category')->result();

    // Attach subcategories for each category
    foreach ($categories as &$category) {
        $category->subcategories = $this->db
            ->where('category_id', $category->id)
            ->get('subcategory')
            ->result();
    }

    $data['categories'] = $categories;
    $data['products'] = $this->common_model->get_homepage_products(5);
    $data['logos'] = $this->common_model->get_all_logos();

    // 	$data['categories'] = $this->db->get('category')->result(); 
        $this->load->view('home/header',$data);    
        $this->load->view('home/retail-show-room');
        $this->load->view('home/footer');
}
	public function hospitals()
{
   $this->load->model('common_model');

    // Fetch all categories
    $categories = $this->db->get('category')->result();

    // Attach subcategories for each category
    foreach ($categories as &$category) {
        $category->subcategories = $this->db
            ->where('category_id', $category->id)
            ->get('subcategory')
            ->result();
    }

    $data['categories'] = $categories;
    $data['products'] = $this->common_model->get_homepage_products(5);
    $data['logos'] = $this->common_model->get_all_logos();

    // 	$data['categories'] = $this->db->get('category')->result(); 
        $this->load->view('home/header',$data);    
        $this->load->view('home/hospitals');
        $this->load->view('home/footer');
}
	public function schools()
{
   $this->load->model('common_model');

    // Fetch all categories
    $categories = $this->db->get('category')->result();

    // Attach subcategories for each category
    foreach ($categories as &$category) {
        $category->subcategories = $this->db
            ->where('category_id', $category->id)
            ->get('subcategory')
            ->result();
    }

    $data['categories'] = $categories;
    $data['products'] = $this->common_model->get_homepage_products(5);
    $data['logos'] = $this->common_model->get_all_logos();

    // 	$data['categories'] = $this->db->get('category')->result(); 
        $this->load->view('home/header',$data);    
        $this->load->view('home/schools');
        $this->load->view('home/footer');
}

	public function hotels()
{
   
   $this->load->model('common_model');

    // Fetch all categories
    $categories = $this->db->get('category')->result();

    // Attach subcategories for each category
    foreach ($categories as &$category) {
        $category->subcategories = $this->db
            ->where('category_id', $category->id)
            ->get('subcategory')
            ->result();
    }

    $data['categories'] = $categories;
    $data['products'] = $this->common_model->get_homepage_products(5);
    $data['logos'] = $this->common_model->get_all_logos();
    // 	$data['categories'] = $this->db->get('category')->result(); 
        $this->load->view('home/header',$data);    
        $this->load->view('home/hotels');
        $this->load->view('home/footer');
}

	public function home_villa()
{
   
   $this->load->model('common_model');

    // Fetch all categories
    $categories = $this->db->get('category')->result();

    // Attach subcategories for each category
    foreach ($categories as &$category) {
        $category->subcategories = $this->db
            ->where('category_id', $category->id)
            ->get('subcategory')
            ->result();
    }

    $data['categories'] = $categories;
    $data['products'] = $this->common_model->get_homepage_products(5);
    $data['logos'] = $this->common_model->get_all_logos();
    // 	$data['categories'] = $this->db->get('category')->result(); 
        $this->load->view('home/header',$data);    
        $this->load->view('home/home-villa');
        $this->load->view('home/footer');
}
// 	public function contact_mail()
// {
    
//      $data = [];
//     if ($this->session->userdata('logged_in')) {
//         $data['is_logged_in'] = true;
//         $data['username'] = $this->session->userdata('username');
//     } else {
//         $data['is_logged_in'] = false;
//     }
    
//       $this->load->view('home/header',$data);    
//         $this->load->view('home/contact_mail');
//         $this->load->view('home/footer');
// }



   public function products(){
	{
	     //$session_id = session_id();
    if(isset($_SESSION['session_id'])) {
            $session_id = $_SESSION['session_id'];
            } else {
            $_SESSION['session_id'] = rand(1,999);
            $session_id = $_SESSION['session_id'];
            }
	   // error_reporting(0);
		  $this->load->library('session');
		  $name = $this->session->userdata('username');
		  //$userId = $this->session->userdata('userId');
		  //echo "user name".$name;
	   	$data['productdata'] = $this->common_model->getAllProducts();
        $data['subcategory'] = $this->common_model->getSubcategory();
        // $data['market'] = $this->common_model->get_mws();
        $data['categories'] = $this->common_model->get_cat();
       // $data['subcategories'] = $this->common_model->getSubcategories();

              
        //   print_r($data['productdata'] );die();
        // $boqCount = $this->common_model->fetch_boq_product_count($session_id);
    
    // Pass count to view data
    // $data['boqCount'] = $boqCount;
    // $bulkCount = $this->common_model->fetch_bulk_product_count($session_id);
        // $data['bulkCount'] = $bulkCount;
		$this->load->view('home/header',$data);
		//$this->load->view('home/header');
		$this->load->view('home/product');
		$this->load->view('home/footer');
	}

}
// public function product_detail($id)
// {
//     $this->load->model('common_model');

//     // Fetch categories
//     $categories = $this->db->get('category')->result();
//     foreach ($categories as &$category) {
//         $category->subcategories = $this->db
//             ->where('category_id', $category->id)
//             ->get('subcategory')
//             ->result();
            
//     }
//     $data['categories'] = $categories;

//     // ✅ Fetch one product
//     $data['product'] = $this->db->where('id', $id)->get('product')->row();

//     // ✅ Fetch sub images for that product
//     $data['sub_images'] = $this->db
//         ->get_where('product_id', $id)
//         ->get('product_images')
//         ->result();

//     $data['logos'] = $this->common_model->get_all_logos();

//     $this->load->view('home/header');
//     $this->load->view('home/product_detail', $data);
//     $this->load->view('home/footer');
// }
	
public function product_detail($id)
{
    $this->load->model('common_model');

    // ✅ Fetch categories with their subcategories
    $categories = $this->db->get('category')->result();
    foreach ($categories as &$category) {
        $category->subcategories = $this->db
            ->where('category_id', $category->id)
            ->get('subcategory')
            ->result();
    }
    $data['categories'] = $categories;

    // ✅ Fetch product details by product_id
    $data['product'] = $this->db
        ->where('product_id', $id)
        ->get('product')
        ->row(); // single product

    // ✅ Fetch related products from the same subcategory
    if (!empty($data['product'])) {
        $data['related_products'] = $this->db
            ->where('subcategory_id', $data['product']->subcategory_id)
            ->where('product_id !=', $id) // exclude current product
            ->get('product')
            ->result();
    } else {
        $data['related_products'] = [];
    }

    $data['logos'] = $this->common_model->get_all_logos();

    $this->load->view('home/header', $data);
    $this->load->view('home/product_detail', $data);
    $this->load->view('home/footer');
}
   

	function projects()
	{
	    	if(isset($_SESSION['session_id'])) {
            $session_id = $_SESSION['session_id'];
            } else {
            $_SESSION['session_id'] = rand(1,999);
            $session_id = $_SESSION['session_id'];
            }
	    $uid = $this->session->userdata('userId');
		$boqCount = $this->common_model->fetch_boq_product_count($uid);
        $data['boqCount'] = $boqCount;
		$data['subcategories'] = $this->common_model->getSubcategories();
		$data['market'] = $this->common_model->get_mws();
		$data['project'] = $this->common_model->get_project();
		//print_r($data['project']);die();
        $boqCount = $this->common_model->fetch_boq_product_count($session_id);
        $bulkCount = $this->common_model->fetch_bulk_product_count($session_id);
        $data['bulkCount'] = $bulkCount;
        $data['boqCount'] = $boqCount;
		$this->load->view('home/header',$data);
	
		$this->load->view('home/projects',$data);
		$this->load->view('home/footer');
	}
   
	public function projectdetail($id) {
    $uid = $this->session->userdata('userId');
    $data['subcategories'] = $this->common_model->getSubcategories();
    $data['market'] = $this->common_model->get_mws();
    $data['projectdata'] = $this->common_model->getAllproject($id);

    // Fetching videos specific to the project
    $data['videos'] = $this->common_model->get_videos_by_project($id);
// print_r($this->common_model->get_videos_by_project($id));die;
    $boqCount = $this->common_model->fetch_boq_product_count($uid);
    $data['boqCount'] = $boqCount;
$bulkCount = $this->common_model->fetch_bulk_product_count($session_id);
        $data['bulkCount'] = $bulkCount;
    // Collect images into an array
    $data['images'] = [
        'pro_img1' => $data['projectdata']->pro_img1,
        'pro_img2' => $data['projectdata']->pro_img2,
        'pro_img3' => $data['projectdata']->pro_img3,
        'pro_img4' => $data['projectdata']->pro_img4,
        'pro_img5' => $data['projectdata']->pro_img5,
        'pro_img6' => $data['projectdata']->pro_img6
    ];

    $this->load->view('home/header', $data);
    $this->load->view('home/projectdetail', $data);
    $this->load->view('home/footer');
}
	
	
	
	
public function product($category_id)
{
    // Session management (optional, keeping as-is)
    if (isset($_SESSION['session_id'])) {
        $session_id = $_SESSION['session_id'];
    } else {
        $_SESSION['session_id'] = rand(1, 999);
        $session_id = $_SESSION['session_id'];
    }

    // Get products by category
    $data['productdata'] = $this->common_model->getProductByCategory($category_id);

    // Get category and subcategory list if needed in view
    $data['categories'] = $this->db->get('category')->result(); 
    $data['subcategories'] = $this->common_model->getSubcategory();

    // Load views
    $this->load->view('home/header', $data);
    $this->load->view('home/product', $data); // Rename your view to product.php
    $this->load->view('home/footer');
}


 public function add_logo() {
        $this->load->view('admin/header');
		$this->load->view('admin/sidebar');
        $this->load->view('admin/add_logo');
        $this->load->view('admin/footer');
    }

public function save_logo() {
    if (!empty($_FILES['logo']['name'])) {
        $upload_path = FCPATH . 'uploads/logos'; // no trailing slash

        $config['upload_path']   = $upload_path;
        $config['allowed_types'] = 'jpg|jpeg|png|gif|webp';
        $config['encrypt_name']  = TRUE;

        $this->load->library('upload', $config, 'upload_logo');

        if (!$this->upload_logo->do_upload('logo')) {
            echo "Upload Error: " . $this->upload_logo->display_errors();
        } else {
            $data = $this->upload_logo->data();

            $insert = [
                'image' => $data['file_name'],
                'created_at' => date('Y-m-d H:i:s')
            ];

            $this->common_model->insert_logo($insert);
            redirect('home/manage_logos');
        }
    } else {
        echo "No file selected.";
    }
}

    public function manage_logos() {
        $data['logos'] = $this->common_model->get_all_logos();
        $this->load->view('admin/header');
        $this->load->view('admin/sidebar');
        $this->load->view('admin/manage_logos', $data);
        $this->load->view('admin/footer');
    }
    public function delete_logo($id) {
        $this->common_model->delete_logo($id);
        redirect('admin/manage_logos');
    }


public function test_upload_path() {
    $path = FCPATH . 'uploads/logos/';
    echo "Path: $path<br>";
    echo "Exists: " . (is_dir($path) ? 'Yes' : 'No') . "<br>";
    echo "Writable: " . (is_writable($path) ? 'Yes' : 'No') . "<br>";
}

public function add_best_seller() {
    $data['products'] = $this->db->get('product')->result(); // Fetch all products
    $data['images'] = $this->common_model->getBestSellerImages();

    $this->load->view('admin/header');
    $this->load->view('admin/sidebar');
    $this->load->view('admin/add_best_seller', $data);
    $this->load->view('admin/footer');
}



// public function addBestSellerImage() {
//     if ($_FILES['image']['name'] != '') {
//         $config['upload_path'] = './uploads/best_seller/';
//         $config['allowed_types'] = 'jpg|jpeg|png|webp';
//         $config['file_name'] = time() . $_FILES['image']['name'];
//         $this->load->library('upload', $config);

//         if (!$this->upload->do_upload('image')) {
//             $this->session->set_flashdata('error', $this->upload->display_errors());
//         } else {
//             $uploadData = $this->upload->data();
//             $data = array('image' => 'uploads/best_seller/' . $uploadData['file_name']);
//             $this->common_model->insertBestSellerImage($data);
//             $this->session->set_flashdata('success', 'Image added successfully!');
//         }
//     }

//     redirect('admin/add_best_seller');
// }



public function manage_best_seller() {
    $data['best_seller'] = $this->common_model->getAllBestSellers('best_seller_images', 'id', 'DESC');
    $this->load->view('admin/header');
    $this->load->view('admin/sidebar');
    $this->load->view('admin/manage_best_seller', $data);
    $this->load->view('admin/footer');
}

public function save_best_seller() {
    $name = $this->input->post('name', TRUE);
$product_id = $this->input->post('product_id', TRUE);
    if (!empty($_FILES['image']['name'])) {
        $upload_path = FCPATH . 'uploads/bestseller';

        $config['upload_path']   = $upload_path;
        $config['allowed_types'] = 'jpg|jpeg|png|gif|webp';
        $config['encrypt_name']  = TRUE;

        $this->load->library('upload', $config, 'upload_bestseller');

        if (!$this->upload_bestseller->do_upload('image')) {
            echo "Upload Error: " . $this->upload_bestseller->display_errors();
        } else {
            $data = $this->upload_bestseller->data();

            $insert = [
                'name'       => $name,
                'image'      => $data['file_name'],
                'product_id' => $product_id,
                'created_at' => date('Y-m-d H:i:s')
            ];

            $this->common_model->insertBestSellerImage($insert);
            redirect('home/manage_best_seller');
        }
    } else {
        echo "No file selected.";
    }
}

public function edit_best_seller($id)
{
    // Fetch the existing best seller row
    $data['best_seller'] = $this->db->where('id', $id)->get('best_seller_images')->row();
 $data['products'] = $this->db->get('product')->result(); // Fetch for dropdown

    if (!$data['best_seller']) {
        show_404();
    }

    $this->load->view('admin/header');
    $this->load->view('admin/sidebar');
    $this->load->view('admin/edit_best_seller', $data);
    $this->load->view('admin/footer');
}

public function update_best_seller($id)
{
    $name = $this->input->post('name', TRUE);
     $product_id = $this->input->post('product_id', TRUE);
    $old_image = $this->input->post('old_image');

    $update = [
        'name'       => $name,
        'product_id'  => $this->input->post('product_id', TRUE),
        'updated_at' => date('Y-m-d H:i:s')
    ];

    if (!empty($_FILES['image']['name'])) {
        $upload_path = FCPATH . 'uploads/bestseller';

        $config['upload_path']   = $upload_path;
        $config['allowed_types'] = 'jpg|jpeg|png|gif|webp';
        $config['encrypt_name']  = TRUE;

        $this->load->library('upload', $config, 'upload_bestseller');

        if (!$this->upload_bestseller->do_upload('image')) {
            $this->session->set_flashdata('error', $this->upload_bestseller->display_errors());
            redirect('home/edit_best_seller/'.$id);
        } else {
            $data = $this->upload_bestseller->data();
            $update['image'] = $data['file_name'];

            // delete old image
            if (!empty($old_image) && file_exists(FCPATH.'uploads/bestseller/'.$old_image)) {
                @unlink(FCPATH.'uploads/bestseller/'.$old_image);
            }
        }
    }

    $this->common_model->update_data('best_seller_images', 'id', $id, $update);
    $this->session->set_flashdata('success', 'Best Seller updated successfully!');
    redirect('home/manage_best_seller');
}



public function delete_best_seller($id) {
    if (!$id) {
        show_error('ID not provided');
    }
    
    $deleted = $this->common_model->deleteBestSeller($id);
    if ($deleted) {
        $this->session->set_flashdata('success', 'Deleted successfully');
    } else {
        $this->session->set_flashdata('error', 'Deletion failed');
    }
    redirect('home/manage_best_seller');
}






// public function upload_best_seller() {
//     if (!empty($_FILES['image']['name'])) {
//         $config['upload_path']   = './uploads/best_seller/';
//         $config['allowed_types'] = 'jpg|jpeg|png|webp';
//         $config['encrypt_name']  = TRUE;

//         $this->load->library('upload', $config);

//         if ($this->upload->do_upload('image')) {
//             $uploadData = $this->upload->data();
//             $filename = $uploadData['file_name'];

//             $insert = [
//                 'image' => $filename,
//                 'status' => 1
//             ];

//             $this->db->insert('best_seller', $insert);
//             $this->session->set_flashdata('success', 'Uploaded successfully!');
//         } else {
//             $this->session->set_flashdata('error', $this->upload->display_errors());
//         }
//     }
//     redirect('admin/manage_best_seller');
// }



// FRONTEND: Gallery Page
public function gallery() {
    $projects = $this->common_model->get_all_gallery();

    // attach all images per project
    foreach ($projects as &$p) {
        $p['images'] = $this->common_model->get_project_images($p['id']);
    }

    $data['gallery'] = $projects;

    $this->load->view('home/header');
    $this->load->view('home/gallery', $data);
    $this->load->view('home/footer');
}

// ADMIN: Add Gallery Project
public function add_gallery() {
    $this->load->view('admin/header');
    $this->load->view('admin/sidebar');
    $this->load->view('admin/add_gallery');
    $this->load->view('admin/footer');
}

// ADMIN: Store Gallery Project + Multiple Images
public function store_gallery()
{
    // Load model
    $this->load->model('common_model');

    // Step 1: Insert gallery title
    $gallery_data = [
        'title' => $this->input->post('title'),
        'created_at' => date('Y-m-d H:i:s')
    ];
    $gallery_id = $this->common_model->insert('gallery', $gallery_data);

    // Step 2: Upload and insert multiple images
    if (!empty($_FILES['images']['name'][0])) {
    $filesCount = count($_FILES['images']['name']);
    for ($i = 0; $i < $filesCount; $i++) {
        $_FILES['file']['name']     = $_FILES['images']['name'][$i];
        $_FILES['file']['type']     = $_FILES['images']['type'][$i];
        $_FILES['file']['tmp_name'] = $_FILES['images']['tmp_name'][$i];
        $_FILES['file']['error']    = $_FILES['images']['error'][$i];
        $_FILES['file']['size']     = $_FILES['images']['size'][$i];

        $config['upload_path']   = FCPATH.'uploads/gallery/';
$config['allowed_types'] = 'jpg|jpeg|png|gif|webp';
$config['encrypt_name']  = TRUE;
$this->load->library('upload', $config);
$this->upload->initialize($config);

if ($this->upload->do_upload('file')) {
    $uploadData = $this->upload->data();
    $this->common_model->insert('gallery_images', [
        'gallery_id' => $gallery_id,
        'image'      => $uploadData['file_name']
    ]);
} else {
    echo "Upload failed for file ".$_FILES['images']['name'][$i].": ".$this->upload->display_errors();
    exit;
}

    }
}


    $this->session->set_flashdata('success', 'Gallery created successfully!');
    redirect('home/manage_gallery');
}


// ADMIN: Manage Gallery
public function manage_gallery() {
    $data['gallery'] = $this->common_model->get_all_gallery();
    $this->load->view('admin/header');
    $this->load->view('admin/sidebar');
    $this->load->view('admin/manage_gallery', $data);
    $this->load->view('admin/footer');
}


// ADMIN: Edit Gallery Project
public function edit_gallery($id)
{
    // Get project info
    $project = $this->db->where('id', $id)->get('gallery')->row();
    $images  = $this->common_model->get_project_images($id);

    $data['project'] = $project;
    $data['images']  = $images;

    $this->load->view('admin/header');
    $this->load->view('admin/sidebar');
    $this->load->view('admin/edit_gallery', $data);
    $this->load->view('admin/footer');
}

// ADMIN: Update Gallery Project
public function update_gallery($id)
{
    $title        = $this->input->post('title');
    $company_name = $this->input->post('company_name');

    // Update project info
    $this->common_model->update_data('gallery', 'id', $id, [
        'title'        => $title,
        'company_name' => $company_name,
        'updated_at'   => date('Y-m-d H:i:s')
    ]);

    // Upload new images (if any)
    if (!empty($_FILES['images']['name'][0])) {
        $files = $_FILES;
        $count = count($_FILES['images']['name']);
        
        for ($i = 0; $i < $count; $i++) {
            $_FILES['file']['name']     = $files['images']['name'][$i];
            $_FILES['file']['type']     = $files['images']['type'][$i];
            $_FILES['file']['tmp_name'] = $files['images']['tmp_name'][$i];
            $_FILES['file']['error']    = $files['images']['error'][$i];
            $_FILES['file']['size']     = $files['images']['size'][$i];

            $config['upload_path']   = './uploads/gallery/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['encrypt_name']  = TRUE;

            $this->load->library('upload', $config);
            $this->upload->initialize($config);

            if ($this->upload->do_upload('file')) {
                $uploadData = $this->upload->data();

                $this->common_model->insert('gallery_images', [
                    'gallery_id' => $id,
                    'image'      => $uploadData['file_name']
                ]);
            }
        }
    }

    $this->session->set_flashdata('success', 'Gallery updated successfully!');
    redirect('home/manage_gallery');
}

public function delete_gallery($gallery_id)
{
    // Get all images
    $images = $this->common_model->get_rows('gallery_images', ['gallery_id' => $gallery_id]);

    // Delete each image file
    foreach ($images as $img) {
        $file_path = './uploads/gallery/' . $img['image'];
        if (file_exists($file_path)) {
            unlink($file_path);
        }
    }

    // Delete records
    $this->common_model->delete_data('gallery_images', 'gallery_id', $gallery_id);
    $this->common_model->delete_data('gallery', 'id', $gallery_id);

    $this->session->set_flashdata('success', 'Gallery project deleted!');
    redirect('home/manage_gallery');
}



// // ADMIN: Delete
// public function delete_gallery($id) {
//     $this->common_model->delete_gallery($id);
//     $this->session->set_flashdata('success', 'Gallery project deleted.');
//     redirect('home/manage_gallery');
// }




}

