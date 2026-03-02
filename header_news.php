<?php include("./config.php") ?>
<?php include("./login_validate.php") ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>SPACE-X </title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="./plugins/fontawesome-free/css/all.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="./dist/css/adminlte.min.css">
<link rel="stylesheet" href="/dist/css/theme-pro.css?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'].'/dist/css/theme-pro.css'); ?>">
<!-- summernote -->
  <link rel="stylesheet" href="./plugins/summernote/summernote-bs4.min.css">
  <!-- CodeMirror -->
  <link rel="stylesheet" href="./plugins/codemirror/codemirror.css">
  <link rel="stylesheet" href="./plugins/codemirror/theme/monokai.css">
  <!-- SimpleMDE -->
  <link rel="stylesheet" href="./plugins/simplemde/simplemde.min.css">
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
  <aside class="main-sidebar sidebar-dark-danger elevation-4" style = "background-color: #dc3545;">
    <!-- Brand Logo -->
    <a href="./home" class="brand-link">
      <img src="./dist/img/AdminLTELogo.jpg" alt="DishaLogo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">SPACE-X</span>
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
            <a href="./home" class="nav-link">
              <i class="nav-icon far fa-calendar-alt"></i>
              <p>
                Dashboard                <!-- <span class="badge badge-info right">2</span> -->
              </p>
            </a>
          </li>

          <li class="nav-item">
            <a href="./add_user" class="nav-link">
              <i class="nav-icon fas fa-th"></i>
              <p>
                Add  
                  <?php
                if ($_SESSION['role'] == 'main_admin') {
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
          
          
          <?php if ($_SESSION['role'] != 'seller') { ?>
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
          if ($_SESSION['role'] == 'master_admin') {
            # code...
          ?>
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
          <?php 
          }
          if ($_SESSION['role'] == 'admin') {
            # code...
           ?>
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
          <li class="nav-item">
            <a href="./all_key" class="nav-link">
              <i class="nav-icon fas fa-key"></i>
              <p>
                All Key
                <!-- <span class="badge badge-info right">2</span> -->
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="./payment_history" class="nav-link">
              <i class="nav-icon fas fa-database"></i>
              <p>
                Payment History
                <!-- <span class="badge badge-info right">2</span> -->
              </p>
            </a>
          </li>

          <li class="nav-item">
            <a href="./today_result" class="nav-link">
              <i class="nav-icon fas fa-check"></i>
              <p>
                Today Result
                <!-- <span class="badge badge-info right">2</span> -->
              </p>
            </a>
          </li>
          <?php if ($_SESSION['role'] == 'seller') { ?>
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
          <h2 class="float-sm-right dues-message">
            Due Balance:  <?php echo $_SESSION['wallet_balance']; ?>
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
    