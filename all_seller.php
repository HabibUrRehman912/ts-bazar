<?php include("./header.php"); ?>

<section class="content">
  <div class="container-fluid">

    <div class="dash-card">
      <div class="dash-card-head d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center">
          <div class="dash-ico mr-2"><i class="fas fa-users"></i></div>
          <div>
            <div class="dash-title">All Sellers</div>
            <div class="dash-sub">Manage users</div>
          </div>
        </div>
      </div>

      <div class="dash-card-body">
        <div class="table-responsive">
          <table id="example1" class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>Name</th>
                <th>Reset Password</th>
                <th>Status</th>
                <th>Dues</th>
                <th>Role</th>
                <th>Created By</th>
              </tr>
            </thead>

            <tbody>
            <?php
              $modals_html = "";

              $role_filter = "seller";

              if($_SESSION['role'] == 'main_admin'){
                $sql = "SELECT u1.*, u2.user_name as created_by2
                        FROM users u1
                        LEFT JOIN users u2 ON u1.created_by = u2.id
                        WHERE u1.role = '$role_filter'";
              } else {
                $sql = "SELECT u1.*, u2.user_name as created_by2
                        FROM users u1
                        LEFT JOIN users u2 ON u1.created_by = u2.id
                        WHERE u1.role = '$role_filter'
                          AND u1.created_by = " . $_SESSION['user_id'];
              }

              $result = $conn->query($sql);

              if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                  $uid = (int)$row['id'];
            ?>
                <tr>
                  <td><?php echo $row['user_name']; ?></td>

                  <td>
                    <button type="button" class="btn btn-pro" data-toggle="modal" data-target="#modal-default<?php echo $uid; ?>">
                      Change Password
                    </button>
                  </td>

                  <td>
                    <?php
                      if ($row['status'] == 1) {
                        echo "<a href='./status_update?u_id=".$uid."'><img src='./img/active.png' alt='active'></a>";
                      } else {
                        echo "<a href='./status_update?u_id=".$uid."'><img src='./img/deactive.png' alt='deactive'></a>";
                      }
                    ?>
                  </td>

                  <td><?php echo $row['wallet_balance']; ?></td>
                  <td><?php echo $row['role']; ?></td>
                  <td><?php echo $row['created_by2']; ?></td>
                </tr>

            <?php
                  $modals_html .= '
                    <div class="modal fade" id="modal-default'.$uid.'">
                      <div class="modal-dialog">
                        <div class="modal-content">

                          <div class="modal-header">
                            <h4 class="modal-title">Reset Password</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                            </button>
                          </div>

                          <form action="./status_update" method="post">
                            <div class="modal-body">
                              <input type="text" name="password" class="form-control" placeholder="Enter New Password" required>
                              <input type="hidden" name="id" value="'.$uid.'">
                            </div>

                            <div class="modal-footer justify-content-between">
                              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                              <button type="submit" class="btn btn-warning">Reset</button>
                            </div>
                          </form>

                        </div>
                      </div>
                    </div>
                  ';
                }
              }
            ?>
            </tbody>

            <tfoot>
              <tr>
                <th>Name</th>
                <th>Reset Password</th>
                <th>Status</th>
                <th>Dues</th>
                <th>Role</th>
                <th>Created By</th>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>
    </div>

    <?php echo $modals_html; ?>

  </div>
</section>

<?php include("./footer_table.php"); ?>
