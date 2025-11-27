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
              <li class="breadcrumb-item"><a href="<?= base_url('home/add_gallery'); ?>">Add Images</a></li>
              <li class="breadcrumb-item active">Manage Images</li>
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
        <h3>Gallery Images</h3>
    </div>
    <!--<a href="<?//= base_url('home/add_gallery'); ?>">Add New</a>-->
    <div class="card-body">
        <table id="example1" class="table table-bordered table-striped">
            <tr>
                <th>ID</th>
                <th>Title</th>
                <!--<th>Company Name</th>-->
                <th>Image</th>
                <th>Action</th>
            </tr>
            <?php foreach($gallery as $row): ?>
            <tr>
                <td><?= $row['id']; ?></td>
                <td><?= $row['title']; ?></td>
                <!--<td><?//= $row['company_name']; ?></td> -->
                <td>
<?php 
$images = $this->common_model->get_project_images($row['id']);
if (!empty($images)) {
    echo '<img src="'.base_url('uploads/gallery/'.$images[0]['image']).'" width="120">';
} else {
    echo 'No Image';
}
?>
</td>


                <td>
                    <a href="<?= base_url('home/edit_gallery/'.$row['id']); ?>" class="btn btn-danger">Edit</a>
                
<a href="<?= base_url('home/delete_gallery/'.$row['id']); ?>" class="btn btn-danger" onclick="return confirm('Delete this gallery and all images?')">Delete</a>
                   
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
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