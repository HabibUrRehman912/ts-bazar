<!DOCTYPE html>
<body>

<?php
include('config.php'); 
include('login_validate.php'); 
include('sister.php');
if ($_SERVER["REQUEST_METHOD"] == "POST") 
{
    $name=$_SESSION['user_id'];

    $name = preg_replace('/\s\s+/', ' ', $name);
    $id=strtoupper($_POST["userid"]);
    $uname=$_POST["userName"];
    $usertype = $_POST["userType"];
    $status=0;
    $user_type= 1;
    //$day_remaining=1;
    $reg_date=date('Y-m-d h:i:sa');
    $msg="hello";
   

    $payment=0;
   
    
    $expiry_date=date('Y-m-d h:i:sa', strtotime('+31 days'));
    $activated=0;
 
    if ($conn->connect_error)
    {
        die("Connection failed: " . $conn->connect_error);
    } 
    $name1="not_registered";
    
    
    $idrees1 ="SELECT id FROM `users` WHERE id = '$name'";
        
    $supername =  getString($conn,$idrees1,"id");
       
         $sessionid = $_SESSION['user_id'];
    $superquery ="SELECT created_by FROM `users` WHERE id = ".$_SESSION['user_id'];
    $superId =  getString($conn,$superquery,"created_by");

    $adminquery ="SELECT created_by FROM `users` WHERE id = $superId;";
    $adminId =  getString($conn,$adminquery,"created_by");

    
    $masterquery ="SELECT created_by FROM `users` WHERE id = $adminId;";
    $masterId =  getString($conn,$masterquery,"created_by");
    
    $supermasterquery ="SELECT created_by FROM `users` WHERE id = $masterId;";
    $supermasterId =  getString($conn,$supermasterquery,"created_by");

    $mainquery ="SELECT created_by FROM `users` WHERE id = $supermasterId;";
    $mainId =  getString($conn,$mainquery,"created_by");
    
    
      $countQuery ="SELECT Count(id) as count FROM `details` where isPaid=0 AND seller_id =".$sessionid;
    $countUnpiadId =  getString($conn,$countQuery,"count");
            
        
        
    //     if($countUnpiadId>1)
    //     {
    //         $messageAlert= "Ap ne already 2 Keys unpaid create ki hai, pehle un ko paid karao. Thanks";
    //     //  echo '<script>alert("'.$messageAlert.'");</script>'; 
    //   header("location: add_user?message=".$messageAlert);
    //     exit();
    //     } 
        
    if (!empty($name) && !empty($id)) 
    { 
        $sql = "INSERT INTO `details`(`user_id`, `client_name`, `status`, `user_type`, `mac`, `mob`, `registration`, `payment`, `isPaid`, `payment_date`, `expiry_date`, `activated`, `seller_id`, `super_id`, `admin_id`, `master_admin_id`, `super_master_admin_id`) VALUES 
        ('".$uname."','".$uname."',0,1,'not_registered','not_registered','".$reg_date."',0,0,'','".$expiry_date."',0,".$_SESSION['user_id'].",$superId,$adminId,$masterId, $supermasterId)";
        }
    else 
    {
        echo "LOGIN AGAIN";
    }
    $url="location:home.php?id=SUCCESSFULLY_Added_User_ $id";
  
    $r = $conn->query($sql); 
    if ($r == TRUE)
    {
        ?>
        <script>alert('Key Created');</script>";
        <?php header("location: all_key");
    }


    }

if (isset($_GET['dp_id'])) {
    // Sanitize and retrieve the f_id from the URL
    $lastId = filter_var($_GET['dp_id'], FILTER_SANITIZE_NUMBER_INT);
    
    $conn->begin_transaction();

    // Update the 'isPaid' field in 'details' table
    $sql = "UPDATE details SET isPaid = 1 WHERE id = $lastId";
    $result = $conn->query($sql);

    $sql = "SELECT * FROM price_list";
    $result = $conn->query($sql);
    
    // Initialize an empty dictionary-like array
    $priceDictionary = [];
    
    // Fetch data and store it in the associative array
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $priceDictionary[$row['price_name']] = [
                'price' => $row['price']
            ];
        }
    } else {
        echo "<script>alert('Please Add Price First');</script>";
        exit;
    }

    $superquery = "SELECT id FROM `users` WHERE id = ".$_SESSION['user_id'];
    $sellerId = getString($conn, $superquery, "id");
    
    $sellerPrice = $priceDictionary['super']['price'];

    // Update the seller's wallet balance
    $sql = "UPDATE users
            SET wallet_balance = (wallet_balance + $sellerPrice)";
    
    // Check if wallet balance <= 0 and update 'updated_at'
    $superquery = "SELECT wallet_balance FROM users WHERE id = $sellerId";
    $currentBalance = getString($conn, $superquery, "wallet_balance");

    if ($currentBalance <= 0) {
        // If wallet balance is 0 or less, update 'updated_at'
        $sql .= ", updated_at = NOW()";
    }

    $sql .= " WHERE id = $sellerId";
    $conn->query($sql);

    // Update super admin's wallet balance
    $superquery = "SELECT created_by FROM `users` WHERE id = ".$_SESSION['user_id'];
    $superId = getString($conn, $superquery, "created_by");
    $superPrice = $priceDictionary['admin']['price'];
    $sql = "UPDATE users 
            SET wallet_balance = (wallet_balance + $superPrice)";
    
    // Check if wallet balance <= 0 and update 'updated_at'
    $superquery = "SELECT wallet_balance FROM users WHERE id = $superId";
    $currentBalance = getString($conn, $superquery, "wallet_balance");

    if ($currentBalance <= 0) {
        // If wallet balance is 0 or less, update 'updated_at'
        $sql .= ", updated_at = NOW()";
    }

    $sql .= " WHERE id = $superId";
    $conn->query($sql);

    // Update admin's wallet balance
    $adminquery = "SELECT created_by FROM `users` WHERE id = $superId";
    $adminId = getString($conn, $adminquery, "created_by");
    $adminPrice = $priceDictionary['master_admin']['price'];
    $sql = "UPDATE users
            SET wallet_balance = (wallet_balance + $adminPrice)";
    
    // Check if wallet balance <= 0 and update 'updated_at'
    $adminquery = "SELECT wallet_balance FROM users WHERE id = $adminId";
    $currentBalance = getString($conn, $adminquery, "wallet_balance");

    if ($currentBalance <= 0) {
        // If wallet balance is 0 or less, update 'updated_at'
        $sql .= ", updated_at = NOW()";
    }

    $sql .= " WHERE id = $adminId";
    $conn->query($sql);

    // Update master admin's wallet balance
    $masterquery = "SELECT created_by FROM `users` WHERE id = $adminId";
    $masterId = getString($conn, $masterquery, "created_by");
    $masterPrice = $priceDictionary['main_admin']['price'];
    $sql = "UPDATE users
            SET wallet_balance = (wallet_balance + $masterPrice)";
    
    // Check if wallet balance <= 0 and update 'updated_at'
    $masterquery = "SELECT wallet_balance FROM users WHERE id = $masterId";
    $currentBalance = getString($conn, $masterquery, "wallet_balance");

    if ($currentBalance <= 0) {
        // If wallet balance is 0 or less, update 'updated_at'
        $sql .= ", updated_at = NOW()";
    }

    $sql .= " WHERE id = $masterId";
    $conn->query($sql);

    // Update super master admin's wallet balance
    $supermasterquery = "SELECT created_by FROM `users` WHERE id = $masterId";
    $supermasterId = getString($conn, $supermasterquery, "created_by");
    $supermasterPrice = $priceDictionary['super_master_admin']['price'];
    $sql = "UPDATE users
            SET wallet_balance = (wallet_balance + $supermasterPrice)";
    
    // Check if wallet balance <= 0 and update 'updated_at'
    $supermasterquery = "SELECT wallet_balance FROM users WHERE id = $supermasterId";
    $currentBalance = getString($conn, $supermasterquery, "wallet_balance");

    if ($currentBalance <= 0) {
        // If wallet balance is 0 or less, update 'updated_at'
        $sql .= ", updated_at = NOW()";
    }

    $sql .= " WHERE id = $supermasterId";
    $conn->query($sql);

    // Fetch the seller_id
    $mainquery = "SELECT seller_id FROM `details` WHERE id = $lastId";
    $mainId = getString($conn, $mainquery, "seller_id");

    // Fetch the current wallet balance of the user
    $superquery = "SELECT wallet_balance FROM `users` WHERE id = ".$_SESSION['user_id'];
    $_SESSION['wallet_balance'] = getString($conn, $superquery, "wallet_balance");
    
    $mainPrice = $priceDictionary['seller']['price'];

    // Update the main seller's wallet balance
    $sql = "UPDATE users
            SET wallet_balance = (wallet_balance + $mainPrice)";
    
    // Check if wallet balance <= 0 and update 'updated_at'
    $superquery = "SELECT wallet_balance FROM users WHERE id = $mainId";
    $currentBalance = getString($conn, $superquery, "wallet_balance");

    if ($currentBalance <= 0) {
        // If wallet balance is 0 or less, update 'updated_at'
        $sql .= ", updated_at = NOW()";
    }

    $sql .= " WHERE id = $mainId";
    $result = $conn->query($sql);

    // Commit the transaction
    $conn->commit();

    if ($result == true) {
        echo "<script>alert('New record inserted successfully')</script>;";
        header("location: all_key");
    } else {
        echo "<script>alert('Error: Username already exists. Please choose a different username.')</script>";
        header("location: all_user");
        exit;
    }
}


    // if(isset($_GET['dp_id'])) {
    //     // Sanitize and retrieve the f_id from the URL
    //         $lastId = filter_var($_GET['dp_id'], FILTER_SANITIZE_NUMBER_INT);
     
    //         $conn->begin_transaction();
    //          // Check if wallet balance becomes <= 0, and update `updated_at` accordingly
    //             if ($_SESSION['wallet_balance'] <= 0) {
    //                 // Update the 'updated_at' field if balance is 0 or less
    //                 $sql = "UPDATE users
    //                         SET updated_at = NOW()
    //                         WHERE id = ".$_SESSION['user_id'];
    //                 $conn->query($sql);
    //             }

    //         $sql = "UPDATE details set isPaid = 1 where id = $lastId";
    //         $result = $conn->query($sql);

    //         $sql = "SELECT * FROM price_list";
    //         $result = $conn->query($sql);
            
    //         // Initialize an empty dictionary-like array
    //         $priceDictionary = [];
            
    //         // Fetch data and store it in the associative array
    //         if ($result->num_rows > 0) 
    //         {
    //             while ($row = $result->fetch_assoc()) {
    //                 $priceDictionary[$row['price_name']] = [
    //                     'price' => $row['price']
    //                 ];
    //             }
    //         } 
    //         else 
    //         {
    //             echo "<script>alert('Please Add Price First');</script>";
    //             exit;
    //         }

    //         $superquery ="SELECT id FROM `users` WHERE id = ".$_SESSION['user_id'];
    //         $sellerId =  getString($conn,$superquery,"id");
            
    //         $sellerPrice = $priceDictionary['super']['price'];

    //         // Use the extracted price in the SQL query
    //         $sql = "UPDATE users
    //                 SET wallet_balance = (wallet_balance + $sellerPrice)
    //                 WHERE id = $sellerId";
            
    //         // Execute the query
    //         $conn->query($sql);

    //         $superquery ="SELECT created_by FROM `users` WHERE id = ".$_SESSION['user_id'];
    //         $superId =  getString($conn,$superquery,"created_by");
    //         $superPrice = $priceDictionary['admin']['price'];
    //         $sql = "Update users set wallet_balance = (wallet_balance + $superPrice ) where id = $superId";
    //         $conn->query($sql);
            
    //         $adminquery ="SELECT created_by FROM `users` WHERE id = $superId;";
    //         $adminId =  getString($conn,$adminquery,"created_by");
    //         $adminPrice = $priceDictionary['master_admin']['price'];

    //         $sql = "Update users
    //         set wallet_balance = (wallet_balance + $adminPrice)
    //         where id = $adminId";
    //         $conn->query($sql);
            
    //         $masterquery ="SELECT created_by FROM `users` WHERE id = $adminId;";
    //         $masterId =  getString($conn,$masterquery,"created_by");
    //         $masterPrice = $priceDictionary['main_admin']['price'];
    //         $sql = "Update users
    //         set wallet_balance = (wallet_balance + $masterPrice )
    //         where id = $masterId";
    //         $conn->query($sql);

    //         $supermasterquery ="SELECT created_by FROM `users` WHERE id = $masterId;";
    //         $supermasterId =  getString($conn,$supermasterquery,"created_by");
    //         $supermasterPrice = $priceDictionary['super_master_admin']['price'];
    //         $sql = "Update users
    //         set wallet_balance = (wallet_balance + $supermasterPrice )
    //         where id = $supermasterId";
    //         $conn->query($sql);


    //         $mainquery ="SELECT seller_id FROM `details` WHERE id = $lastId;";
    //         $mainId =  getString($conn,$mainquery,"seller_id");

    //         $superquery ="SELECT wallet_balance FROM `users` WHERE id = ".$_SESSION['user_id'];
    //         $_SESSION['wallet_balance'] =  getString($conn,$superquery,"wallet_balance");
            
    //         $mainPrice = $priceDictionary['seller']['price'];

    //         $sql = "Update users
    //         set wallet_balance = (wallet_balance + $mainPrice )
    //         where id = $mainId";
    //         $result = $conn->query($sql);
            
           
             
    //         $conn->commit();
            
    //       if ($result == true) 
    //       {
        
    //         // header($url);
    //         echo "<script>alert('New record inserted successfully')</script>;";
    //         header("location: all_key");
    //         } 
    //         else 
    //         { 
    //             echo "<script>alert('Error: Username already exists. Please choose a different username.')</script>";
    //             header("location: all_user"); 
    //             exit;
    //         }
    //     }  

?>
</body>
</html>