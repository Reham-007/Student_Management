<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <title>Student CRUD</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <link rel="stylesheet" href="/crud-project/css/style.css">
</head>

<body>

  <nav class="navbar navbar-dark bg-primary">
    <div class="container-fluid">
      <!-- <span class="navbar-brand mb-0 h1">Student Management</span> -->
       <h2 class="navbar-brand mb-0">Student Management</h2>
      
      <button id="trash-bttn" class="btn btn-warning">
        <i class=""></i> Trash Student
      </button>
      <button id="addnew-bttn" class="btn btn-success">
        <i class="bi bi-plus-circle"></i> Add new Student
      </button>
    </div>
  </nav>




  <main class="container-fluid mt-4">
    <div id="studentTable" class="table-info"></div>
    <div id="trashTable" class="d-none table-info"></div>

    
  </main>

  <!-- ======  Student Modal  ====== -->

  <div class="modal fade" id="studentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
      <div class="modal-content">
        <form id="studentForm" autocomplete="off" enctype="multipart/form-data" novalidate>

          <div class="modal-header">
            <h5 class="modal-title">Add Student</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>

          <div class="modal-body">
            <!-- Name -->
            <div class="mb-3">
              <label class="form-label">Name *</label>
              <input type="text" id="name" class="form-control" name="name" required minlength="3" maxlength="50">
              <div class="invalid-feedback">Name 3-50 characters.</div>
            </div>

            <!-- Email -->
            <div class="mb-3">
              <label class="form-label">Email *</label>
              <input type="email" id="email" class="form-control" name="email" required>
              <div class="invalid-feedback">Valid email required.</div>
            </div>

            <!-- Phone -->
            <div class="mb-3">
              <label class="form-label">Phone *</label>
              <input type="tel" id="phone" class="form-control" name="phone" required>
              <div class="invalid-feedback">Digits only.</div>
            </div>

            <!-- Address -->
            <div class="mb-3">
              <label class="form-label">Address</label>
              <textarea class="form-control" id="address" name="address" rows="2" maxlength="255"></textarea>
            </div>

            <!-- Photo -->
            <div class="mb-3 ">
              <label class="form-label d-block">Photo</label>

            
              <input type="file" id="photo" name="photo" class="form-control" accept="image/png, image/jpeg">
              


              <!-- preview -->
              <div class="mt-2 text-center"><img id="img-prev" src="" width="150" class="img-thumbnail  d-none"></div>
            </div>

            <!-- hidden flags -->
            <input type="hidden" id="sid" name="sid" value="0">
            <input type="hidden" id="flag" name="flag" value="NEW">
          </div>

          <div class="modal-footer">
            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
            <button type="button" id="save" class="btn btn-primary">Save Student</button>
          </div>

        </form>
      </div>
    </div>
  </div>






  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="/crud-project/js/student.js"></script>
</body>

</html>