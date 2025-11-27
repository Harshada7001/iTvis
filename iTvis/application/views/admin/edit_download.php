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
            <li class="breadcrumb-item"><a href="<?= base_url('product/manage_downloads'); ?>">list Download</a></li>
            <li class="breadcrumb-item active">Edit Download</li>
          </ol>
        </div>
      </div>
    </div><!-- /.container-fluid -->
  </section>

<!-- Main content -->
  <div class="card card-warning" style="width: 80%;margin:auto;">
    <div class="card-header" style="background:#f18223">
      <h3 class="card-title">Edit Download</h3>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
    <form method="post" action="<?= base_url('product/update_download/'.$product->id) ?>" enctype="multipart/form-data">

        <div class="mb-3">
            <label>Product Name</label>
            <input type="text" name="product_name" value="<?= $product->product_name ?>" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Category</label>
            <!--<input type="text" name="category" value="<//?= $product->category ?>" class="form-control">-->
             <select id="category" name="category"  value="<?= $product->category ?>"  required style="width:100%; padding:6px;">
                    <option value="first tab">Catalogue</option>
                    <option value="second tab">Price List</option>
                </select>
        </div>

        <div class="mb-3">
            <label>Product Image</label><br>
            <img src="<?= base_url('uploads/'.$product->product_img) ?>" width="100" class="mb-2">
            <input type="hidden" name="old_img" value="<?= $product->product_img ?>">
            <input type="file" name="product_img" class="form-control">
        </div>
        <div class="mb-3">
    <label>Product PDF</label><br>
    <?php if (!empty($product->product_pdf)) { ?>
        <a href="<?= base_url('uploads/'.$product->product_pdf) ?>" target="_blank">Current PDF</a><br>
    <?php } ?>
    <input type="hidden" name="old_pdf" value="<?= $product->product_pdf ?>">
    <input type="file" name="product_pdf" class="form-control" accept="application/pdf">
</div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="<?= base_url('product/manage_downloads') ?>" class="btn btn-secondary">Cancel</a>
    </form>
</div>
<!-- /.card-body -->
</div>
</div>
</div>

</div>
</div>
