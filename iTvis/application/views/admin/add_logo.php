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
              <li class="breadcrumb-item"><a href="<?= base_url('home/manage_logos'); ?>">Manage Logo</a></li>
              <li class="breadcrumb-item active">Add Logo</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <div class="card card-warning" style="width: 80%;margin:auto;">
              <div class="card-header" style="background:#f18223">
                <h3 class="card-title">Add Logo</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <form method="post" enctype="multipart/form-data" action="<?= base_url('home/save_logo'); ?>">

                  <div class="row">
                    <div class="col-sm-6">
                      <!-- text input -->
                      <div class="form-group">
                         <label>Select Logo Image:</label>
                          <input type="file" name="logo" required>
                      </div>
                    </div>
                       <!--<button type="submit">Upload</button>-->
                  </div>
                  
                
                <div class="card-footer" style="display:flex;justify-content:center;">
                  <button type="submit"class="btn btn-primary">Submit</button>
                </div>
                </form>
              </div>
              <!-- /.card-body -->
            </div>
    </div>
    <!-- /.content -->
  </div>
 