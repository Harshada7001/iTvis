<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Manage PDFs</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard'); ?>">Home</a></li>
            <li class="breadcrumb-item active">Manage PDFs</li>
          </ol>
        </div>
      </div>
    </div><!-- /.container-fluid -->
  </section>

  <!-- Main content -->
  <div class="card card-warning" style="width: 90%; margin:auto;">
    <div class="card-header" style="background:#f18223">
      <h3 class="card-title">All PDFs</h3>
    </div>
    <div class="card-body">
      <table class="table table-bordered table-striped">
        <thead>
          <tr>
            <th>ID</th>
            <th>Page Name</th>
            <th>PDF File</th>
            <th>Action</th>
          </tr>
        </thead>
         <tbody>
                        <?php if(!empty($pdfs)) { $i=1; foreach($pdfs as $pdf) { ?>
                        <tr>
                            <td><?= $i++; ?></td>
                            <td><?= $pdf['page_name']; ?></td>
                            <td>
                                <?php if(!empty($pdf['pdf_file'])) { ?>
                                    <a href="<?= $pdf['pdf_file']; ?>" target="_blank">View PDF</a>
                                <?php } else { ?>
                                    <span style="color:red;">No PDF</span>
                                <?php } ?>
                            </td>
                            <td>
                                <a href="<?= base_url('pdf/delete/'.$pdf['id']); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this PDF?');">Delete</a>
                            </td>
                        </tr>
                        <?php } } else { ?>
                        <tr><td colspan="4" class="text-center">No PDFs found</td></tr>
                        <?php } ?>
                    </tbody>
      </table>
    </div>
  </div>
</div>
