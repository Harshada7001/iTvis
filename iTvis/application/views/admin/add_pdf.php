<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Add PDF</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard'); ?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('pdf/manage_pdf'); ?>">Manage PDFs</a></li>
            <li class="breadcrumb-item active">Add PDF</li>
          </ol>
        </div>
      </div>
    </div><!-- /.container-fluid -->
  </section>

  <!-- Main content -->
  <div class="card card-warning" style="width: 80%;margin:auto;">
    <div class="card-header" style="background:#f18223">
      <h3 class="card-title">Add PDF</h3>
    </div>
    <div class="card-body">
            <form action="<?= base_url('pdf/save'); ?>" method="post" enctype="multipart/form-data">

                <div class="form-group">
                    <label>Page Name</label>
                    <input type="text" name="name" class="form-control" placeholder="Enter Page Name" required>
                </div>

                <div class="form-group">
                    <label>Upload PDF</label>
                    <input type="file" name="pdf_file" id="pdf_file" class="form-control" accept="application/pdf" required>
                </div>

                <div class="card-footer" style="display:flex;justify-content:center;">
                    <button type="submit" class="btn btn-primary">Save PDF</button>
                </div>
            </form>    </div>
  </div>
</div>
