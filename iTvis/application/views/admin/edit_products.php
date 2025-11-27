     <link rel="stylesheet" href="path/to/your/css/bootstrap.min.css">

 <style>
        .hidden {
            display: none;
        }
    </style>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Edit Product</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard'); ?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('product/manage'); ?>">list Product</a></li>
            <li class="breadcrumb-item active">Edit product</li>
          </ol>
        </div>
      </div>
    </div><!-- /.container-fluid -->
  </section>

  <!-- Main content -->
  <div class="card card-warning" style="width: 80%;margin:auto;">
    <div class="card-header" style="background:#f18223">
      <h3 class="card-title">Edit Product</h3>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
      
	 <!--<//?php foreach($product as $value){ ?>-->
  <form id="add-product" method="post" enctype="multipart/form-data">
  <div class="row">
    <div class="col-sm-8">
      <div class="form-group">
        <label>Product Name</label>
        <input type="text" class="form-control" name="product_name" id="product_name" value="<?= $product->product_name; ?>" placeholder="Enter ...">
      </div>
    </div></div>
<div class="row">
    <div class="col-sm-6">
      <div class="form-group">
        <label>Select Category Name</label>
        <div>
          <?php
          $selected_ids_string = $product->category_id;
          $s = explode(',', $selected_ids_string);
          foreach ($categories as $category) {
          ?>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="category_id[]" value="<?= $category->id; ?>" id="category<?= $category->id; ?>" <?php if (in_array($category->id, $s)) echo 'checked'; ?>>
              <label class="form-check-label" for="category<?= $category->id; ?>">
                <?= $category->category_name; ?>
              </label>
            </div>
          <?php } ?>
        </div>
      </div>
    </div>
      <!-- Subcategory Dropdown -->
 <div class="col-sm-6">
  <div class="form-group">
    <label>Select Subcategory</label>
    <div>
    <?php
$selected_sub_ids = explode(',', $product->subcategory_id);
foreach ($subcategories as $subcategory) {
?>
  <div class="form-check">
    <input class="form-check-input" type="checkbox" name="subcategory_id[]" 
           value="<?= $subcategory->id; ?>" 
           id="subcat<?= $subcategory->id; ?>" 
           <?= in_array((string)$subcategory->id, $selected_sub_ids) ? 'checked' : ''; ?>>
    <label class="form-check-label" for="subcat<?= $subcategory->id; ?>">
      <?= $subcategory->subcategory_name; ?>
    </label>
  </div>
<?php } ?>


    </div>
  </div>
</div>
</div>

  <div class="row mt-3">
    <div class="col-sm-6">
      <div class="form-group" style="display:grid;">
        <label><b>Description</b></label>
        <textarea id="summernote" name="product_description"><?= $product->product_description ?></textarea>
      </div>
    </div>

    <div class="col-sm-6">
     <div class="form-group" style="display:grid;">
      <label><b>Upload PDF</b></label>
      <input type="file" name="product_pdf" accept="application/pdf" class="form-control">
    
      <?php if (!empty($product->product_pdf)) { ?>
        <small class="mt-2">
          Current PDF: 
          <a href="<?= base_url('uploads/pdf/' . $product->product_pdf); ?>" target="_blank">
            View PDF
          </a>
        </small>
      <?php } ?>
    </div>

</div>

    <div class="col-sm-6">
    <div class="form-group" style="display:grid;">
        <label><b>Product Image Link</b></label>
        <input 
            type="url" 
            name="product_img_link" 
            class="form-control" 
            placeholder="https://example.com/product-link"
            value="<?= !empty($product->product_img_link) ? $product->product_img_link : ''; ?>"
        >

        <?php if (!empty($product->product_img_link)) { ?>
            <small class="mt-2">
                Current Link: 
                <a href="<?= $product->product_img_link; ?>" target="_blank">
                    View Link
                </a>
            </small>
        <?php } ?>
    </div>
</div>

  </div>

  <div class="row mt-3">
    <div class="col-sm-6">
      <div class="form-group text-center">
        <label for="product_img">Image</label>
        <input type="hidden" name="product_img" value="<?= $product->product_img; ?>">
        <input class="form-control" type="file" id="product_img" name="product_img">
        <?php if ($product->product_img): ?>
          <img src="<?= base_url('uploads/' . $product->product_img); ?>" alt="image" style="max-width: 100px; margin-top: 15px;">
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="card-footer mt-4 d-flex justify-content-center">
    <button type="submit" onclick="add_product()" class="btn btn-primary">Submit</button>
  </div>
</form>

 <//?php } ?>

</div>
<!-- /.card-body -->
</div>
</div>
</div>

</div>
</div>
<script>
  document.querySelector('#selector').addEventListener("focus", () => {

    document.querySelector('#dropdownbox').setAttribute("style", "");
  });

  function onclickdropitem(id) {
    console.log(id);
    document.querySelector('#selector').value = document.querySelector("#" + id + " p").innerHTML;

    document.querySelector('#dropdownbox').setAttribute("style", "display:none");
  }
</script>
<script>
    document.getElementById('categorySelect').addEventListener('change', function () {
        var categoryId = this.value;
        var subcategorySelect = document.getElementById('subcategorySelect');

        // Clear previous options
        subcategorySelect.innerHTML = '<option value="">Choose...</option>';

        // Filter subcategories based on selected category
        <?php foreach ($subcategories as $subcategory) { ?>
            if (<?= $subcategory->category_id; ?> == categoryId) {
                var option = document.createElement('option');
                option.value = '<?= $subcategory->id; ?>';
                option.textContent = '<?= $subcategory->subcategory_name; ?>';
                subcategorySelect.appendChild(option);
            }
        <?php } ?>
    });
</script>
<!--<script>-->
<!--    function toggleBoqFields() {-->
        // var checkbox = document.getElementById('allow_boq');
        // var boqFields = document.getElementById('boq-fields');
<!--        if (checkbox.checked) {-->
<!--            boqFields.classList.remove('hidden');-->
<!--        } else {-->
<!--            boqFields.classList.add('hidden');-->
<!--        }-->
<!--    }-->
<!--</script>-->
