<?php include("./header.php") ?>
<?php include("./sister.php") ?>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Fetch data from the form
    $key = $_POST['key_id']; 
    $seller = $_POST['seller_id'];
    $ip = $_POST['IPaddress'];
    $ip = explode(':', $ip);
    // Plain text password
    // SQL query to insert data into the users table
    // $sql = "INSERT INTO users (user_name, password, role, status, created_by) VALUES ('$user_name', '$hashed_password', '$role', 1,". $_SESSION['user_id'].")";
    $sql = "INSERT INTO `detailsip`( `detsuper_key`, `detusr_key`, `detusr_name`, `detusr_ip`, `detusr_port`, `detusr_pass`) VALUES 
    ('$seller','$key','$ip[2]','$ip[0]','$ip[1]','$ip[3]')";
    
    if ($conn->query($sql) === TRUE) {
      echo "<script>alert('IP Successfully Added')</script>;";
  } else {
      if ($conn->errno == 1062) { // MySQL error code for duplicate entry
          echo "<script>alert('Error: IP already exists. Please choose a different')</script>";
      } else {
        echo "<script>alert('Error: " . $conn->error . "');</script>";
      }
  }

    
}
?>

<div class="card-header">
                <h3 class="card-title">Add New IP</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form id="quickForm" method="post" action="./add_proxy">
                <div class="card-body">
              
                  <div class="form-group">
                  <label for="selectUser" class="form-label">Select User</label>
        <select id="selectUser" name="key_id" class="form-control">
            <option selected>Select User</option>
            <?php 
                  
                    $id = $_SESSION['user_id'];
                    $query = "SELECT `user_id` FROM `details` WHERE `seller_id`= '$id' ORDER BY `user_id` ASC";
                    $result = $conn->query($query);
                
                    if ($result->num_rows > 0) {
                        // Output data of each row
                        while ($row = $result->fetch_assoc()) {
                          ?>
                            <option value="<?php echo $row['user_id']; ?>"><?php echo $row['user_id']; ?></option>                   

                          <?php
                      }
                    
                    }
               
                ?>
            
        </select>
                  </div>
                               
                  <div class="form-group">
                    <label for="inputCity" class="form-label">Add IP</label>
                    <input type="text" class="form-control" name="IPaddress" id="IPaddress" placeholder="IP:Port:Username:Password" required>
                    <small id="UserName" class="form-text text-warning">Please Input Data Format (000.00.00.00:0000:abcd:abcd123)</small>
                    <input type="hidden" class="form-control visually-hidden" name="seller_id" id="LogSuperID" value="<?php echo $_SESSION['user_id']; ?>">

                    </div>
                    <div class="form-group">
                        <button type="submit"  name="addnew_ip" class="btn btn-primary ">ADD IP</button>
                    </div>
              </form>
            



<div class="card">
              <div class="card-header">
                <h3 class="card-title">IP List</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                 <thead>
        <tr>
        <th>Key</th>
        <th>IP</th>
        <th>Port</th>
        <th>User Name</th>
        <th>Password</th>
        <th>Action</th>
        </tr>
        </thead>
        <tbody>
          <?php
try {
  
  // // Set the PDO error mode to exception
  // $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  
  // SQL query to fetch all users
  
    $sql = "SELECT d.*, u.user_name from detailsip d
    LEFT JOIN users u on u.id = d.detsuper_key
    WHERE d.detsuper_key = ". $_SESSION['user_id'].";";
  
  // else{
  //   $sql = "SELECT u1.*, u2.user_name as created_by2
  //   FROM users u1
  //   LEFT JOIN users u2 ON u1.created_by = u2.id
  //   WHERE u1.created_by = " . $_SESSION['user_id'];
  // }
  

  $result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Output data of each row
    while ($row = $result->fetch_assoc()) {
      ?>
      <tr>
      <td><?php echo $row['detusr_key'] ?></td>
      <td><?php echo $row['detusr_ip'] ?></td>
      <td><?php echo $row['detusr_port'] ?></td>
      <td><?php echo $row['detusr_name'] ?></td>
      <td><?php echo $row['detusr_pass'] ?></td>
      <td>
      <a href="./status_update?dp_id= <?php echo $row["detusr_id"]; ?>" class="btn btn-danger text-white" onclick="return confirm('Kya aap is ko delete krna chahte hain?');">Delete</a>
    
      
    </td>
      </tr>
      <?php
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
        <th>Key</th>
        <th>IP</th>
        <th>Port</th>
        <th>User Name</th>
        <th>Password</th>
        <th>Action</th>
        </tr>
        </tfoot>
    </table>
    </div>
    <!-- /.card-body -->
</div>
<!-- /.card -->

<?php include("./footer_table.php") ?>

