<?php include("./header.php"); ?>

<?php
if(isset($_GET['id'])) {
  // Sanitize and retrieve the id from the URL
  $id = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);

  $reg_date = date("Y-m-d H:i:s", time());
  $expiry_date = date("Y-m-d H:i:s", (strtotime('+30 day', time())));

  $id = $conn->real_escape_string($id);

  $sql = "UPDATE details
          SET payment=0, isPaid=0, registration='$reg_date', expiry_date='$expiry_date'
          WHERE id = $id AND seller_id = " . (int)$_SESSION['user_id'];

  if ($conn->query($sql) === TRUE) {
    echo "<script>alert('Renew Success');</script>";
    header("location: all_key");
  } else {
    echo "<script>alert('$conn->error');</script>";
    header("location: all_key");
  }
}
?>

<section class="content">
  <div class="container-fluid">

    <div class="dash-card">
      <div class="dash-card-head d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center">
          <div class="dash-ico mr-2"><i class="fas fa-key"></i></div>
          <div>
            <div class="dash-title">All Keys</div>
            <div class="dash-sub">Manage keys</div>
          </div>
        </div>
      </div>

      <div class="dash-card-body">
        <div class="table-responsive">
          <table id="example1" class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>Key Name</th>
                <th>Super Admin</th>
                <th>Master Admin</th>
                <th>Admin</th>
                <th>Super</th>
                <th>Seller</th>
                <th>Start Date</th>
                <th>Left Days</th>
                <th>Has Paid</th>
                <th>Type</th>
                <th style="min-width:220px;">Action</th>
              </tr>
            </thead>

            <tbody>
              <?php
              $modals_html = "";

              try {

                // ---- build base SELECT once ----
                $baseSelect = "
                  SELECT
                    s.*,
                    seller.user_name             AS seller,
                    super.user_name              AS super,
                    admin.user_name              AS admin,
                    master_admin.user_name       AS master_admin,
                    super_master_admin.user_name AS super_master_admin
                  FROM details s
                  LEFT JOIN users AS seller             ON seller.id = s.seller_id
                  LEFT JOIN users AS super              ON super.id = s.super_id
                  LEFT JOIN users AS admin              ON admin.id = s.admin_id
                  LEFT JOIN users AS master_admin       ON master_admin.id = s.master_admin_id
                  LEFT JOIN users AS super_master_admin ON super_master_admin.id = s.super_master_admin_id
                ";

                // ---- role-based filter ----
                if ($_SESSION['role'] === 'main_admin') {
                  // main_admin: everything (including demo)
                  $sql = $baseSelect . " ORDER BY s.isDemo DESC, s.id DESC";
                } else {
                  // others: only their own chain AND non-demo rows
                  $col = $conn->real_escape_string($_SESSION['role']) . "_id";
                  $uid = (int) $_SESSION['user_id'];
                  $sql = $baseSelect . " WHERE s.$col = $uid AND s.isDemo = 0 ORDER BY s.id DESC";
                }

                $result = $conn->query($sql);

                if ($result && $result->num_rows > 0) {
                  while ($row = $result->fetch_assoc()) {

                    $kid = (int)$row['id'];

                    $expiry_date = $row["expiry_date"];
                    $timemodified1 = date('Y-m-d H:i:s', strtotime($expiry_date));
                    $day_left = strtotime(date('Y-m-d H:i:s'));
                    $days = ceil((strtotime($timemodified1) - $day_left) / 60 / 60 / 24);
              ?>
                    <tr>
                      <td><?php echo $row['user_id']; ?></td>

                      <td><?php echo $row['super_master_admin']; ?></td>
                      <td><?php echo $row['master_admin']; ?></td>
                      <td><?php echo $row['admin']; ?></td>
                      <td><?php echo $row['super']; ?></td>
                      <td><?php echo $row['seller']; ?></td>

                      <td><?php echo $row['registration']; ?></td>

                      <td class="<?php if($days < 0){ echo 'bg-warning'; } ?>">
                        <?php echo $days; ?>
                      </td>

                      <td>
                        <?php
                        if ($_SESSION['role'] == 'super') {

                          if ($row['isPaid'] == 1) {
                            echo "<a href='' class='btn btn-success btn-sm'>Paid</a>";
                          } else {
                            echo "<a href='./add_id?dp_id=".$kid."' class='btn btn-danger btn-sm'>Not Paid</a>";
                          }

                        } else {

                          if ($row['isPaid'] == 1) {
                            echo "<span class='text-success font-weight-bold'>Paid</span>";
                          } else {
                            echo "<span class='text-danger font-weight-bold'>UnPaid</span>";
                          }
                        }
                        ?>
                      </td>

                      <td>
                        <?php if (!empty($row['isDemo'])): ?>
                          <span class="badge badge-info">Demo</span>
                        <?php else: ?>
                          <span class="badge badge-secondary">Normal</span>
                        <?php endif; ?>
                      </td>

                      <td>
                        <?php if($_SESSION['role'] == 'main_admin'){ ?>
                          <button class="btn btn-outline-primary btn-sm" title="Edit Name" data-toggle="modal" data-target="#modal-name<?php echo $kid; ?>">
                            <i class="fas fa-edit"></i>
                          </button>

                          <button class="btn btn-outline-dark btn-sm" title="Delete Key" data-toggle="modal" data-target="#modal-delete-name<?php echo $kid; ?>">
                            <i class="fas fa-trash"></i>
                          </button>
                        <?php } ?>

                        <?php
                          // Reset ID button
                          if ($row['mac'] == 'not_registered') {
                            echo "<button class='btn btn-outline-success btn-sm' title='Reset Id'><i class='fas fa-key'></i></button>";
                          } else {
                            echo "<a href='./status_update?r_id=".$kid."'><button class='btn btn-outline-danger btn-sm' title='Reset Id'><i class='fas fa-key'></i></button></a>";
                          }
                        ?>

                        <?php if ($_SESSION['role'] == 'seller') { ?>
                          <button class="btn btn-outline-warning btn-sm" title="Add IP" data-toggle="modal" data-target="#modal-ip<?php echo $kid; ?>">
                            <i class="fas fa-plus"></i>
                          </button>
                        <?php } ?>

                        <?php if ($row['activated'] == 1) { ?>
                          <a href="./status_update?ac_id=<?php echo $kid; ?>">
                            <button class="btn btn-outline-danger btn-sm" title="Not Activated"><i class="fas fa-ban"></i></button>
                          </a>
                        <?php } else { ?>
                          <a href="./status_update?ac_id=<?php echo $kid; ?>">
                            <button class="btn btn-outline-success btn-sm" title="Activated"><i class="fas fa-check-circle"></i></button>
                          </a>
                        <?php } ?>

                        <?php if ($_SESSION['role'] == 'main_admin') { ?>
                          <button class="btn btn-warning btn-sm" data-toggle="modal" data-target="#modal-extend<?php echo $kid; ?>">
                            Extend ID
                          </button>
                        <?php } ?>

                        <?php
                          if ($_SESSION['role'] == 'seller') {
                            if($days < 1 ) {
                        ?>
                          <a href="all_key?id=<?php echo $kid; ?>" onclick="return confirm('kya aap ID renew krna chahte hn');">
                            <button class="btn btn-outline-success btn-sm" title="Extend Id"><i class="fas fa-recycle"></i></button>
                          </a>
                        <?php
                            }
                          }
                        ?>
                      </td>
                    </tr>

              <?php
                    // ============================
                    // MODALS (render outside table)
                    // ============================

                    // Edit Name modal (main_admin)
                    $modals_html .= '
                      <div class="modal fade" id="modal-name'.$kid.'">
                        <div class="modal-dialog">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h4 class="modal-title">Edit Name</h4>
                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                              </button>
                            </div>

                            <form action="./update_name" method="post">
                              <div class="modal-body">
                                <label>Please Add New Name:</label>
                                <input type="text" name="name" class="form-control" value="'.htmlspecialchars($row['user_id']).'">
                                <input type="hidden" name="key_id" value="'.$kid.'">
                              </div>

                              <div class="modal-footer justify-content-between">
                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-warning">Add</button>
                              </div>
                            </form>
                          </div>
                        </div>
                      </div>
                    ';

                    // Delete modal
                    $modals_html .= '
                      <div class="modal fade" id="modal-delete-name'.$kid.'">
                        <div class="modal-dialog">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h4 class="modal-title">Delete key</h4>
                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                              </button>
                            </div>

                            <form action="./delete_key" method="post">
                              <div class="modal-body">
                                <label>Are you sure you want to delete this key?</label>
                                <input type="hidden" name="key_id" value="'.$kid.'">
                                <input type="hidden" name="key_name" value="'.htmlspecialchars($row['user_id']).'">
                              </div>

                              <div class="modal-footer justify-content-between">
                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-danger">Delete</button>
                              </div>
                            </form>
                          </div>
                        </div>
                      </div>
                    ';

                    // Add IP modal (seller)
                    $modals_html .= '
                      <div class="modal fade" id="modal-ip'.$kid.'">
                        <div class="modal-dialog">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h4 class="modal-title">Add IP</h4>
                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                              </button>
                            </div>

                            <form action="./add_proxy" method="post">
                              <div class="modal-body">
                                <label>Please Input Data Format (000.00.00.00:0000:abcd:abcd123)</label>
                                <input type="text" name="IPaddress" class="form-control" placeholder="Please Input Data Format (000.00.00.00:0000:abcd:abcd123)">
                                <input type="hidden" name="key_id" value="'.$kid.'">
                                <input type="hidden" name="seller_id" value="'.(int)$_SESSION['user_id'].'">
                              </div>

                              <div class="modal-footer justify-content-between">
                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-warning">Add</button>
                              </div>
                            </form>
                          </div>
                        </div>
                      </div>
                    ';

                    // Extend ID modal (main_admin)
                    $modals_html .= '
                      <div class="modal fade" id="modal-extend'.$kid.'">
                        <div class="modal-dialog">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h4 class="modal-title">Extend Days</h4>
                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                              </button>
                            </div>

                            <form action="./extend_id" method="post">
                              <div class="modal-body">
                                <input type="number" name="days" class="form-control" placeholder="Enter Days" required>
                                <input type="hidden" name="id" value="'.$kid.'">
                              </div>

                              <div class="modal-footer justify-content-between">
                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-warning">Extend</button>
                              </div>
                            </form>
                          </div>
                        </div>
                      </div>
                    ';

                  }
                }

              } catch(PDOException $e) {
                echo "Connection failed: " . $e->getMessage();
              }
              ?>
            </tbody>

            <tfoot>
              <tr>
                <th>Key Name</th>
                <th>Super Admin</th>
                <th>Master Admin</th>
                <th>Admin</th>
                <th>Super</th>
                <th>Seller</th>
                <th>Start Date</th>
                <th>Left Days</th>
                <th>Has Paid</th>
                <th>Type</th>
                <th>Action</th>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>
    </div>

    <!-- All Modals Render Here -->
    <?php echo $modals_html; ?>

  </div>
</section>

<?php include("./footer_table.php"); ?>
