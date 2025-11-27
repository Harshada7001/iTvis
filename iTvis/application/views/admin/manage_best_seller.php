<!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Images</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
               <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard'); ?>">Home</a></li>
              <li class="breadcrumb-item"><a href="<?= base_url('home/add_best_seller'); ?>">Add Images</a></li>
              <li class="breadcrumb-item active">Manage Images</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>


 <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
           
            <div class="card">
              <div class="card-header">
    <h3 class="card-title">Manage Best Seller</h3>
</div>

    <?php if (!empty($this->session->flashdata('success'))): ?>
        <div class="alert alert-success"><?= $this->session->flashdata('success'); ?></div>
    <?php endif; ?>
<div class="card-body">
<table id="example1" class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Image</th>
            <th>Name</th>
            <th>Linked Product</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($best_seller)) : ?>
            <?php foreach ($best_seller as $row): ?>
                <tr>
                    <td><?= $row->id; ?></td>
                    <td>
                        <img src="<?= base_url('uploads/bestseller/' . $row->image); ?>" width="100" class="img-thumbnail">
                    </td>
                    <td><?= htmlspecialchars($row->name); ?></td>

                    <td>
                        <?php 
                            $product = $this->db
                                ->select('product_name') // 👈 change this if your actual column name is different
                                ->where('product_id', $row->product_id)
                                ->get('product')
                                ->row();
                    
                            echo !empty($product) 
                                ? htmlspecialchars($product->product_name) 
                                : '<span class="text-muted">Not Linked</span>';
                        ?>
                    </td>

                    <td>
                        <a href="<?= base_url('home/edit_best_seller/'.$row->id); ?>" class="btn btn-sm btn-primary">Edit</a>
                        <a href="<?= site_url('home/delete_best_seller/' . $row->id); ?>" 
                           onclick="return confirm('Are you sure you want to delete this item?');" 
                           class="btn btn-sm btn-danger">
                            Delete
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else : ?>
            <tr>
                <td colspan="5" class="text-center">No data available.</td>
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