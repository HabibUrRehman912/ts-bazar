<?php
include("header.php");
include("sister.php");
?>

<section class="content">
  <div class="container-fluid dash-shell">

    <!-- DASHBOARD GRID (theme CSS already handles 2 columns) -->
    <div>

      <!-- LEFT COLUMN : IMPORTANT NEWS -->

        <div class="dash-card mb-3">
          <div class="dash-card-head">
            <div class="dash-card-title">
              <i class="fas fa-bullhorn mr-2" style="opacity:.85;"></i>
              Important News
            </div>
            <div class="dash-card-actions">
              <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus"></i>
              </button>
            </div>
          </div>

          <div class="dash-card-body">
            <?php
              $sqlSelectPayment = "SELECT * FROM news;";
              $paymentResult = $conn->query($sqlSelectPayment);

              $hasNews = false;
              if ($paymentResult && $paymentResult->num_rows > 0) {
                while ($row = $paymentResult->fetch_assoc()) {
                  if ($row['role'] == $_SESSION['role']) {
                    $hasNews = true;
                    $sender_id = $row['news'];
            ?>
                    <div class="notice-box mb-2">
                      <?php echo $sender_id; ?>
                    </div>
            <?php
                  }
                }
              }

              if (!$hasNews) {
            ?>
                <div class="notice-box" style="opacity:.8;">
                  No news for now.
                </div>
            <?php } ?>
          </div>
        </div>


        <div class="dash-card mb-3">
          <div class="dash-card-head">
            <div class="dash-card-title">
              <i class="fas fa-chart-line mr-2" style="opacity:.85;"></i>
              Dashboard Overview
            </div>
            <div class="dash-card-actions text-muted" style="font-weight:800; font-size:12px;">
              Live stats
            </div>
          </div>

          <div class="dash-card-body">
            <div class="kpi-row">

            <!-- Total Keys -->
            <div class="kpi">
              <div class="kpi-top">
                <div>
                  <div class="kpi-name">Total Keys</div>
                  <div class="kpi-val">
                    <?php
                      if ($_SESSION["role"] == 'main_admin') {
                        $query ="SELECT count(id) as id FROM details;";
                      } elseif ($_SESSION['role'] == 'seller') {
                        $query ="SELECT count(id) as id FROM details where seller_id = ". $_SESSION['user_id'];
                      } elseif ($_SESSION['role'] == 'super') {
                        $query=  "SELECT count(id) as id FROM details where seller_id in (select id from users WHERE created_by = ". $_SESSION['user_id'].");";
                      } elseif ($_SESSION['role'] == 'admin') {
                        $query=  "SELECT count(id) as id FROM details where seller_id in (select id from users WHERE created_by in (select id from users WHERE created_by = ". $_SESSION['user_id']."));";
                      } elseif ($_SESSION['role'] == 'master_admin') {
                        $query=  "SELECT count(id) as id FROM details where seller_id in (select id from users WHERE created_by in (select id from users WHERE created_by in (select id from users WHERE created_by = ". $_SESSION['user_id'].")));";
                      } elseif ($_SESSION['role'] == 'super_master_admin') {
                        $query=  "SELECT count(id) as id FROM details where seller_id in (select id from users WHERE created_by in (select id from users WHERE created_by in (select id from users WHERE created_by in (select id from users WHERE created_by = ". $_SESSION['user_id']."))));";
                      }
                      $keys = getString($conn,$query,"id");
                      echo $keys;
                    ?>
                  </div>
                </div>
                <div class="kpi-icon"><i class="fas fa-key"></i></div>
              </div>
              <div class="kpi-hint">All keys in your hierarchy</div>
            </div>

            <!-- Active Keys -->
            <div class="kpi">
              <div class="kpi-top">
                <div>
                  <div class="kpi-name">Active Keys</div>
                  <div class="kpi-val">
                    <?php
                      if ($_SESSION["role"] == 'main_admin') {
                        $query ="SELECT count(id) as id FROM details where activated = 0;";
                      } elseif ($_SESSION['role'] == 'seller') {
                        $query ="SELECT count(id) as id FROM details where activated = 0 and seller_id = ". $_SESSION['user_id'];
                      } elseif ($_SESSION['role'] == 'super') {
                        $query=  "SELECT count(id) as id FROM details where activated = 0 and seller_id in (select id from users WHERE created_by = ". $_SESSION['user_id'].");";
                      } elseif ($_SESSION['role'] == 'admin') {
                        $query=  "SELECT count(id) as id FROM details where activated = 0 and seller_id in (select id from users WHERE created_by in (select id from users WHERE created_by = ". $_SESSION['user_id']."));";
                      } elseif ($_SESSION['role'] == 'master_admin') {
                        $query=  "SELECT count(id) as id FROM details where activated = 0 and seller_id in (select id from users WHERE created_by in (select id from users WHERE created_by in (select id from users WHERE created_by = ". $_SESSION['user_id'].")));";
                      } elseif ($_SESSION['role'] == 'super_master_admin') {
                        $query=  "SELECT count(id) as id FROM details where activated = 0 and seller_id in (select id from users WHERE created_by in (select id from users WHERE created_by in (select id from users WHERE created_by in (select id from users WHERE created_by = ". $_SESSION['user_id']."))));";
                      }
                      $keys = getString($conn,$query,"id");
                      echo $keys;
                    ?>
                  </div>
                </div>
                <div class="kpi-icon"><i class="fas fa-thumbs-up"></i></div>
              </div>
              <div class="kpi-hint">Currently running keys</div>
            </div>

            <!-- Deactive Keys -->
            <div class="kpi">
              <div class="kpi-top">
                <div>
                  <div class="kpi-name">Deactive Keys</div>
                  <div class="kpi-val">
                    <?php
                      if ($_SESSION["role"] == 'main_admin') {
                        $query ="SELECT count(id) as id FROM details where activated = 1;";
                      } elseif ($_SESSION['role'] == 'seller') {
                        $query ="SELECT count(id) as id FROM details where activated = 1 and seller_id = ". $_SESSION['user_id'];
                      } elseif ($_SESSION['role'] == 'super') {
                        $query=  "SELECT count(id) as id FROM details where activated = 1 and seller_id in (select id from users WHERE created_by = ". $_SESSION['user_id'].");";
                      } elseif ($_SESSION['role'] == 'admin') {
                        $query=  "SELECT count(id) as id FROM details where activated = 1 and seller_id in (select id from users WHERE created_by in (select id from users WHERE created_by = ". $_SESSION['user_id']."));";
                      } elseif ($_SESSION['role'] == 'master_admin') {
                        $query=  "SELECT count(id) as id FROM details where activated = 1 and seller_id in (select id from users WHERE created_by in (select id from users WHERE created_by in (select id from users WHERE created_by = ". $_SESSION['user_id'].")));";
                      } elseif ($_SESSION['role'] == 'super_master_admin') {
                        $query=  "SELECT count(id) as id FROM details where activated = 1 and seller_id in (select id from users WHERE created_by in (select id from users WHERE created_by in (select id from users WHERE created_by in (select id from users WHERE created_by = ". $_SESSION['user_id']."))));";
                      }
                      $keys = getString($conn,$query,"id");
                      echo $keys;
                    ?>
                  </div>
                </div>
                <div class="kpi-icon"><i class="fas fa-thumbs-down"></i></div>
              </div>
              <div class="kpi-hint">Stopped / blocked keys</div>
            </div>

            <!-- Paid Keys -->
            <div class="kpi">
              <div class="kpi-top">
                <div>
                  <div class="kpi-name">Paid Keys</div>
                  <div class="kpi-val">
                    <?php
                      if ($_SESSION["role"] == 'main_admin') {
                        $query ="SELECT count(id) as id FROM details where isPaid = 1;";
                      } elseif ($_SESSION['role'] == 'seller') {
                        $query ="SELECT count(id) as id FROM details where isPaid = 1 and seller_id = ". $_SESSION['user_id'];
                      } elseif ($_SESSION['role'] == 'super') {
                        $query=  "SELECT count(id) as id FROM details where isPaid = 1 and seller_id in (select id from users WHERE created_by = ". $_SESSION['user_id'].");";
                      } elseif ($_SESSION['role'] == 'admin') {
                        $query=  "SELECT count(id) as id FROM details where isPaid = 1 and seller_id in (select id from users WHERE created_by in (select id from users WHERE created_by = ". $_SESSION['user_id']."));";
                      } elseif ($_SESSION['role'] == 'master_admin') {
                        $query=  "SELECT count(id) as id FROM details where isPaid = 1 and seller_id in (select id from users WHERE created_by in (select id from users WHERE created_by in (select id from users WHERE created_by = ". $_SESSION['user_id'].")));";
                      } elseif ($_SESSION['role'] == 'super_master_admin') {
                        $query=  "SELECT count(id) as id FROM details where isPaid = 1 and seller_id in (select id from users WHERE created_by in (select id from users WHERE created_by in (select id from users WHERE created_by in (select id from users WHERE created_by = ". $_SESSION['user_id']."))));";
                      }
                      $keys = getString($conn,$query,"id");
                      echo $keys;
                    ?>
                  </div>
                </div>
                <div class="kpi-icon"><i class="fas fa-wallet"></i></div>
              </div>
              <div class="kpi-hint">Payments cleared</div>
            </div>

            <!-- Unpaid Keys -->
            <div class="kpi">
              <div class="kpi-top">
                <div>
                  <div class="kpi-name">Unpaid Keys</div>
                  <div class="kpi-val">
                    <?php
                      if ($_SESSION["role"] == 'main_admin') {
                        $query ="SELECT count(id) as id FROM details where isPaid = 0;";
                      } elseif ($_SESSION['role'] == 'seller') {
                        $query ="SELECT count(id) as id FROM details where isPaid = 0 and seller_id = ". $_SESSION['user_id'];
                      } elseif ($_SESSION['role'] == 'super') {
                        $query=  "SELECT count(id) as id FROM details where isPaid = 0 and seller_id in (select id from users WHERE created_by = ". $_SESSION['user_id'].");";
                      } elseif ($_SESSION['role'] == 'admin') {
                        $query=  "SELECT count(id) as id FROM details where isPaid = 0 and seller_id in (select id from users WHERE created_by in (select id from users WHERE created_by = ". $_SESSION['user_id']."));";
                      } elseif ($_SESSION['role'] == 'master_admin') {
                        $query=  "SELECT count(id) as id FROM details where isPaid = 0 and seller_id in (select id from users WHERE created_by in (select id from users WHERE created_by in (select id from users WHERE created_by = ". $_SESSION['user_id'].")));";
                      } elseif ($_SESSION['role'] == 'super_master_admin') {
                        $query=  "SELECT count(id) as id FROM details where isPaid = 0 and seller_id in (select id from users WHERE created_by in (select id from users WHERE created_by in (select id from users WHERE created_by in (select id from users WHERE created_by = ". $_SESSION['user_id']."))));";
                      }
                      $keys = getString($conn,$query,"id");
                      echo $keys;
                    ?>
                  </div>
                </div>
                <div class="kpi-icon"><i class="fas fa-exclamation-circle"></i></div>
              </div>
              <div class="kpi-hint">Pending dues</div>
            </div>

            <!-- Today Sold Keys -->
            <div class="kpi">
              <div class="kpi-top">
                <div>
                  <div class="kpi-name">Today Sold Keys <span class="badge badge-success ml-1">Today</span></div>
                  <div class="kpi-val">
                    <?php
                      if ($_SESSION["role"] == 'main_admin') {
                        $query ="SELECT count(id) as id FROM details where isPaid = 0 and registration >= CURDATE();";
                      } elseif ($_SESSION['role'] == 'seller') {
                        $query ="SELECT count(id) as id FROM details where isPaid = 0 and registration >= CURDATE() and seller_id = ". $_SESSION['user_id'];
                      } elseif ($_SESSION['role'] == 'super') {
                        $query=  "SELECT count(id) as id FROM details where isPaid = 0 and registration >= CURDATE() and seller_id in (select id from users WHERE created_by = ". $_SESSION['user_id'].");";
                      } elseif ($_SESSION['role'] == 'admin') {
                        $query=  "SELECT count(id) as id FROM details where isPaid = 0 and registration >= CURDATE() and seller_id in (select id from users WHERE created_by in (select id from users WHERE created_by = ". $_SESSION['user_id']."));";
                      } elseif ($_SESSION['role'] == 'master_admin') {
                        $query=  "SELECT count(id) as id FROM details where isPaid = 0 and registration >= CURDATE() and seller_id in (select id from users WHERE created_by in (select id from users WHERE created_by in (select id from users WHERE created_by = ". $_SESSION['user_id'].")));";
                      } elseif ($_SESSION['role'] == 'super_master_admin') {
                        $query=  "SELECT count(id) as id FROM details where isPaid = 0 and registration >= CURDATE() and seller_id in (select id from users WHERE created_by in (select id from users WHERE created_by in (select id from users WHERE created_by in (select id from users WHERE created_by = ". $_SESSION['user_id']."))));";
                      }
                      $keys = getString($conn,$query,"id");
                      echo $keys;
                    ?>
                  </div>
                </div>
                <div class="kpi-icon"><i class="fas fa-bolt"></i></div>
              </div>
              <div class="kpi-hint">New unpaid keys sold today</div>
            </div>

            <!-- Today Paid Keys -->
            <div class="kpi">
              <div class="kpi-top">
                <div>
                  <div class="kpi-name">Today Paid Keys <span class="badge badge-success ml-1">Today</span></div>
                  <div class="kpi-val">
                    <?php
                      if ($_SESSION["role"] == 'main_admin') {
                        $query ="SELECT count(id) as id FROM details where isPaid = 1 and registration >= CURDATE();";
                      } elseif ($_SESSION['role'] == 'seller') {
                        $query ="SELECT count(id) as id FROM details where isPaid = 1 and registration >= CURDATE() and seller_id = ". $_SESSION['user_id'];
                      } elseif ($_SESSION['role'] == 'super') {
                        $query=  "SELECT count(id) as id FROM details where isPaid = 1 and registration >= CURDATE() and seller_id in (select id from users WHERE created_by = ". $_SESSION['user_id'].");";
                      } elseif ($_SESSION['role'] == 'admin') {
                        $query=  "SELECT count(id) as id FROM details where isPaid = 1 and registration >= CURDATE() and seller_id in (select id from users WHERE created_by in (select id from users WHERE created_by = ". $_SESSION['user_id']."));";
                      } elseif ($_SESSION['role'] == 'master_admin') {
                        $query=  "SELECT count(id) as id FROM details where isPaid = 1 and registration >= CURDATE() and seller_id in (select id from users WHERE created_by in (select id from users WHERE created_by in (select id from users WHERE created_by = ". $_SESSION['user_id'].")));";
                      } elseif ($_SESSION['role'] == 'super_master_admin') {
                        $query=  "SELECT count(id) as id FROM details where isPaid = 1 and registration >= CURDATE() and seller_id in (select id from users WHERE created_by in (select id from users WHERE created_by in (select id from users WHERE created_by in (select id from users WHERE created_by = ". $_SESSION['user_id']."))));";
                      }
                      $keys = getString($conn,$query,"id");
                      echo $keys;
                    ?>
                  </div>
                </div>
                <div class="kpi-icon"><i class="fas fa-check-circle"></i></div>
              </div>
              <div class="kpi-hint">Payments received today</div>
            </div>

            </div>
          </div>
        </div>

      </div>

    </div>

  </div>
</section>

<?php include("footer.php"); ?>