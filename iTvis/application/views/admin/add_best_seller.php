 <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Best Seller Image</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard'); ?>">Home</a></li>
              <li class="breadcrumb-item"><a href="<?= base_url('home/manage_best_seller'); ?>">Manage Image</a></li>
              <li class="breadcrumb-item active">Add Image</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <div class="card card-warning" style="width: 80%;margin:auto;">
              <div class="card-header" style="background:#f18223">
                <h3 class="card-title">Add Image</h3>
              </div>
              <!-- /.card-header -->
             <div class="card-body">
<form action="<?= base_url('home/save_best_seller'); ?>" method="post" enctype="multipart/form-data">

    <!-- Name field -->
    <div class="form-group">
        <label for="name">Display Name</label>
        <input type="text" name="name" id="name" class="form-control" placeholder="Enter Display Name" required>
    </div>

    <!-- Product dropdown -->
    <div class="form-group">
        <label for="product_id">Select Product</label>
        <select name="product_id" id="product_id" class="form-control" required>
    <option value="">-- Select Product --</option>
    <?php foreach ($products as $product): ?>
        <option value="<?= $product->product_id; ?>">
            <?= htmlspecialchars($product->product_name); ?>
        </option>
    <?php endforeach; ?>
</select>

    </div>

    <!-- Image upload -->
    <div class="form-group">
        <label for="image">Upload Image</label>
        <input type="file" name="image" id="image" class="form-control-file" required>
    </div>

    <!-- Submit button -->
    <button type="submit" class="btn btn-primary">Upload</button>
</form>
</div>

              <!-- /.card-body -->
              
            </div>
    </div>
    <!-- /.content -->
  </div>
 