<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Partner's Logo</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard'); ?>">Home</a></li>
              <li class="breadcrumb-item"><a href="<?= base_url('admin/manage_logo'); ?>">Manage Logo</a></li>
              <li class="breadcrumb-item active">Manage Logo</li>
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
                   <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                  <tr>
                    <th>Id</th>
                    <th>Logo Image</th> 
					<th>Action</th>
					</tr>
                  </thead>
                  <tbody>
    <?php foreach ($logos as $index => $logo): ?>
    <tr>
         <th scope="row"><?= $index + 1; ?></th>
        <td><img src="<?= base_url('uploads/logos/' . $logo->image); ?>" height="40"></td>
        <td>
            <a href="<?= base_url('home/delete_logo/' . $logo->id); ?>" onclick="return confirm('Delete this logo?')">Delete</a>
        </td>
    </tr>
<?php endforeach; ?>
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