<?php  
include("config.php")
  ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>SPACE-X PRO LOGIN  </title>
  
    
  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="./plugins/fontawesome-free/css/all.min.css">
  <!-- icheck bootstrap -->
  <link rel="stylesheet" href="./plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="./dist/css/adminlte.min.css">
</head>
<body class="hold-transition login-page " style="background-color:#000000de;background-image: url('path_to_your_image.jpg'); background-size: cover; background-position: center;>
<div class="login-box">
  <!-- /.login-logo -->
  <div class="card card-outline card-warning">
    <div class="card-header text-center">
      <a href="#" class="h1"><b style="color:#444444;">SPACE-X PRO LOGIN </b></a>
    </div>
   <div class="card-body">
    <p class="login-box-msg">Sign in to start your session</p>
    
   
    
    <form action="./login" method="post">
        <div class="input-group mb-3">
            <input type="text" class="form-control" name="username" placeholder="User Name">
            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="fas fa-envelope"></span>
                </div>
            </div>
        </div>
        <div class="input-group mb-3">
            <input type="password" class="form-control" name="password" placeholder="Password">
            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="fas fa-lock"></span>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-8">
                <div class="icheck-primary">
                    <p id="errorMessage" class="text-danger"></p>
                    <!-- <input type="checkbox" id="remember">
                    <label for="remember">
                        Remember Me
                    </label> -->
                </div>
            </div>
            <!-- /.col -->
            <div class="col-4">
                <button type="submit" class="btn btn-warning btn-block">Sign In</button>
    </form>
                

            </div>
            <?php
                    // in login page
                    $allow = $conn->query("SELECT allow_demo FROM app_settings WHERE id = 1")->fetch_assoc()['allow_demo'];
                    // if ($allow) {
                    // //   echo '<a href="create_demo_key.php" class="btn btn-outline-info">Get a 2-day demo key</a>';
                    
                    // }
                    if ($allow) {
                        ?>
                          <form method="post" action="create_demo_key.php" style="margin-top:15px;">
                            <!-- Hidden client_name so that script still receives it -->
                            <input type="hidden" name="client_name" value="demo_user">
                            <button type="submit" class="btn btn-outline-info btn-block">
                              <i class="fas fa-key"></i> Get 2-Day Demo Key
                            </button>
                          </form>
                        <?php
                        }
                        
                    ?>
            <!-- /.col -->
        </div>
    
    <div style="text-align: left; ">
    <a href="https://gofile.io/d/rTJpNI" class="" style="font-size: 16px; padding: 10px 0px; text-decoration: none; display: inline-block;">
        Download SPACE-X PRO   zip file (click here)
    </a>
    
  
</div>
</div>

    <!-- /.card-body -->
  </div>
  <!-- /.card -->
</div>
<!-- /.login-box -->
<script>
        // Get the URL parameters
        const urlParams = new URLSearchParams(window.location.search);
        const errorMessage = urlParams.get('err');

        // Display the error message in the <p> tag
        const errorMessageElement = document.getElementById('errorMessage');
        if (errorMessage) {
            errorMessageElement.textContent = errorMessage;
        }
    </script>
</body>
</html>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
   
    // Fetch username and password from the form
    $username = strtolower($_POST['username']);
    $password = $_POST['password'];

    // Retrieve user data from the database based on the provided username
    $sql = "SELECT * FROM users WHERE user_name = '$username'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        // Verify password
        if (password_verify($password, $row['password'])) {
            // Start session and set session variables
            $rolee = $row['role'];
           
            if($rolee!='main_admin')
            {
                $duesss =$row['wallet_balance']; 
                if($duesss>0)
                {
                    $userId =  $row['id']; 
                    
                    $sqlQuer= "";
                    
                    switch($rolee)
                    {
                        case "seller":
                            $sqlQuer= "SELECT * FROM details where seller_id = ".$userId." ORDER BY registration DESC LIMIT 1";
                            break;
                        case "super":
                            $sqlQuer= "SELECT * FROM details where super_id = ".$userId." ORDER BY registration DESC LIMIT 1";
                            break;
                        case "admin":
                            $sqlQuer= "SELECT * FROM details where admin_id = ".$userId." ORDER BY registration DESC LIMIT 1";
                            break;
                        case "master_admin":
                            $sqlQuer= "SELECT * FROM details where master_admin_id = ".$userId." ORDER BY registration DESC LIMIT 1";
                            break;
                        case "super_master_admin":
                            $sqlQuer= "SELECT * FROM details where super_master_admin_id = ".$userId." ORDER BY registration DESC LIMIT 1";
                            break;
                        default:
                            break;
                            
                    } 
                     $resultSub = $conn->query($sqlQuer);
                    
                     if ($resultSub && $resultSub->num_rows > 0) {
                         $keyRecord = $result->fetch_assoc(); 
                          
                         $registration = $row['registration'];
                         $registrationDate = new DateTime($registration); 
                         $currentDate = new DateTime(); 
                         $interval = $currentDate->diff($registrationDate); 
                         $daysDifference = $interval->days;
                         
                          
                          if(($rolee=="seller" && $daysDifference>1) || ($rolee=="super" && $daysDifference>2) || ($rolee=="admin" && $daysDifference>3) || ($rolee=="master_admin" && $daysDifference>4))
                          {
                              $msg  = "asdasd".$rolee; 
                               echo "<script>alert('AAP AAPNA DUE CLEAR KARBAYE NHI TO AAPKA PANNEL KA CONTROL DUSRE SELLER KO DEKAR USS SELLER KA NUMBER SHOW KARBA DUGA APKE USER K PASS');</script>";
                              exit;
                          } 
                         
                     } 
                    
                }
            }
             
            
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['user_name'];
            $_SESSION['role']= $row['role'];
            $_SESSION['wallet_balance']= $row['wallet_balance'];
            // Redirect to dashboard or desired page upon successful login
            
            
             
            
            if ($row['status'] == 1) {
              header("Location: home");
              # code...
            }
            else{
              echo "<script>alert('AAP AAPNA DUE CLEAR KARBAYE NHI TO AAPKA PANNEL KA CONTROL DUSRE SELLER KO DEKAR USS SELLER KA NUMBER SHOW KARBA DUGA APKE USER K PASS');</script>";
            }
            
            exit;
        } else {
            echo "<script>alert('Invalid username or password');</script>";
        }
    } else {
        echo "<script>alert('Invalid username or password');</script>";
    }

    $conn->close();
}
?>

