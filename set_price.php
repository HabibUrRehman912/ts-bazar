<?php
include("./header.php");

// ✅ handle create/update (UPSERT) for price + cutoff_hour
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $role        = isset($_POST['role']) ? trim($_POST['role']) : '';
    $price       = isset($_POST['price']) ? (int)$_POST['price'] : 0;
    $cutoff_hour = isset($_POST['cutoff_hour']) ? (int)$_POST['cutoff_hour'] : null;

    $validRoles = ["main_admin","super_master_admin","master_admin","admin","super","seller"];

    if (!in_array($role, $validRoles, true)) {
        echo "<script>alert('Invalid role');</script>";
    } else if ($price < 0) {
        echo "<script>alert('Price must be >= 0');</script>";
    } else if ($cutoff_hour !== null && ($cutoff_hour < 0)) {
        echo "<script>alert('Cutoff hour must be greater than 0');</script>";
    } else {
        $sql = "
          INSERT INTO price_list (price_name, price, cutoff_hour)
          VALUES (?, ?, ?)
          ON DUPLICATE KEY UPDATE
             price = VALUES(price),
             cutoff_hour = VALUES(cutoff_hour)
        ";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('sii', $role, $price, $cutoff_hour);

        if ($stmt->execute()) {
            echo "<script>alert('Saved successfully');</script>";
        } else {
            echo "<script>alert('Error: ".htmlspecialchars($stmt->error,ENT_QUOTES)."');</script>";
        }
        $stmt->close();
    }
}
?>

<section class="content">
  <div class="container-fluid">

    <!-- FORM -->
    <div class="dash-card">
      <div class="dash-card-head d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center">
          <div class="dash-ico mr-2"><i class="fas fa-tags"></i></div>
          <div>
            <div class="dash-title">Set Price & Cutoff</div>
            <div class="dash-sub">Add / update price list</div>
          </div>
        </div>
      </div>

      <div class="dash-card-body">
        <form id="quickForm" method="post" action="./set_price">

          <div class="row">
            <div class="col-md-4">
              <div class="form-group">
                <label>Price</label>
                <input type="number" name="price" class="form-control" placeholder="Enter Price" min="0" required>
              </div>
            </div>

            <div class="col-md-4">
              <div class="form-group">
                <label>Role</label>
                <select name="role" class="form-control" required>
                  <option value="main_admin">Main Admin</option>
                  <option value="super_master_admin">Super Master Admin</option>
                  <option value="master_admin">Master Admin</option>
                  <option value="admin">Admin</option>
                  <option value="super">Super</option>
                  <option value="seller">Seller</option>
                </select>
              </div>
            </div>

            <div class="col-md-4">
              <div class="form-group">
                <label>Cutoff Hour (IST, 0–23)</label>
                <input type="number" name="cutoff_hour" class="form-control"
                       placeholder="e.g. 13 for 1 PM" min="0" max="23">
                <small class="form-text text-muted">
                  Example: seller=13 (1 PM), super=15 (3 PM), admin=17 (5 PM), master_admin=19 (7 PM), super_master_admin=21 (9 PM)
                </small>
              </div>
            </div>
          </div>

          <div class="text-right">
            <button type="submit" class="btn btn-pro">
              <i class="fas fa-save mr-1"></i> Save
            </button>
          </div>

        </form>
      </div>
    </div>

    <!-- TABLE -->
    <div class="dash-card mt-3">
      <div class="dash-card-head d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center">
          <div class="dash-ico mr-2"><i class="fas fa-list"></i></div>
          <div>
            <div class="dash-title">Prices List</div>
            <div class="dash-sub">Current roles pricing</div>
          </div>
        </div>
      </div>

      <div class="dash-card-body">
        <div class="table-responsive">
          <table id="example1" class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>Role</th>
                <th>Price</th>
                <th>Cutoff (IST)</th>
                <th style="width:90px;">Action</th>
              </tr>
            </thead>

            <tbody>
              <?php
              try {
                $sql = "SELECT id, price_name, price, cutoff_hour FROM price_list ORDER BY price_name";
                $result = $conn->query($sql);

                if ($result && $result->num_rows > 0) {
                  while ($row = $result->fetch_assoc()) {
              ?>
                    <tr>
                      <td><?php echo htmlspecialchars($row['price_name']); ?></td>
                      <td><?php echo (int)$row['price']; ?></td>
                      <td>
                        <?php
                          if ($row['cutoff_hour'] === null) {
                            echo "<span class='text-muted'>—</span>";
                          } else {
                            $h = (int)$row['cutoff_hour'];
                            $disp = date('g:i A', mktime($h, 0, 0));
                            echo $h." (".$disp.")";
                          }
                        ?>
                      </td>
                      <td class="text-center">
                        <a href="./status_update?f_id=<?php echo (int)$row['id']; ?>"
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('Kya aap is ko delete krna chahte hain?')">
                          <i class="fas fa-trash"></i>
                        </a>
                      </td>
                    </tr>
              <?php
                  }
                }
              } catch (Throwable $e) {
                echo "<tr><td colspan='4'>Error: ".htmlspecialchars($e->getMessage(),ENT_QUOTES)."</td></tr>";
              }
              ?>
            </tbody>

            <tfoot>
              <tr>
                <th>Role</th>
                <th>Price</th>
                <th>Cutoff (IST)</th>
                <th>Action</th>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>
    </div>

  </div>
</section>

<?php include("./footer_table.php"); ?>
