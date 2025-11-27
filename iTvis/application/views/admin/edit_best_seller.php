<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Edit Best Seller</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard'); ?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('home/manage_best_seller'); ?>">list Best Seller</a></li>
            <li class="breadcrumb-item active">Edit Best Seller</li>
          </ol>
        </div>
      </div>
    </div><!-- /.container-fluid -->
  </section>


<div class="card card-warning" style="width: 80%;margin:auto;">
    <div class="card-header" style="background:#f18223">
        <h3 class="card-title">Edit Best Seller</h3>
    </div>
    <div class="card-body">
<form method="post" action="<?= base_url('home/update_best_seller/'.$best_seller->id); ?>" enctype="multipart/form-data">

    <!-- Name -->
    <div class="form-group">
        <label for="name">Display Name</label>
        <input type="text" 
               class="form-control" 
               id="name" 
               name="name" 
               value="<?= htmlspecialchars($best_seller->name); ?>" 
               placeholder="Enter Display Name" required>
    </div>

    <!-- Product dropdown -->
    <div class="form-group">
        <label for="product_id">Select Product</label>
        <select name="product_id" id="product_id" class="form-control" required>
    <option value="">-- Select Product --</option>
    <?php foreach ($products as $product): ?>
        <option value="<?= $product->product_id; ?>" <?= ($best_seller->product_id == $product->product_id) ? 'selected' : ''; ?>>
            <?= htmlspecialchars($product->product_name); ?>
        </option>
    <?php endforeach; ?>
</select>
    </div>

    <!-- Image -->
    <div class="form-group">
        <label for="image">Upload Image</label>
        <input type="hidden" name="old_image" value="<?= $best_seller->image; ?>">
        <input type="file" class="form-control" id="image" name="image">
        <?php if (!empty($best_seller->image)): ?>
            <div class="mt-2">
                <img src="<?= base_url('uploads/bestseller/'.$best_seller->image); ?>" 
                     alt="Current Image" 
                     style="max-width:120px;">
            </div>
        <?php endif; ?>
    </div>

    <!-- Buttons -->
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="<?= base_url('home/manage_best_seller'); ?>" class="btn btn-secondary">Cancel</a>
</form>
    </div>
</div>
</div>