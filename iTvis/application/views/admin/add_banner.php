    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Banner</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard'); ?>">Home</a></li>
                            <li class="breadcrumb-item"><a href="<?= base_url('Banner/manage'); ?>">Manage Banner</a></li>
                            <li class="breadcrumb-item active">Add Banner</li>
                        </ol>
                    </div>
                </div>
            </div><!-- /.container-fluid -->
        </section>



        <!-- Main content -->
        <div class="card card-warning" style="width: 50%;margin:auto;">
              <div class="card-header">
                <h3 class="card-title">Add Banner</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
            
                  <!-- input states -->
 <!-- ... previous form elements ... -->

<form id="add-banner" 
      method="post" 
      action="<?= base_url('Banner/add'); ?>" 
      enctype="multipart/form-data">

  <div class="card-body">
    <div class="form-group">
      <label for="title">Title</label>
      <input type="text" class="form-control" id="title" placeholder="title" name="title" required>
    </div>

    <!--<div class="form-group">-->
    <!--  <label for="description">Description</label>-->
    <!--  <textarea class="form-control" id="description" name="description" rows="3" placeholder="Enter description" required></textarea>-->
    <!--</div>-->

    <div class="form-group">
      <label for="alt">Alt Tag</label>
      <input type="text" class="form-control" id="alt" placeholder="alt" name="alt">
      <?php if (form_error ('alt') != '') { echo form_error ('alt'); } ?>
    </div>

    <div class="form-group">
      <label for="banner_img">Banner Image</label>
      <div class="input-group">
        <div class="custom-file">
          <input type="file" class="custom-file-input" id="banner_img" name="banner_img" accept="image/*" required>
          <label class="custom-file-label" for="banner_img">Choose file</label>
        </div>
      </div>
    
      <!-- Preview output -->
      <div id="previewContainer" style="margin-top:10px; display:none;">
        <p id="fileName" style="font-weight:600;"></p>
        <img id="previewImage" style="max-width:250px; border:1px solid #ddd; padding:5px; border-radius:5px;">
      </div>
    </div>

    
  </div>

  <div class="card-footer">
    <button type="submit" class="btn btn-primary">Submit</button>
  </div>
</form>
<!-- ... remaining HTML ... -->

              </div>
              <!-- /.card-body -->
            </div>
    </div>
                               
  
  
  
 <script>
document.getElementById("banner_img").addEventListener("change", function(event) {
    const file = event.target.files[0];
    
    if (!file) return;

    // Show file name
    document.getElementById("fileName").innerText = "File: " + file.name;
    document.querySelector(".custom-file-label").innerText = file.name;

    // Image preview
    const reader = new FileReader();
    reader.onload = function(e) {
        document.getElementById("previewImage").src = e.target.result;
        document.getElementById("previewContainer").style.display = "block";
    };
    reader.readAsDataURL(file);
});
</script>
