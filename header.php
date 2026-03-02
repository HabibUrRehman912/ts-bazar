<?php include("./config.php") ?>
<?php include("./login_validate.php") ?>

<?php

unset(
  $_SESSION['blocker_user_id'],
  $_SESSION['blocker_role'],
  $_SESSION['blocker_cutoff'],
  $_SESSION['blocker_hours'],
  $_SESSION['blocker_limit']
);
date_default_timezone_set('Asia/Kolkata');

/**
 * DB → role cutoffs (hour 0..23) loader
 * price_list rows: price_name in {seller, super, admin, master_admin, super_master_admin}
 * cutoff_hour column stores the daily cutoff hour.
 */
function loadRoleCutoffsFromDB(mysqli $conn): array {
    // sensible defaults if DB empty/missing
    $defaults = [
        'seller'              => 13,
        'super'               => 15,
        'admin'               => 17,
        'master_admin'        => 19,
        'super_master_admin'  => 21,
    ];

    $roles = array_keys($defaults);
    $in    = "'" . implode("','", array_map('addslashes', $roles)) . "'";

    $sql = "SELECT price_name, cutoff_hour FROM price_list WHERE price_name IN ($in)";
    $cutoffs = $defaults;
    
    if ($res = $conn->query($sql)) {
        while ($row = $res->fetch_assoc()) {
            $name = $row['price_name'];
            $h    = isset($row['cutoff_hour']) ? (int)$row['cutoff_hour'] : null;
            if ($h !== null && $h >= 0) {
                $cutoffs[$name] = $h;
            }
        }
        $res->close();
    }
    return $cutoffs;
}

$roleCutoffs = loadRoleCutoffsFromDB($conn);   // <-- dynamic now
// echo $roleCutoffs;
// agar $roleCutoffs = ['A','B','C'];
// $asString = implode(', ', $roleCutoffs);
// echo "<script>alert('". addslashes($asString) ."');</script>"; //12, 24, 30, 35, 48
// ---- Helpers ----
function getIstNow(): DateTime {
    static $tz = null;
    if ($tz === null) $tz = new DateTimeZone('Asia/Kolkata');
    return new DateTime('now', $tz);
}

/**
 * If now < today@cutoff  → use yesterday@cutoff
 * else                   → use today@cutoff
 */
function roleEffectiveCutoffIST(string $role, array $roleCutoffs): ?DateTime {
    if (!isset($roleCutoffs[$role])) return null;

    $hour = (int)$roleCutoffs[$role];
    $now  = getIstNow();

    $cut = clone $now;
    $cut->setTime($hour, 0, 0);

    if ($now < $cut) {
        $cut->modify('-1 day');
    }
    return $cut;

    
}

/**
 * Overdue check using daily cutoff windows in IST
 */
function isOverdueUserByCutoff(array $u, array $roleCutoffs): bool {
    if ($u['role'] === 'main_admin') return false;
    if ((int)$u['wallet_balance'] <= 0) return false;

    // echo "<script>alert($currentId)</script>";
    if (!isset($roleCutoffs[$u['role']])) return false; // no rule -> skip
    $cutoffHours = (int)$roleCutoffs[$u['role']];
    // echo "<script>alert($cutoffHours)</script>";
    if ($cutoffHours <= 0) return false; // 0 hours => never overdue

    // echo "<script>alert($currentId)</script>";
    // if (empty($u['updated_at'])) return true; // no timestamp -> overdue
if (empty($u['updated_at'])) {
    return false; // first day me overdue mat mano
}
$ua = trim((string)($u['updated_at'] ?? ''));

if ($ua === '' || $ua === '0000-00-00 00:00:00' || strpos($ua, '0000-00-00') === 0) {
    return false; // or true, depending on policy
}


    // echo "<script>alert($currentId)</script>";
    try {
        // NOTE: Yahan timezone ka lena dena kam hai kyunki hum sirf duration compare kar rahe.
        // Best practice: DB me UTC store karein.
        $updated = new DateTime($u['updated_at']);
        // echo $u['updated_at'];
    } catch (Throwable $e) {
        return true;
    }
    
    // echo "<script>alert($updated)</script>";
    // echo $u['updated_at'];
    $now = new DateTime(); // server time (preferably UTC)
    $diffHours = hoursDiff($updated, $now);
    
    
    // echo "<script>alert($diffHours)</script>";
    // echo "<script>alert($cutoffHours)</script>";
    return ($diffHours >= $cutoffHours);
}
/**
 * Enforce hierarchy:
 * - Deactivate (activated=0) rows UNDER any flagged user
 * - Reactivate (activated=1) rows NOT under any flagged user
 */
function enforceHierarchy(mysqli $conn, array $roleCutoffs): void
{
    $roles = array_keys($roleCutoffs);
    if (empty($roles)) return;

    $inRoles = "'" . implode("','", array_map('addslashes', $roles)) . "'";

// $asString = implode(', ', $inRoles);
// echo "<script>alert('". addslashes($asString) ."');</script>"; //12, 24, 30, 35, 48
    $sql = "
      SELECT id, role, wallet_balance, updated_at
      FROM users
      WHERE wallet_balance > 0
        AND role IN ($inRoles)
    ";
    $res = $conn->query($sql);
    if (!$res) { error_log("enforceHierarchy users query failed: ".$conn->error); return; }

    $flagged = [
      'seller'       => [],
      'super'        => [],
      'admin'        => [],
      'master_admin' => [],
      'super_master_admin' => [],
    ];

    while ($u = $res->fetch_assoc()) {
        if (isOverdueUserByCutoff($u, $roleCutoffs)) {
            $flagged[$u['role']][] = (int)$u['id'];
        }
    }

    // If nobody is flagged, you may choose to do nothing (safe)
    if (empty($flagged['seller']) && empty($flagged['super']) && empty($flagged['admin']) && empty($flagged['master_admin']) && empty($flagged['super_master_admin'])) {
        // Optional: fully reactivate everything
        // $conn->query("UPDATE details SET activated = 0");
        return;
    }

    $mkIn = fn(array $ids) => implode(',', array_map('intval', $ids));

    // DEACTIVATE where any flagged role owns
    if (!empty($flagged['seller']))       { $conn->query("UPDATE details SET activated = 1 WHERE seller_id IN (".$mkIn($flagged['seller']).")"); }
    if (!empty($flagged['super']))        { $conn->query("UPDATE details SET activated = 1 WHERE super_id IN (".$mkIn($flagged['super']).")"); }
    if (!empty($flagged['admin']))        { $conn->query("UPDATE details SET activated = 1 WHERE admin_id IN (".$mkIn($flagged['admin']).")"); }
    if (!empty($flagged['master_admin'])) { $conn->query("UPDATE details SET activated = 1 WHERE master_admin_id IN (".$mkIn($flagged['master_admin']).")"); }
    if (!empty($flagged['super_master_admin'])) { $conn->query("UPDATE details SET activated = 1 WHERE super_master_admin_id IN (".$mkIn($flagged['super_master_admin']).")"); }

    // REACTIVATE where NOT under any flagged user
    $neg = [];
    if (!empty($flagged['seller']))       $neg[] = "seller_id IN (".$mkIn($flagged['seller']).")";
    if (!empty($flagged['super']))        $neg[] = "super_id IN (".$mkIn($flagged['super']).")";
    if (!empty($flagged['admin']))        $neg[] = "admin_id IN (".$mkIn($flagged['admin']).")";
    if (!empty($flagged['master_admin'])) $neg[] = "master_admin_id IN (".$mkIn($flagged['master_admin']).")";
    if (!empty($flagged['super_master_admin'])) $neg[] = "super_master_admin_id IN (".$mkIn($flagged['super_master_admin']).")";

    if (!empty($neg)) {
        $notClause = 'NOT (' . implode(' OR ', $neg) . ')';
        $conn->query("UPDATE details SET activated = 0 WHERE $notClause");
    }
}

// =======================
// controlSwitch (self → parent → ...)
// =======================
// $role   = $_SESSION['role']    ?? '';
// $userId = (int)($_SESSION['user_id'] ?? 0);
// jab blocker mil jaye:
// $updated = new DateTime($u['updated_at']);
$now     = new DateTime();
// $elapsed = hoursDiff($updated, $now);

// $blocking = [
//   'id'    => (int)$u['id'],
//   'role'  => $u['role'],
//   'hours' => $elapsed,
//   'limit' => (int)$roleCutoffs[$u['role']],
// ];
// $_SESSION['blocker_hours'] = $elapsed;
// $_SESSION['blocker_limit'] = (int)$roleCutoffs[$u['role']];

$controlSwitch = true;
function hoursDiff(DateTime $from, DateTime $to): int {
    $sec = $to->getTimestamp() - $from->getTimestamp();
    return (int) floor($sec / 3600);
}
if ($userId > 0 && $role !== 'main_admin') {

    $stmt = $conn->prepare("
        SELECT id, role, wallet_balance, updated_at, created_by
        FROM users
        WHERE id = ?
        LIMIT 1
    ");

    $currentId = $userId;
    $maxHops   = 10;
    $blocking  = null;

    while ($currentId > 0 && $maxHops-- > 0) {
        $stmt->bind_param('i', $currentId);
        $stmt->execute();
        $res = $stmt->get_result();
        if (!$res || $res->num_rows === 0) break;

        $u = $res->fetch_assoc();

        if (isOverdueUserByCutoff($u, $roleCutoffs)) {
            $cut = roleEffectiveCutoffIST($u['role'], $roleCutoffs);
            $cutStr = $cut ? $cut->format('Y-m-d H:i:s') : null;

            $blocking = [
              'id'   => (int)$u['id'],
              'role' => $u['role'],
              'cut'  => $cutStr,
            ];
            $controlSwitch = false;
            break;
        }

        $currentId = (int)($u['created_by'] ?? 0);
    }
    $stmt->close();

    if (!$controlSwitch && $blocking) {
        $_SESSION['blocker_user_id'] = $blocking['id'];
        $_SESSION['blocker_role']    = $blocking['role'];
        $_SESSION['blocker_cutoff']  = $blocking['cut'];
    } else {
        unset($_SESSION['blocker_user_id'], $_SESSION['blocker_role'], $_SESSION['blocker_cutoff']);
    }
}

// -------- RUN ENFORCER with the CORRECT variable --------
enforceHierarchy($conn, $roleCutoffs);

// --------- Redirect (same as yours) ----------
if ($controlSwitch === false) {
    $redirectPages = [
        '/all_user','/all_developer_panels','/all_master_admins','/all_admin','/all_supers','/all_seller',
        '/add_user','/transaction','/set_price','/news','/all_key','/today_result','/add_proxy'
    ];
    $currentPage = $_SERVER['REQUEST_URI'] ?? '';
    if (in_array($currentPage, $redirectPages, true)) {
        header('Location: /home');
        exit();
    }
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Modi</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="./plugins/fontawesome-free/css/all.min.css">
  <!-- DataTables -->
  <link rel="stylesheet" href="./plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="./plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
  <link rel="stylesheet" href="./plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
  
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="./plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="./dist/css/adminlte.min.css">
<link rel="stylesheet" href="/dist/css/theme-pro.css?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'].'/dist/css/theme-pro.css'); ?>">

</head>
<body class="hold-transition sidebar-mini layout-fixed">
<!-- Site wrapper -->
<div class="wrapper">
  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <div class="container-fluid">
      <!-- Left navbar links -->
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" data-widget="pushmenu" href="#" role="button" aria-label="Toggle sidebar">
            <i class="fas fa-bars"></i>
          </a>
        </li>
      </ul>

      <!-- Right navbar links -->
      <ul class="navbar-nav ml-auto align-items-center">
        <li class="nav-item d-none d-sm-inline-block">
          <span class="nav-link" style="font-weight:900;">
            Wallet: <b style="color:var(--danger);"><?php echo $_SESSION['wallet_balance']; ?></b>
          </span>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link" data-toggle="dropdown" href="#" aria-haspopup="true" aria-expanded="false">
            <i class="far fa-user mr-1"></i>
            <?php echo htmlspecialchars($_SESSION['username']); ?>
          </a>
          <div class="dropdown-menu dropdown-menu-right">
            <span class="dropdown-item-text">
              Role: <b><?php echo ucfirst($_SESSION['role']); ?></b>
            </span>
            <div class="dropdown-divider"></div>
            <a href="./logout" class="dropdown-item text-danger">
              <i class="fas fa-sign-out-alt mr-2"></i> Logout
            </a>
          </div>
        </li>
      </ul>
    </div>
</nav>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-danger elevation-4">
    <!-- Brand Logo -->
    <a href="./home" class="brand-link">
      <img src="/img/AdminLTELogo.jpg" alt="Modi Panel" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">Modi </span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="./dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="./home" class="d-block"><?php echo $_SESSION['username'] ?></a>
        </div>
      </div>

      
      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
          
               <li class="nav-item">
            <a href="./home?<?php echo $idtest ; ?>" class="nav-link">
              <i class="nav-icon far fa-calendar-alt"></i>
              <p id="<?php echo $idtest ; ?> ">
                Dashboard  
              </p>
            </a>
          </li>
<?php if ($controlSwitch ) { ?>
          <li class="nav-item">
            <a href="./add_user" class="nav-link">
              <i class="nav-icon fas fa-th"></i>
              <p>
                Add  
                  <?php 
                      if ($_SESSION['role'] == 'main_admin') {
                       echo "Developer Panel";
                      } 
                      else if ($_SESSION['role'] == 'super_master_admin') {
                        # code...
                        echo "Master Admin";
                      
                       }
                      else if ($_SESSION['role'] == 'master_admin') {
                        # code...
                        echo "Admin";
                      
                       }
                      else if ($_SESSION['role'] == 'admin') {
                        echo "Super";
                      } 
                      else if ($_SESSION['role'] == 'super') {
                        echo "Seller";
                       }
                       else if ($_SESSION['role'] == 'seller') {
                        echo "New Key";
                       } 
                       
                       ?>
                <span class="right badge badge-danger">New</span>
              </p>
            </a>
          </li>
           <?php } ?>
          
          <?php if ($_SESSION['role'] != 'seller' ) { ?>
          <li class="nav-item">
            <a href="./all_user" class="nav-link">
              <i class="nav-icon far fa-user"></i>
              <p>
                All Users
                <!-- <span class="badge badge-info right">2</span> -->
              </p>
            </a>
          </li>
          <?php } ?>
          <?php
          if ($_SESSION['role'] === 'main_admin') {
          
          ?>
          <li class="nav-item">
            <a href="./all_developer_panels" class="nav-link">
              <i class="nav-icon fas fa-car"></i>
              <p>
                All Developer Panel
                <!-- <span class="badge badge-info right">2</span> -->
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="./all_master_admins" class="nav-link">
              <i class="nav-icon fas fa-car"></i>
              <p>
                All Master Admin
                <!-- <span class="badge badge-info right">2</span> -->
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="./all_admin" class="nav-link">
              <i class="nav-icon fas fa-file"></i>
              <p>
                All Admin
                <!-- <span class="badge badge-info right">2</span> -->
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="./all_supers" class="nav-link">
              <i class="nav-icon fas fa-folder"></i>
              <p>
                All Super
                <!-- <span class="badge badge-info right">2</span> -->
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="./all_seller" class="nav-link">
              <i class="nav-icon fas fa-recycle"></i>
              <p>
                All Seller
                <!-- <span class="badge badge-info right">2</span> -->
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="./transaction" class="nav-link">
              <i class="nav-icon fas fa-home"></i>
              <p>
                Transaction
                <!-- <span class="badge badge-info right">2</span> -->
              </p>
            </a>
          </li>

          
          <li class="nav-item">
            <a href="./set_price" class="nav-link">
              <i class="nav-icon fas fa-school"></i>
              <p>
                Set Prices
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="./news" class="nav-link">
              <i class="nav-icon fas fa-store"></i>
              <p>
               News 
                <!-- <span class="badge badge-info right">2</span> -->
              </p>
            </a>
          </li>
          <li class="nav-item">
          <div class="nav-link d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center">
              <i class="nav-icon fas fa-toggle-on"></i>
              <p class="mb-0 ml-2">Allow demo key</p>
            </div>
        
            <?php
              $res = $conn->query("SELECT allow_demo FROM app_settings WHERE id = 1");
              $row = $res->fetch_assoc();
              $allow_demo = $row ? (int)$row['allow_demo'] : 0;
            ?>
            <form method="post" action="toggle_demo.php" id="demoToggleForm" class="m-0 p-0">
              <!-- unchecked par 0 bhejne ke liye -->
              <input type="hidden" name="allow_demo" value="0">
        
              <div class="custom-control custom-switch custom-switch-on-success custom-switch-off-danger">
                <input
                  type="checkbox"
                  class="custom-control-input"
                  id="allow_demo_switch"
                  name="allow_demo"
                  value="1"
                  <?php echo $allow_demo ? 'checked' : ''; ?>
                >
                <label class="custom-control-label mb-0" for="allow_demo_switch"></label>
              </div>
            </form>
          </div>
        </li>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    var sw = document.getElementById('allow_demo_switch');
    if (sw) {
      sw.addEventListener('change', function () {
        document.getElementById('demoToggleForm').submit();
      });
    }
  });
</script>

          <?php } 
          if ($_SESSION['role'] == 'super_master_admin') {
            # code...
          ?>
           <?php if ($controlSwitch ) { ?>
          <li class="nav-item">
            <a href="./all_master_admins" class="nav-link">
              <i class="nav-icon fas fa-file"></i>
              <p>
                All Master Admin
                <!-- <span class="badge badge-info right">2</span> -->
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="./all_admin" class="nav-link">
              <i class="nav-icon fas fa-file"></i>
              <p>
                All Admin
                <!-- <span class="badge badge-info right">2</span> -->
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="./all_supers" class="nav-link">
              <i class="nav-icon fas fa-folder"></i>
              <p>
                All Super
                <!-- <span class="badge badge-info right">2</span> -->
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="./all_seller" class="nav-link">
              <i class="nav-icon fas fa-recycle"></i>
              <p>
                All Seller
                <!-- <span class="badge badge-info right">2</span> -->
              </p>
            </a>
          </li>
            <?php } ?>
          <?php 
          }
          if ($_SESSION['role'] == 'master_admin') {
            # code...
          ?>
           <?php if ($controlSwitch ) { ?>
          <li class="nav-item">
            <a href="./all_admin" class="nav-link">
              <i class="nav-icon fas fa-file"></i>
              <p>
                All Admin
                <!-- <span class="badge badge-info right">2</span> -->
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="./all_supers" class="nav-link">
              <i class="nav-icon fas fa-folder"></i>
              <p>
                All Super
                <!-- <span class="badge badge-info right">2</span> -->
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="./all_seller" class="nav-link">
              <i class="nav-icon fas fa-recycle"></i>
              <p>
                All Seller
                <!-- <span class="badge badge-info right">2</span> -->
              </p>
            </a>
          </li>
            <?php } ?>
          <?php 
          }
          if ($_SESSION['role'] == 'admin') {
            # code...
           ?>
             <?php if ($controlSwitch ) { ?>
           <li class="nav-item">
            <a href="./all_supers" class="nav-link">
              <i class="nav-icon fas fa-folder"></i>
              <p>
                All Super
                <!-- <span class="badge badge-info right">2</span> -->
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="./all_seller" class="nav-link">
              <i class="nav-icon fas fa-recycle"></i>
              <p>
                All Seller
                <!-- <span class="badge badge-info right">2</span> -->
              </p>
            </a>
          </li>
            <?php } ?>
          <?php } 
          if ($_SESSION['role'] == 'super') {
         
          ?>
          <li class="nav-item">
            <a href="./all_seller" class="nav-link">
              <i class="nav-icon fas fa-recycle"></i>
              <p>
                All Seller
                <!-- <span class="badge badge-info right">2</span> -->
              </p>
            </a>
          </li>
          <?php } ?>
            <?php if ($controlSwitch ) { ?>
          <li class="nav-item">
            <a href="./all_key" class="nav-link">
              <i class="nav-icon fas fa-key"></i>
              <p>
                All Keys
                <!-- <span class="badge badge-info right">2</span> -->
              </p>
            </a>
          </li>
             <?php } ?>
          <li class="nav-item">
            <a href="./payment_history" class="nav-link">
              <i class="nav-icon fas fa-database"></i>
              <p>
                Payment History
                <!-- <span class="badge badge-info right">2</span> -->
              </p>
            </a>
          </li>
        <?php if ($controlSwitch ) { ?>
          <li class="nav-item">
            <a href="./today_result" class="nav-link">
              <i class="nav-icon fas fa-check"></i>
              <p>
                Today Result
                <!-- <span class="badge badge-info right">2</span> -->
              </p>
            </a>
          </li>
             <?php } ?>
          <?php if ($_SESSION['role'] == 'seller' && $controlSwitch ) { ?>
          
             <?php if ($controlSwitch ) { ?>
          <li class="nav-item">
            <a href="./add_proxy" class="nav-link">
              <i class="nav-icon fas fa-edit"></i>
              <p>
                Proxy ADD/DELETE
                <!-- <span class="badge badge-info right">2</span> -->
              </p>
            </a>
          </li>
            <?php } ?>
          <?php } ?>
          <li class="nav-item">
            <a href="./logout" class="nav-link">
              <i class="nav-icon fas fa-columns"></i>
              <p>
                Logout
              </p>
            </a>
          </li>
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
<!-- Content Header (Page header) -->
    
<section class="content-header">
  <div class="container-fluid">
    <div class="card pro-card mb-3">
      <div class="card-body py-3">
        <div class="row align-items-center">
          <div class="col-sm-6 mb-2 mb-sm-0">
            <h1 class="m-0" style="font-size:1.35rem;">
              <?php echo ucfirst($_SESSION['role']); ?> Panel
            </h1>
          </div>
          <div class="col-sm-6">
            <?php if (!$controlSwitch) { ?>
  <div class="alert alert-danger p-2 mb-2" role="alert">
    <b style="color:red">
      (AAP NE ABHI TAK APNA DUE CLEAR NHI KIYA HAI, 
      ISLIYE AAPKA ALL CONTROL LE LIYA GAYA HAI. 
      JIS ACCOUNT KI WAJAH SE CONTROL BAND HUA HAI 
      WOH ROLE: 
      <u>
        <?php echo strtoupper($_SESSION['blocker_role'] ?? 'UNKNOWN'); } ?>
      </u>
      <?php if (!empty($_SESSION['blocker_user_id'])) { ?>
        (User ID: <?php echo (int)$_SESSION['blocker_user_id']; ?>)
      <?php } ?>
            <div class="dues-message text-right" style="font-weight:900; font-size: 1rem;">
            Please Apne Dues Clear Kijye:  <b style="color:red"><?php echo $_SESSION['wallet_balance'] ;?></b>
          </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>