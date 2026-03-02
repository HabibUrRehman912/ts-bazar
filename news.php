<?php include("./header_news.php"); ?>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $role = $_POST['role'];
    $news = $_POST['news'];

    $stmt = $conn->query("INSERT INTO `news`(`news`, `role`) VALUES ('$news','$role')");

    if ($stmt) {
        echo "<script>alert('News added successfully!');</script>";
    } else {
        echo "<script>alert('Error updating News: " . addslashes($conn->error) . "');</script>";
    }
}
?>

<section class="content">
  <div class="container-fluid">

    <!-- ADD NEWS -->
    <div class="dash-card">
      <div class="dash-card-head d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center">
          <div class="dash-ico mr-2"><i class="fas fa-bullhorn"></i></div>
          <div>
            <div class="dash-title">Add News</div>
            <div class="dash-sub">Publish latest updates</div>
          </div>
        </div>
      </div>

      <div class="dash-card-body">
        <form action="./news" method="POST">
          <div class="form-group">
            <label>Write News</label>
            <textarea id="summernote" name="news"></textarea>
          </div>

          <div class="form-group">
            <label>Role</label>
            <select name="role" class="form-control" required>
              <option value="super_master_admin">Super Master Admin</option>
              <option value="master_admin">Master Admin</option>
              <option value="admin">Admin</option>
              <option value="super">Super</option>
              <option value="seller">Seller</option>
              <option value="appnews">App News</option>
            </select>
          </div>

          <div class="text-right">
            <button type="submit" class="btn btn-pro">
              <i class="fas fa-plus mr-1"></i> Publish
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- ALL NEWS -->
    <div class="dash-card mt-3">
      <div class="dash-card-head d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center">
          <div class="dash-ico mr-2"><i class="fas fa-newspaper"></i></div>
          <div>
            <div class="dash-title">All News</div>
            <div class="dash-sub">Manage published news</div>
          </div>
        </div>
      </div>

      <div class="dash-card-body">
        <div class="table-responsive">
          <table id="example1" class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>News</th>
                <th>Role</th>
                <th style="width:90px;">Action</th>
              </tr>
            </thead>

            <tbody>
              <?php
              try {
                $sql = "SELECT * FROM news ORDER BY id DESC;";
                $result = $conn->query($sql);

                if ($result && $result->num_rows > 0) {
                  while ($row = $result->fetch_assoc()) {
              ?>
                    <tr>
                      <td><?php echo $row['news']; ?></td>
                      <td><?php echo $row['role']; ?></td>
                      <td class="text-center">
                        <a href="./status_update?n_id=<?php echo (int)$row['id']; ?>"
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('kya aap delete krna chahte hn?')">
                          <i class="fas fa-trash"></i>
                        </a>
                      </td>
                    </tr>
              <?php
                  }
                }
              } catch (Throwable $e) {
                echo "<tr><td colspan='3'>Connection failed: ".htmlspecialchars($e->getMessage(),ENT_QUOTES)."</td></tr>";
              }
              ?>
            </tbody>

            <tfoot>
              <tr>
                <th>News</th>
                <th>Role</th>
                <th>Action</th>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>
    </div>

  </div>
</section>

<?php include("./footer_news.php"); ?>
