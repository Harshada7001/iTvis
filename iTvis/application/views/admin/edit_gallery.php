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
              <li class="breadcrumb-item active">Edit Gallery</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>


<div class="card card-warning" style="width: 80%;margin:auto;">
    <div class="card-header" style="background:#f18223">
        <h3>Edit Gallery Project</h3>
    </div>
    <div class="card-body">
        <?php if (!empty($this->session->flashdata('success'))) : ?>
            <div class="alert alert-success"><?= $this->session->flashdata('success'); ?></div>
        <?php endif; ?>

        <form action="<?= base_url('home/update_gallery/' . $project->id); ?>" method="post" enctype="multipart/form-data">
            
            <label>Project Title</label>
            <input type="text" name="title" value="<?= htmlspecialchars($project->title); ?>" class="form-control" required>

            <label>Company Name</label>
            <input type="text" name="company_name" value="<?= htmlspecialchars($project->company_name); ?>" class="form-control" required>

            <label>Upload New Images (Multiple)</label>
            <input type="file" name="images[]" multiple class="form-control">

            <button type="submit" class="btn btn-success mt-3">Update</button>
        </form>

        <hr>

        <h4>Existing Images</h4>
        <div class="row">
            <?php if (!empty($images)) : ?>
                <?php foreach ($images as $img) : ?>
                    <div class="col-md-3 text-center mb-3">
                        <img src="<?= base_url('uploads/gallery/' . $img['image']); ?>" class="img-thumbnail" width="150">
                        <br>
                        <a href="<?= base_url('home/delete_gallery_image/' . $img['id']); ?>" 
                           onclick="return confirm('Delete this image?')" 
                           class="btn btn-danger btn-sm mt-2">Delete</a>
                    </div>
                <?php endforeach; ?>
            <?php else : ?>
                <p>No images uploaded yet.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
</div>