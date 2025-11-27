     <link rel="stylesheet" href="path/to/your/css/bootstrap.min.css">

 <style>
        .hidden {
            display: none;
        }
    </style>
   <?php if ($this->session->flashdata('error')): ?>
  <div class="alert alert-danger">
    <?= $this->session->flashdata('error'); ?>
  </div>
<?php endif; ?>


<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Products</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard'); ?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('product/manage'); ?>">list Product</a></li>
            <li class="breadcrumb-item active">Add product</li>
          </ol>
        </div>
      </div>
    </div><!-- /.container-fluid -->
  </section>

  <!-- Main content -->
  <div class="card card-warning" style="width: 80%;margin:auto;">
    <div class="card-header" style="background:#f18223">
      <h3 class="card-title">Add Product</h3>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
     <form id="add-product" method="post" enctype="multipart/form-data" >
        <div class="row">
          <div class="col-sm-6">
            <!-- text input -->
            <div class="form-group">
              <label>Product Name</label>
              <input type="text" class="form-control" name="product_name" id="product_name" placeholder="Enter ..." required>
            </div>
          </div>

<div class="row">
    <div class="col-md-6">
<select class="form-control" name="category_id" id="category_id" required>
    <option value="">-- Select Category --</option>
    <?php foreach ($categories as $category): ?>
        <option value="<?= $category->id ?>"><?= $category->category_name ?></option>
    <?php endforeach; ?>
</select>
</div>
<div class="col-md-6">
<!-- Subcategory -->
<div id="subcategory_group">
    <select class="form-control" name="subcategory_id" id="subcategory_id">
        <option value="">-- Select Subcategory --</option>
        <?php foreach ($subcategories as $subcategory): ?>
            <option value="<?= $subcategory->id ?>"><?= $subcategory->subcategory_name ?></option>
        <?php endforeach; ?>
    </select>
</div>
</div>
</div>
        </div>
        <div class="row">
              </div>
        <div class="row">
          <div class="col-sm-6">
            <!-- textarea -->
            <div class="form-group">
              <!-- <label>Description</label> -->
              <div class="row">
                <div class="col-md-12">
                  <div class="card card-outline card-info">
                    <div class="card-header" name="product_description">
                      <h3 class="card-title">
                        <b>Description</b>
                      </h3>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                      <textarea id="product_description" name="product_description" style="width:212px;border: 1px solid black;}">
              </textarea>
                    </div>

                  </div>
                </div>
                <!-- /.col-->
              </div>
            </div>
          </div>
          <div class="col-sm-6">
          <div class="form-group">
            <div class="col-md-12">
              <div class="card card-outline card-info">
                <div class="card-header">
                  <h3 class="card-title">
                    <b>Upload PDF</b>
                  </h3>
                </div>
                <!-- /.card-header -->
                <div class="card-body">
                  <input type="file" name="product_pdf" accept="application/pdf" class="form-control">
                  <small class="text-muted">Only PDF files are allowed.</small>
                </div>
              </div>
            </div>
          </div>
        </div>
        </div>
        </div>
        <div class="row" class="label">
          <div class="col-md-6">

            <div class="form-group">
            <label for="product_img" class="form-label" style="display: flex;
    margin: auto;
    justify-content: center;">Image</label>
            <input class="form-control" type="file" id="product_img" name="product_img" required>
            </div>
          </div>
          
         <div class="col-md-6">
    <div class="form-group">
      <label for="product_img_link" class="form-label">Product Image Link</label>
      <input type="url" class="form-control" id="product_img_link" name="product_img_link" placeholder="https://example.com/product-link">
    </div>
  </div>
  </div>
		         
</div>
		
        <!-- input states -->
  <div class="card-footer" style="justify-content:center;display:flex;">
                  <button type="submit" onclick="add_product()" class="btn btn-primary">Submit</button>
                </div>



    </div>
  
      </form>


</div>
<!-- /.card-body -->


<!--<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>-->
<!--<script>-->
<!--$(document).ready(function(){-->
<!--    $('#category_id').change(function(){-->
<!--        var category_id = $(this).val();-->

<!--        if(category_id != ''){-->
<!--            $.ajax({-->
                <!--url: "<?//= base_url('admin/get_subcategories') ?>", // or your correct controller path-->
<!--                method: "POST",-->
<!--                data: {category_id: category_id},-->
<!--                success: function(data){-->
<!--                    $('#subcategory_id').html(data);-->
<!--                },-->
<!--                error: function(xhr){-->
<!--                    console.error("AJAX Error:", xhr.responseText);-->
<!--                }-->
<!--            });-->
<!--        } else {-->
<!--            $('#subcategory_id').html('<option value="">-- Select Subcategory --</option>');-->
<!--        }-->
<!--    });-->
<!--});-->
<!--</script>-->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){
    $('#category_id').on('change', function(){
        var categoryID = $(this).val();
        if(categoryID){
            $.ajax({
                type: 'POST',
                url: '<?= base_url("admin/get_subcategories") ?>',
                data: {category_id: categoryID},
                success: function(html){
                    $('#subcategory_id').html(html);
                }
            });
        } else {
            $('#subcategory_id').html('<option value="">-- Select Subcategory --</option>');
        }
        
    });
});
</script>



