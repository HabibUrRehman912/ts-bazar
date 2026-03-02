<?php include("./config.php") ?>
<?php include("./login_validate.php") ?>


<?php
 
    // $dues = $_SESSION['wallet_balance'];
    //  $role =  $_SESSION['role'];
    // $daysAgo = 0;
    // $controlSwitch=true;
    
    // if($dues>0  && $role !="main_admin")
    // {
    //     $limit =0; 
    //     $id_code =""; 
    //     switch ($role) {
    //         case 'seller':
    //             $id_code ="seller_id";
    //             $limit = 1;
    //             break;
    //         case 'super':
    //             $id_code ="super_id";
    //             $limit = 2;
    //             break;
    //         case 'admin':
    //             $id_code ="admin_id";
    //             $limit = 3;
    //             break;
    //         case 'master_admin':
    //             $id_code ="master_admin_id";
    //             $limit = 4;
    //             break;
    //         default:
    //             $limit = 0;  
    //             break;
    //     }    
        
      
    //     $userId = $_SESSION['user_id']; 
      
    //     $sql = "SELECT registration FROM details WHERE isPaid = 0 AND $id_code = ? ORDER BY ID DESC LIMIT 1";
    //     $idtest= $userId;
    //     $stmt = $conn->prepare($sql);
    //     $stmt->bind_param("i", $userId); 
    //     $stmt->execute();
    //     $result = $stmt->get_result(); 
    //     if ($result && $result->num_rows > 0) {
    //         $row = $result->fetch_assoc();
    //         $registrationDate = new DateTime($row['registration']);
    //         $currentDate = new DateTime(); 
    //         $interval = $currentDate->diff($registrationDate);
    //         $daysAgo = $interval->days;  
    //     } 
        
    //     if($limit<=$daysAgo)
    //     {
    //         $controlSwitch=false;
    //     } 
    // }
    
    // if($controlSwitch==false)
    // {
    //     $redirectPages = [
    //         '/all_user',
    //         '/all_super_master_admins',
    //         '/all_master_admins',
    //         '/all_admin',
    //         '/all_supers',
    //         '/all_seller',
    //         '/add_user',
    //         '/transaction',
    //         '/set_price',
    //         '/news',
    //         '/all_key', 
    //         '/today_result',
    //         '/add_proxy'
    //     ];
         
    //     $currentPage = $_SERVER['REQUEST_URI']; 
    //     if (in_array($currentPage, $redirectPages)) { 
    //         header('Location: /home'); 
    //         exit();  
    //     }
    // }
    
 


    
 $roleLimits = [
  'seller'       => 1,
  'super'        => 2,
  'admin'        => 3,
  'master_admin' => 4,
];
$dues          = $_SESSION['wallet_balance'] ?? 0;
$role          = $_SESSION['role']          ?? '';
$userId        = (int)($_SESSION['user_id'] ?? 0);
$controlSwitch = true;

// helper: decide if this user is overdue w.r.t. their own role limit
function isOverdueUser(array $u, array $roleLimits): bool {
    // main_admin ko skip (no limit)
    if ($u['role'] === 'main_admin') return false;

    // agar wallet_balance <= 0 to overdue nahi
    if ((int)$u['wallet_balance'] <= 0) return false;

    // role ka limit defined ho to hi check
    if (!isset($roleLimits[$u['role']])) return false;

    $limit = (int)$roleLimits[$u['role']];
    if ($limit <= 0) return false;

    if (empty($u['updated_at'])) return false; // safety

    try {
        $updated  = new DateTime($u['updated_at']);
        $now      = new DateTime();
        $daysDiff = (int)$now->diff($updated)->days;
        return ($daysDiff >= $limit);
    } catch (Throwable $e) {
        // agar date parse issue ho, treat as not overdue
        return false;
    }
}

// Hierarchy walk: self -> created_by -> ... -> top (max 10)
if ($userId > 0) {
    $currentId = $userId;
    $maxHops   = 10; // safety to avoid loops
    $blocking  = null;

    // Single prepared statement we’ll reuse
    $stmt = $conn->prepare("
        SELECT id, role, wallet_balance, updated_at, created_by
        FROM users
        WHERE id = ?
        LIMIT 1
    ");

    while ($currentId > 0 && $maxHops-- > 0) {
        $stmt->bind_param('i', $currentId);
        $stmt->execute();
        $res = $stmt->get_result();
        if (!$res || $res->num_rows === 0) break;

        $u = $res->fetch_assoc();

        if (isOverdueUser($u, $roleLimits)) {
            // found a blocker anywhere in the chain
            $blocking = [
                'id'    => (int)$u['id'],
                'role'  => $u['role'],
                'days'  => (new DateTime())->diff(new DateTime($u['updated_at']))->days ?? null,
            ];
            $controlSwitch = false;
            break;
        }

        // go to parent
        $parent = (int)($u['created_by'] ?? 0);
        if ($parent <= 0) break;
        $currentId = $parent;
    }
    $stmt->close();

    // (optional) keep for UI/debug: kisne block kiya
    if (!$controlSwitch && $blocking) {
        $_SESSION['blocker_user_id'] = $blocking['id'];
        $_SESSION['blocker_role']    = $blocking['role'];
        $_SESSION['blocker_days']    = $blocking['days'];
    } else {
        unset($_SESSION['blocker_user_id'], $_SESSION['blocker_role'], $_SESSION['blocker_days']);
    }
}

// --- baqi aapka redirect logic same ---
if ($controlSwitch === false) {
    $redirectPages = [
        '/all_user','/all_super_master_admins','/all_master_admins','/all_admin','/all_supers','/all_seller',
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
  <title>SPACE-X PRO  </title>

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
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<!-- Site wrapper -->
<div class="wrapper">
  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      
    </ul>

    
  </nav>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-danger elevation-4" style = "background-color: #07070cd1;">
    <!-- Brand Logo -->
    <a href="./home" class="brand-link">
      <img src="/img/anony.jpg" alt="DishaLogo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">SPACE-X PRO  </span>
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
                       echo "Super Master Admin";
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
            <a href="./all_super_master_admins" class="nav-link">
              <i class="nav-icon fas fa-car"></i>
              <p>
                All Super Master Admin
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
        <div class="row mb-2">
         <div class="col-sm-6">
           <h1>
            <?php echo ucfirst($_SESSION['role']); ?> Panel

           </h1>
         </div>
         <div class="col-sm-6">
              
         <?php if (!$controlSwitch) { ?>
  <h3 class="float-sm-right">
    <b style="color:red">
      (AAP NE ABHI TAK APNA DUE CLEAR NHI KIYA HAI, 
      ISLIYE AAPKA ALL CONTROL LE LIYA GAYA HAI. 
      JIS ACCOUNT KI WAJAH SE CONTROL BAND HUA HAI 
      WOH ROLE: 
      <u>
        <?php echo strtoupper($_SESSION['blocker_role'] ?? 'UNKNOWN'); ?>
      </u>
      <?php if (!empty($_SESSION['blocker_user_id'])) { ?>
        (User ID: <?php echo (int)$_SESSION['blocker_user_id']; ?>)
      <?php } ?>
      — AAP JAISE HI APNA DUE CLEAR KARAYEGA, ALL CONTROL WAPAS MIL JAYEGA. 
      <br>THANK YOU!
    </b>
  </h3>
<?php } ?>

             
          <h2 class="float-sm-right">
            Please Apne Dues Clear Kijye:  <b style="color:red"><?php echo $_SESSION['wallet_balance'] ;?></b>
          </h2>
           <!-- <ol class="breadcrumb float-sm-right">
             <li class="breadcrumb-item"><a href="#">Home</a></li>
             <li class="breadcrumb-item"><a href="#">Layout</a></li>
             <li class="breadcrumb-item active">Fixed Layout</li>
           </ol> -->
         </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>
    
   
    
    