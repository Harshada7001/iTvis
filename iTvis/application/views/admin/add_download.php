 <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Category</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard'); ?>">Home</a></li>
              <li class="breadcrumb-item"><a href="<?= base_url('product/manage_downloads'); ?>">Manage Download</a></li>
              <li class="breadcrumb-item active">Add Category</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

<div class="card card-warning" style="width: 80%;margin:auto;">
              <div class="card-header" style="background:#f18223">
            <h3 class="card-title">Add Product</h3>
        </div>
        <div class="card-body">
            
            <form method="post" enctype="multipart/form-data" style="width:100%; margin:auto;">
                <table border="0" cellpadding="10" cellspacing="0" style="width:100%; border-collapse: collapse;">
                    
                    <tr>
                        <td style="width:150px;"><label for="product_name">Product Name</label></td>
                        <td><input type="text" id="product_name" name="product_name" required style="width:100%; padding:6px;"></td>
                    </tr>

                    <!--<tr>
                        <td><label for="product_description">Description</label></td>
                        <td><textarea id="product_description" name="product_description" rows="4" style="width:100%; padding:6px;"></textarea></td>
                    </tr>-->

                    <tr>
                        <td><label for="category">Category</label></td>
                        <td>
                            <select id="category" name="category" required style="width:100%; padding:6px;">
                                <option value="first tab">Catalogue</option>
                                <option value="second tab">Price List</option>
                            </select>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="product_img">Image</label></td>
                        <td><input type="file" id="product_img" name="product_img" style="width:100%;"></td>
                    </tr>
                    <tr>
    <td><label for="product_pdf">Upload PDF</label></td>
    <td><input type="file" id="product_pdf" name="product_pdf" accept="application/pdf" style="width:100%;"></td>
</tr>


                    <tr>
                        <td></td>
                        <td>
                            <button type="submit" style="padding:8px 20px; background:#007bff; color:#fff; border:none; border-radius:4px; cursor:pointer;">
                                Save
                            </button>
                        </td>
                    </tr>

                </table>
            </form>

        </div>
    </div>
</div>

