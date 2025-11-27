<?php

	class common_model extends CI_Model{
		
		//function for login
	function check_where($username, $password) {
    $this->db->select('user_id, user_name, password');
    $this->db->from('users');  // Ensure you are using the 'users' table, not 'product'
    $this->db->where('email_id', $username);
    $this->db->where('password', $password); // Assuming the password is stored as an MD5 hash
    $query = $this->db->get();

    return $query->row();
}



public function getProductBySubcategory($subcategory_id) {
    $this->db->select('*');
    $this->db->from('product');
    $this->db->where('subcategory_id', $subcategory_id); // Direct comparison if subcategory_id is not comma-separated
    $query = $this->db->get();
    
    if ($query->num_rows() > 0) {
        return $query->result(); // Return product data if available
    } else {
        return array(); // Return an empty array if no products found
    }
}
public function getAllProducts() {
    $this->db->select('*');
    $this->db->from('product');
    // $this->db->where('subcategory_id', $subcategory_id); // Direct comparison if subcategory_id is not comma-separated
    $query = $this->db->get();
    
    if ($query->num_rows() > 0) {
        return $query->result(); // Return product data if available
    } else {
        return array(); // Return an empty array if no products found
    }
}

public function getAllCategories() {
    return $this->db->get('category_table')->result(); // replace `category_table` with your actual table name
}

public function get_all_categories()
{
    return $this->db->get('category')->result();
}

// public function get_products_by_category($category_id)
// {
//     return $this->db->get_where('product', ['category_id' => $category_id])->result();
// }

public function get_category_name($category_id)
{
    $query = $this->db->get_where('category', ['id' => $category_id])->row();
    return $query ? $query->category_name : '';
}


public function get_all_products() {
    return $this->db->get('product')->result();
}

public function get_homepage_products($limit = 5) {
    return $this->db->limit($limit)->get('product')->result();
}

public function get_product_by_id($id) {
    return $this->db->get_where('product', ['product_id' => $id])->row();
}


public function get_product($id)
{
    return $this->db->where('id', $id)->get('product')->row();
}

public function get_product_images($product_id)
{
    return $this->db->where('product_id', $product_id)->get('product_images')->result();
}


public function get_subcategories_by_category($category_id) {
    return $this->db->get_where('subcategories', ['category_id' => $category_id])->result();
}
public function get_all($table) {
    $query = $this->db->get($table);
    return $query->result();
}


public function get_products_by_category($category) {
    $this->db->where('category', $category);
    $query = $this->db->get('download');
    return $query->result();
}

		
// 	public function getSubcategoryName($subcategory_id) {
       
//         $query = $this->db->select('subcategory_name')
//                           ->where('id', $subcategory_id)
//                           ->get('subcategory');
                          
        
//         if ($query->num_rows() == 1) {
//             $row = $query->row();
//             return $row->subcategory_name; 
//         } else {
//             return ""; 
//         }
//         }
        	public function getSubcategories($category_id)
{
    $this->db->where('category_id', $category_id);
    $query = $this->db->get('subcategory');
    return $query->result();
}
	

public function getRelatedProducts($productId) {
    $this->db->select('fp2.*');
    $this->db->from('product fp');
    $this->db->join('product fp2', 'fp.category_id = fp2.category_id AND fp.product_id != fp2.product_id');
    $this->db->where('fp.product_id', $productId);
    $this->db->group_by('fp2.product_id'); 
    $this->db->limit(5);
    $query = $this->db->get();

    return $query->result_array();
}


public function get_rows($table, $where = [])
{
    if (!empty($where)) {
        $this->db->where($where);
    }
    $query = $this->db->get($table);
    return $query->result_array();
}

 public function insert_interest($data) {
        return $this->db->insert('intrest', $data);
    }

public function get_user_by_user_id($user_id) {
    $this->db->select('customer.*, users.username');
    $this->db->from('customer');
    $this->db->join('users', 'customer.cust_id = users.id');
    $this->db->where('customer.cust_id', $user_id);
    $query = $this->db->get();
    return $query->result();
}

    public function get_user()
{
    // Load the database library
    $this->load->database();

    // Perform the query
    $this->db->select('customer.*, users.*');
    $this->db->from('customer');
    $this->db->join('users', 'customer.mail = users.email');
    $query = $this->db->get();

    // Check if the query returned any results
    if ($query->num_rows() > 0) {
        return $query->result(); // Return the result as an array of objects
    } else {
        return false; // No results found
    }
}

 public function check_login($email, $password) {
        // Hash the password if stored in the database in a hashed format
        $this->db->where('email', $email);
        $this->db->where('password', $password); // Assuming passwords are stored using md5 hash
        $query = $this->db->get('admin');
        
        if ($query->num_rows() == 1) {
            return $query->row();
        } else {
            return false;
        }
    }
		
		 public function login($email, $password) {
        // Make sure the query is correct
        $this->db->where('email', $email);
        $this->db->where('password', $password);
        $query = $this->db->get('users'); // Assuming your table name is 'users'

        return $query; // Return the query result
    }
		
	public function insert($table, $data) {
    $this->db->insert($table, $data);
    return $this->db->insert_id();
}


public function getAll($table, $orderBy = '', $order = 'ASC') {
    if (!empty($orderBy)) {
        $this->db->order_by($orderBy, $order);
    }
    return $this->db->get($table)->result();
}


public function delete($table, $where) {
    return $this->db->delete($table, $where);
}


public function getWhere($table, $where) {
    return $this->db->get_where($table, $where)->result();
}

public function getRow($table, $where) {
    return $this->db->get_where($table, $where)->row();
}

// public function update($table, $data, $where) {
//     return $this->db->update($table, $data, $where);
// }

public function update($table, $data, $where_field, $where_value) {
    $this->db->where($where_field, $where_value);
    return $this->db->update($table, $data);
}
	
		
		//function for insert
		
	function insert_data($tabelName, $dataArray){
    $this->db->insert($tabelName, $dataArray);
    echo $this->db->last_query(); // Debug: Outputs the executed query
    return $this->db->affected_rows(); // Return success/failure status
}

		
		//function for delete
		
		function delete_data($tabelName,  $id, $idValue){
			
			return $this->db->where($id, $idValue)->delete($tabelName);
		}
		
		//function for update
		
	function update_data($tableName, $id, $idValue, $dataArray) {
    // Check if 'allow_boq' exists in the data array and remove it if necessary
    if (array_key_exists('allow_boq', $dataArray)) {
        unset($dataArray['allow_boq']);
    }

    // Proceed with the update query
    return $this->db->where($id, $idValue)->update($tableName, $dataArray);
}

public function email_exists($email) {
    $this->db->where('email', $email);
    $query = $this->db->get('users');
    return $query->num_rows() > 0;
}



    public function get_contactpage() {
        
        $query = $this->db->get('contact');
        return $query->result_array();
    }
   public function get_cat() {
    if ($this->db->table_exists('category')) {
        return $this->db->get('category')->result();
    } else {
        log_message('error', 'category table does not exist');
        return [];
    }
}

public function getProductByCategory($category_id) {
    $this->db->where('category_id', $category_id);
    $query = $this->db->get('product'); // replace 'products' with your table name
    return $query->result();
}		
    public function getSubcategory() {
        return $this->db->get('subcategory')->result_array();
        }
        
	  public function AllgetSubcategory() {
        return $this->db->get('subcategory')->result_array();
        
        }
        
        
      public function get_user_by_email1($email) {
        return $this->db->get_where('users', ['email' => $email])->row();
    }

   
    public function update_password($user_id, $password) {
        $this->db->where('id', $user_id);
        $this->db->update('users', ['password' => password_hash($password, PASSWORD_DEFAULT)]);
    }
    
    

    public function update_product($cust_id, $data) {
        $this->db->where('cust_id', $cust_id);
        return $this->db->update('customer', $data);
    }
    
// public function update($table, $data, $where) {
//         $this->db->where($where);
//         return $this->db->update($table, $data);
//     }



    public function get_by_id($table, $id) {
        $this->db->where('cust_id', $id);
        $query = $this->db->get($table);
        return $query->row();
    }
    public function get_by_field($table, $field, $id) {
    $this->db->where($field, $id);
    $query = $this->db->get($table);
    return $query->row(); // single record
}


public function insert_logo($data) {
        return $this->db->insert('logos', $data);
    }

    public function get_all_logos() {
        return $this->db->order_by('id', 'DESC')->get('logos')->result();
    }


    public function delete_logo($id) {
        $logo = $this->db->get_where('logos', ['id' => $id])->row();
        if ($logo && file_exists('./uploads/logos/' . $logo->image)) {
            unlink('./uploads/logos/' . $logo->image);
        }
        return $this->db->delete('logos', ['id' => $id]);
    }
   
public function getBestSellerImages() {
    $this->db->select('bsi.*, p.product_id, p.product_name, p.product_img, p.product_pdf,p.product_img_link, p.subcategory_id');
    $this->db->from('best_seller_images bsi');
    $this->db->join('product p', 'p.product_id = bsi.product_id', 'left');
    $this->db->order_by('bsi.id', 'DESC');
    return $this->db->get()->result();
}


public function insertBestSellerImage($data) {
    return $this->db->insert('best_seller_images', $data);
}

// public function deleteBestSellerImage($id) {
//     return $this->db->delete('best_seller_images', array('id' => $id));
// }

public function getAllBestSellers() {
    return $this->db->order_by('id', 'DESC')->get('best_seller_images')->result();
}

public function deleteBestSeller($id) {
    $this->db->where('id', $id);
    return $this->db->delete('best_seller_images');
}
// Get all projects with their first image
public function get_all_gallery() {
    $this->db->select('g.id, g.title,g.company_name, g.created_at, gi.image');
    $this->db->from('gallery g');
    $this->db->join('gallery_images gi', 'gi.gallery_id = g.id', 'left');
    $this->db->group_by('g.id'); // only first image per project
    $this->db->order_by('g.created_at', 'DESC');
    return $this->db->get()->result_array();
}

// Get all images for a specific project
public function get_project_images($gallery_id) {
    return $this->db->where('gallery_id', $gallery_id)->get('gallery_images')->result_array();
}


// Insert project
public function insert_gallery($data) {
    $this->db->insert('gallery', $data);
    return $this->db->insert_id();
}

// Insert project image
public function insert_gallery_image($data) {
    return $this->db->insert('gallery_images', $data);
}

// Delete project
public function delete_gallery($gallery_id) {
    $this->db->delete('gallery', ['id' => $gallery_id]);
    $this->db->delete('gallery_images', ['gallery_id' => $gallery_id]);
}



}

?>