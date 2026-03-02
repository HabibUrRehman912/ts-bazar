<?php
include("./header.php");
$messsage  = isset($_GET['message']) ? $_GET['message'] : '';
?>

<section class="content add-user-page">
  <div class="container-fluid">

    <?php if(!empty($messsage)) { ?>
      <div class="card-msg">
        <i class="fas fa-info-circle mr-2"></i>
        <?php echo htmlspecialchars($messsage, ENT_QUOTES, 'UTF-8'); ?>
      </div>
    <?php } ?>

    <div class="row justify-content-center">
      <div class="col-12 col-md-8 col-lg-6">

        <div class="d-flex align-items-start justify-content-between mb-3">
          <div>
            <h2 class="mb-1" style="font-weight:1000; letter-spacing:.2px;">Add User</h2>
            <div style="color: rgba(15,23,42,.65); font-weight:800;">Create a new account under your hierarchy.</div>
          </div>

          <a href="./home" class="btn btn-pro" style="height:46px; display:inline-flex; align-items:center;">
            <i class="fas fa-arrow-left mr-2"></i> Back
          </a>
        </div>

        <div class="card pro-card">

          <?php if ($_SESSION['role'] != 'seller'){ ?>

            <div class="card-header d-flex align-items-center justify-content-between">
              <h3 class="card-title mb-0">
                <i class="fas fa-user-plus mr-2"></i>
                Add New
                <span style="font-weight:1000;">
                  <?php
                    if ($_SESSION['username'] == 'admin') {
                      echo "Developer Panel";
                    } else if ($_SESSION['role'] == 'super_master_admin') {
                      echo "Master Admin";
                    } else if ($_SESSION['role'] == 'master_admin') {
                      echo "Admin";
                    } else if ($_SESSION['role'] == 'admin') {
                      echo "Super";
                    } else if ($_SESSION['role'] == 'super') {
                      echo "Seller";
                    }
                  ?>
                </span>
              </h3>
            </div>

            <form id="quickForm" method="post" action="./add_user">
              <div class="card-body">

                <div class="form-group f-row">
                  <label class="f-label">User Name</label>
                  <div class="f-control">
                    <i class="fas fa-user ico"></i>
                    <input type="text" name="user_name" id="user_name1" placeholder="Enter User Name" required>
                  </div>
                </div>

                <div class="form-group f-row">
                  <label class="f-label">Password</label>
                  <div class="f-control">
                    <i class="fas fa-lock ico"></i>
                    <input type="password" name="password" id="password" placeholder="Enter Password" required>
                  </div>
                </div>

                <?php
                  if ($_SESSION['username'] == 'admin') { ?>
                    <input type="hidden" value="super_master_admin" name="role">
                <?php } else if ($_SESSION['role'] == 'super_master_admin') { ?>
                    <input type="hidden" value="master_admin" name="role">
                <?php } else if ($_SESSION['role'] == 'master_admin') { ?>
                    <input type="hidden" value="admin" name="role">
                <?php } else if ($_SESSION['role'] == 'admin') { ?>
                    <input type="hidden" value="super" name="role">
                <?php } else if ($_SESSION['role'] == 'super') { ?>
                    <input type="hidden" value="seller" name="role">
                <?php } ?>

              </div>

              <div class="card-footer text-right">
                <button type="submit" class="btn btn-pro">
                  <i class="fas fa-save mr-1"></i> Save
                </button>
              </div>
            </form>

          <?php } else { ?>

            <div class="card-header d-flex align-items-center justify-content-between">
              <h3 class="card-title mb-0">
                <i class="fas fa-key mr-2"></i>
                Add New Key
              </h3>
            </div>

            <form id="quickForm" method="post" action="./add_id">
              <div class="card-body">

                <div class="form-group f-row">
                  <label class="f-label">Key Name</label>
                  <div class="f-control">
                    <i class="fas fa-key ico"></i>
                    <input type="text" name="userName" id="user_name1" placeholder="Enter Key Name" required>
                  </div>
                </div>

                <div class="form-group f-row">
                  <label class="f-label">User ID</label>
                  <div class="f-control">
                    <i class="fas fa-id-badge ico"></i>
                    <input type="text" name="userid" id="userid" placeholder="Enter User ID" required>
                  </div>
                </div>

                <div class="form-group f-row">
                  <label class="f-label">User Type</label>
                  <div class="f-control">
                    <i class="fas fa-sliders-h ico"></i>
                    <select name="userType" required
                            style="width:100%; border:0; outline:none; background:transparent; font-weight:800; color: rgba(15,23,42,.86);">
                      <option value="1">Full Control</option>
                    </select>
                  </div>
                </div>

              </div>

              <div class="card-footer text-right">
                <button type="submit" class="btn btn-pro">
                  <i class="fas fa-save mr-1"></i> Save
                </button>
              </div>
            </form>

          <?php } ?>

        </div>

      </div>
    </div>
  </div>
</section>

<!-- Page specific script -->
<script>
$(function () {
  $.validator.setDefaults({
    submitHandler: function () {
      return true;
    }
  });

  $('#quickForm').validate({
    rules: {
      user_name: { required: true },
      password: { required: true, minlength: 5 },
    },
    messages: {
      user_name: { required: "Please enter user name" },
      password: {
        required: "Please provide a password",
        minlength: "Password must be at least 5 characters long"
      },
    },
    errorElement: 'span',
    errorPlacement: function (error, element) {
      error.addClass('invalid-feedback');
      element.closest('.form-group').append(error);
    },
    highlight: function (element) { $(element).addClass('is-invalid'); },
    unhighlight: function (element) { $(element).removeClass('is-invalid'); }
  });
});
</script>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $user_name = strtolower($_POST['user_name']);
    $password = $_POST['password'];
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $role = $_POST['role'];
    if ($role == 'main_admin') {
      exit;
    } else {
      $sql = "INSERT INTO users (user_name, password, role, status, created_by) 
              VALUES ('$user_name', '$hashed_password', '$role', 1,". $_SESSION['user_id'].")";
    }

    if ($conn->query($sql) === TRUE) {
      echo "<script>alert('New record inserted successfully')</script>;";
    } else {
      if ($conn->errno == 1062) {
        echo "<script>alert('Error: Username already exists. Please choose a different username.')</script>";
      } else {
        echo "<script>alert('Error: " . $conn->error . "');</script>";
      }
    }

    $conn->close();
}
?>

<?php include("./footer.php") ?>
