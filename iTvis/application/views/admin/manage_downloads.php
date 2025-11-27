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
              <li class="breadcrumb-item"><a href="<?= base_url('product/add_download'); ?>">Add downloads</a></li>
              <li class="breadcrumb-item active">Manage Download</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

<section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
           
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Manage Download</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Category</th>
                <th>Image</th>
                 <th>PDF</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if(!empty($products)): ?>
                <?php $i=1; foreach ($products as $p): ?>
                    <tr>
                        <td class="text-center"><?= $i++; ?></td>
                        <td><?= $p->product_name ?></td>
                        <td><?= ucfirst($p->category) ?></td>
                        <td class="text-center">
                            <img src="<?= base_url('uploads/'.$p->product_img) ?>" width="80" height="60" style="object-fit:cover;">
                        </td>
                          <td class="text-center">
                <?php if(!empty($p->product_pdf)): ?>
                    <a href="<?= base_url('uploads/'.$p->product_pdf) ?>" target="_blank" class="btn btn-sm btn-primary">View</a>
                    <a href="<?= base_url('uploads/'.$p->product_pdf) ?>" download class="btn btn-sm btn-success">Download</a>
                <?php else: ?>
                    <span class="text-muted">No PDF</span>
                <?php endif; ?>
            </td>
                        <td class="text-center">
                            <a href="<?= base_url('product/edit_download/'.$p->id) ?>" class="btn btn-sm btn-primary">Edit</a>
                            <a href="<?= base_url('product/delete_download/'.$p->id) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this product?')">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="text-center">No products found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </div>
      <!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->