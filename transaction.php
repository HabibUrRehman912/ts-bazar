<?php include("./header.php"); ?>

<section class="content">
  <div class="container-fluid">

    <div class="dash-card">
      <div class="dash-card-head d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center">
          <div class="dash-ico mr-2"><i class="fas fa-exchange-alt"></i></div>
          <div>
            <div class="dash-title">All Transaction</div>
            <div class="dash-sub">Payment history</div>
          </div>
        </div>
      </div>

      <div class="dash-card-body">
        <div class="table-responsive">
          <table id="example1" class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>Sender</th>
                <th>Receiver</th>
                <th>Amount</th>
                <th>Send Date</th>
                <th>Received Date</th>
                <th>Status</th>
              </tr>
            </thead>

            <tbody>
              <?php
              try {

                $sql = "SELECT p.*, u1.user_name as 'Sender', u2.user_name as 'Receiver'
                        FROM payment_history p
                        LEFT JOIN users u1 on u1.id = p.sender_id
                        LEFT JOIN users u2 on u2.id = p.receiver_id;";

                $result = $conn->query($sql);

                if ($result && $result->num_rows > 0) {
                  while ($row = $result->fetch_assoc()) {
                    $status = strtolower($row['status']);
              ?>
                    <tr>
                      <td><?php echo $row['Sender']; ?></td>
                      <td><?php echo $row['Receiver']; ?></td>
                      <td><?php echo $row['amount_paid']; ?></td>
                      <td><?php echo $row['payment_date']; ?></td>
                      <td><?php echo $row['receive_date']; ?></td>
                      <td>
                        <?php if ($status == 'pending') { ?>
                          <span class="badge badge-warning">Pending</span>
                        <?php } else { ?>
                          <span class="badge badge-success"><?php echo ucfirst($status); ?></span>
                        <?php } ?>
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
                <th>Sender</th>
                <th>Receiver</th>
                <th>Amount</th>
                <th>Send Date</th>
                <th>Received Date</th>
                <th>Status</th>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>
    </div>

  </div>
</section>

<?php include("./footer_table.php"); ?>
