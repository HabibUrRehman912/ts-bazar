<?php include("./header.php") ?>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Fetch data from the form
    $role = $_POST['role'];
    $price = $_POST['price']; // Plain text password
    // SQL query to insert data into the users table
    // $sql = "INSERT INTO users (user_name, password, role, status, created_by) VALUES ('$user_name', '$hashed_password', '$role', 1,". $_SESSION['user_id'].")";
    $sql = "INSERT INTO `price_list`( `price_name`, `price`) VALUES ('$role',$price)";
    if ($conn->query($sql) === TRUE) {
      echo "<script>alert('New record inserted successfully')</script>;";
  } else {
      if ($conn->errno == 1062) { // MySQL error code for duplicate entry
          echo "<script>alert('Error: Username already exists. Please choose a different username.')</script>";
      } else {
        echo "<script>alert('Error: " . $conn->error . "');</script>";
      }
  }

    
}
?>

<div class="card-header">
                <h3 class="card-title">Add New Price</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form id="quickForm" method="post" action="./set_price">
                <div class="card-body">
              
                  <div class="form-group">
                    <label for="exampleInputPassword1">Price: </label>
                    <input type="number" name="price" class="form-control" id="password" placeholder="Price">
                  </div>
                  <div class="form-group">
                    <label for="exampleInputPassword1222">Role: </label>
                  <select name="role" class="form-control">
                  <option value = "main_admin">main_admin</option>
                  <option value = "super_master_admin">super_master_admin</option>
                  <option value = "master_admin">master_admin</option>
                  <option value = "admin">admin</option>
                  <option value = "super">super</option>
                  <option value = "seller">seller</option>
                </select>
              </div>
                  
                </div>
                <!-- /.card-body -->
                <div class="card-footer">
                  <button type="submit" class="btn btn-warning">Save</button>
                </div>
              </form>
            



<div class="card">
              <div class="card-header">
                <h3 class="card-title">Prices</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                 <thead>
        <tr>
        <th>Role</th>
        <th>Price</th>
        <th>Action</th>
        </tr>
        </thead>
        <tbody>
          <?php
try {
  
  // // Set the PDO error mode to exception
  // $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  
  // SQL query to fetch all users
  
    $sql = "SELECT * FROM price_list;";
  
  // else{
  //   $sql = "SELECT u1.*, u2.user_name as created_by2
  //   FROM users u1
  //   LEFT JOIN users u2 ON u1.created_by = u2.id
  //   WHERE u1.created_by = " . $_SESSION['user_id'];
  // }
  

  $result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Output data of each row
    while ($row = $result->fetch_assoc()) {{
      ?>
      <tr>
      <td><?php echo $row['price_name'] ?></td>
      <td><?php echo $row['price'] ?></td>
      <td>
        <!-- <a href="./status_update?f_id=<?php echo $row['id'] ?>"><img src="./img/deactive.png" alt=""></a> -->
        <a href="./status_update?f_id=<?php echo $row['id'] ?>" onclick="return confirm('Kya aap is ko delete krna chahte hain?')">
            <img src="./img/deactive.png" alt="">
        </a>

      </td>
      </tr>
      <?php
  }
}
}
$conn->close();
} catch(PDOException $e) {
  echo "Connection failed: " . $e->getMessage();
}
        ?>
        </tbody>
        <tfoot>
        <tr>
        <th>Role</th>
        <th>Price</th>
        <th>Action</th>
        </tr>
        </tfoot>
    </table>
    </div>
    <!-- /.card-body -->
</div>
<!-- /.card -->

<?php include("./footer_table.php") ?>

