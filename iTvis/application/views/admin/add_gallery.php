<!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Gallery</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard'); ?>">Home</a></li>
              <li class="breadcrumb-item"><a href="<?= base_url('home/manage_gallery'); ?>">Manage gallery</a></li>
              <li class="breadcrumb-item active">Add Images</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>
    
    
    <div class="card card-warning" style="width: 80%;margin:auto;">
              <div class="card-header" style="background:#f18223">
     <h3>Add New Gallery Image</h3>
     </div>
     <div class="card-body">
    <?php if(!empty($error)) echo $error; ?>
    
<form action="<?= base_url('home/store_gallery'); ?>" method="post" enctype="multipart/form-data">
    <label>Project Title</label>
    <input type="text" name="title" required>

    <!--<label>Company Name</label>-->
    <!--<input type="text" name="company_name" required>-->

    <label>Upload Images (Multiple)</label>
    <input type="file" name="images[]" multiple required>

    <button type="submit">Save</button>
</form>


    </div>
    </div>
</div>