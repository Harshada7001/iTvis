 
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Tables</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
               <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard'); ?>">Home</a></li>
              <li class="breadcrumb-item"><a href="<?= base_url('banner/add'); ?>">Add Banner</a></li>
              <li class="breadcrumb-item active">manage Banners</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
<section class="content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-12">

        <div class="card card-primary">
          <div class="card-header">
            <h3 class="card-title">Manage Banners</h3>
          </div>

          <div class="card-body">

            <?php if ($this->session->flashdata('success')): ?>
              <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= $this->session->flashdata('success'); ?>
                <button type="button" class="close" data-dismiss="alert">&times;</button>
              </div>
            <?php endif; ?>

            <table id="example1" class="table table-bordered table-striped">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Title</th>
                  <th>Alt Text</th>
                  <!--<th>Description</th>-->
                  <th>Image</th>
                  <th>Added Date</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php $i = 1; foreach ($banner as $value): ?>
                  <tr>
                    <td><?= $i++; ?></td>
                    <td><?= $value->title; ?></td>
                    <td><?= $value->alt; ?></td>
                    <!--<td><?//= $value->description ?? '-'; ?></td>-->
                    <td>
                      <?php if (!empty($value->banner_img)): ?>
                        <img src="<?= base_url('uploads/banner/' . $value->banner_img); ?>" width="100" height="100" alt="<?= $value->alt; ?>">
                      <?php else: ?>
                        No image
                      <?php endif; ?>
                    </td>
                    <td><?= $value->added_date; ?></td>
                    <td>
                      <a href="<?= base_url('Banner/edit_banner/' . $value->id); ?>" class="btn btn-sm btn-info">Edit</a>
                      <a href="<?= base_url('Banner/delete_banner/' . $value->id); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this banner?');">Delete</a>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>

          </div>
        </div>

      </div>
    </div>
  </div>
</section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->