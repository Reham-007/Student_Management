function getHtml(list) {
  if (!list || list.length === 0) return '<p class="text-warning">No data</p>';

  const rows = list
    .map(
      (item, idx) => `
      
    <tr>
      <td>${idx + 1}</td>
      <td>${item.name}</td>
      <td>${item.email}</td>
      <td>${item.phone}</td>
      <td>${item.address}</td>
      <td><img src="/crud-project/uploads/${
        item.photo
      }" width="70" height="" class="" ></td>
      
      <td class="text-nowrap">
        <button class="btn btn-sm btn-outline-primary btnEdit me-1" 
        data-id   ="${item.id}"
        data-name  ="${item.name}"
        data-email ="${item.email}"
        data-phone  ="${item.phone}"
        data-address   ="${item.address}"
        data-photo    ="${item.photo}"
         
        ><i class="bi bi-pencil-square"></i>
        </button>
        <button class="btn btn-sm btn-outline-danger btnTrash" data-id="${
          item.id
        }" >
          <i class="bi bi-trash"></i>
        </button>
      </td>
    </tr>`
    )
    .join("");

  return `
    <div class="container-fluid px-2 px-md-3">
      <h2 class="">Main Student Table</h2>
      

      <div class="table-responsive">
        <table class="table table-bordered table-sm align-middle">
          <thead class="table-light">
            <tr>
              <th>SL NO</th>
              <th>NAME</th>
              <th>EMAIL</th>
              <th>PHONE</th>
              <th>ADDRESS</th>
              <th>PHOTO</th>
              <th>ACTION</th>
            </tr>
          </thead>
          <tbody>${rows}</tbody>
        </table>
      </div>
    </div>`;
}

function getTrashHtml(list) {
  if (!list || list.length === 0)
    return '<p class="text-warning">No trashed students</p>';

  const rows = list
    .map(
      (item, idx) => `
      <tr>
        <td>${idx + 1}</td>
        <td>${item.name}</td>
        <td>${item.email}</td>
        <td>${item.phone}</td>
        <td>${item.address}</td>
        <td><img src="/crud-project/uploads/${item.photo}" width="70"></td>
        <td class="text-nowrap">
          <button class="btn btn-sm btn-outline-success btnRestore" data-id="${
            item.id
          }">
            <i class="bi bi-arrow-counterclockwise"></i>
          </button>
          <button class="btn btn-sm btn-outline-danger btnDelete" data-id="${
            item.id
          }">
            <i class="bi bi-x-circle"></i>
          </button>
        </td>
      </tr>`
    )
    .join("");

  return `
    <div class="container-fluid px-2 px-md-3">
    <h2 class="">Trash Student Table</h2>
      <div class="table-responsive">
        <table class="table table-bordered table-sm align-middle">
          <thead class="table-light">
            <tr>
              <th>SL NO</th>
              <th>NAME</th>
              <th>EMAIL</th>
              <th>PHONE</th>
              <th>ADDRESS</th>
              <th>PHOTO</th>
              <th>ACTION</th>
            </tr>
          </thead>
          <tbody>${rows}</tbody>
        </table>
      </div>
    </div>`;
}

function getStudent() {
  $.ajax({
    url: "/crud-project/ajax/studentAJAX.php",
    type: "POST",
    dataType: "JSON",
    data: { action: "getStudentData" },

    success: function (result) {
      let html = getHtml(result);
      $("#studentTable").html(html);
    },

    error: function () {
      alert("error: ");
    },
  });
}

function insertToServer(formData) {
  $.ajax({
    url: "/crud-project/ajax/studentAJAX.php",
    type: "POST",
    dataType: "JSON",
    data: formData,
    processData: false, // ← don’t convert FormData to string
    contentType: false, // ← let browser set multipart boundary
    success: function () {
      getStudent(); // reload table

      bootstrap.Modal.getInstance($("#studentModal")[0]).hide();
    },
    error: function () {
      alert("error");
    },
  });
}

function getTrash() {
  $.ajax({
    url: "/crud-project/ajax/studentAJAX.php",
    type: "POST",
    dataType: "JSON",
    data: { action: "getTrashData" }, // new action
    success: function (result) {
      // debug
      let html = getTrashHtml(result); // similar to getHtml
      $("#trashTable").html(html);
    },
    error: function (xhr, status, error) {
      console.log("AJAX Error:", xhr.responseText);
      alert("Failed to load trash table. Check console.");
    },
  });
}

function trashStudent(id) {
  if (!confirm("Are you sure you want to move this student to trash?")) return;

  $.ajax({
    url: "/crud-project/ajax/studentAJAX.php",
    type: "POST",
    dataType: "JSON",
    data: { action: "trashStudent", id: id },
    success: function (res) {
      getStudent(); // reload main table after trash
    },
    error: function () {
      alert("Something went wrong while trashing the student.");
    },
  });
}

function restoreStudent(id) {
  $.ajax({
    url: "/crud-project/ajax/studentAJAX.php",
    type: "POST",
    dataType: "JSON",
    data: { action: "restoreStudent", id: id },
    success: function (res) {
      getTrash();
      getStudent(); // reload main table after restore
    },
    error: function () {
      alert("Something went wrong while restoring the student.");
    },
  });
}

function deleteStudent(id) {
  if (!confirm("Are you sure you want to permanently delete this student?"))
    return;

  $.ajax({
    url: "/crud-project/ajax/studentAJAX.php",
    type: "POST",
    dataType: "JSON",
    data: { action: "deleteStudent", id: id },
    success: function (res) {
      getTrash(); // reload main table after delete
    },
    error: function () {
      alert("Something went wrong while deleting the student.");
    },
  });
}

$(document).ready(function () {
  getStudent();

  // OPEN MODAL FOR NEW STUDENT
  $(document).on("click", "#addnew-bttn", function () {
    $("#sid").val(""); // ID empty → NEW mode
    $("#name").val("");
    $("#email").val("");
    $("#phone").val("");
    $("#address").val("");
    $("#photo").val("");

    $("#img-prev").attr("src", "").addClass("d-none");

    bootstrap.Modal.getOrCreateInstance($("#studentModal")[0]).show();
  });

  // SAVE BUTTON (INSERT OR UPDATE)
  $(document).on("click", "#save", function () {
    let id = $("#sid").val(); // hidden input
    let name = $("#name").val().trim();
    let email = $("#email").val().trim();
    let phone = $("#phone").val().trim();
    let address = $("#address").val().trim();

    if (!name || !email || !phone) {
      alert("Fill required fields");
      return;
    }

    let formData = new FormData();

    // ID decides INSERT or UPDATE
    formData.append("action", id === "" ? "insertStudent" : "updateStudent");

    formData.append("id", id);
    formData.append("name", name);
    formData.append("email", email);
    formData.append("phone", phone);
    formData.append("address", address);

    if ($("#photo")[0].files.length > 0) {
      formData.append("photo", $("#photo")[0].files[0]);
    }

    insertToServer(formData);
  });

  // CLICK EDIT BUTTON
  $(document).on("click", ".btnEdit", function () {
    let id = $(this).data("id");
    let name = $(this).data("name");
    let email = $(this).data("email");
    let phone = $(this).data("phone");
    let address = $(this).data("address");
    let photo = $(this).data("photo");

    $("#sid").val(id);
    $("#name").val(name);
    $("#email").val(email);
    $("#phone").val(phone);
    $("#address").val(address);

    if (photo) {
      $("#img-prev")
        .attr("src", "/crud-project/uploads/" + photo)
        .removeClass("d-none");
    } else {
      $("#img-prev").addClass("d-none");
    }

    $("#photo").val(""); // clear input

    bootstrap.Modal.getOrCreateInstance($("#studentModal")[0]).show();
  });
  //  TOGGLE THE TABLE
  $(document).on("click", "#trash-bttn", function () {

  // Toggle visibility
  $("#studentTable").toggleClass("d-none");
  $("#trashTable").toggleClass("d-none");

  // If trashTable is now visible
  if (!$("#trashTable").hasClass("d-none")) {
    getTrash();
    $("#trash-bttn").text("Student Table");
  } 
  // If studentTable is visible
  else {
    getStudent();
    $("#trash-bttn").text("Trash Students");
  }
});

  // Trash a student
  $(document).on("click", ".btnTrash", function () {
    let id = $(this).data("id");
    trashStudent(id);
  });

  // Restore a trashed student
  $(document).on("click", ".btnRestore", function () {
    let id = $(this).data("id");
    restoreStudent(id);
  });

  // Permanently delete a student
  $(document).on("click", ".btnDelete", function () {
    let id = $(this).data("id");
    deleteStudent(id);
  });

  // IMAGE PREVIEW
  $("#photo").on("change", function () {
    let file = this.files[0];
    if (!file) return;
    $("#img-prev").attr("src", URL.createObjectURL(file)).removeClass("d-none");
  });
});
