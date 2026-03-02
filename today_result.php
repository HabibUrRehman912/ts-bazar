<?php include("./header.php"); ?>

<section class="content">
  <div class="container-fluid">

    <div class="dash-card">
      <div class="dash-card-head d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center">
          <div class="dash-ico mr-2"><i class="fas fa-ticket-alt"></i></div>
          <div>
            <div class="dash-title">Today Tickets</div>
            <div class="dash-sub">Showing only today's records from tickets3</div>
          </div>
        </div>
      </div>

      <div class="dash-card-body">
        <div class="table-responsive">
          <table id="example1" class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>ID</th>
                <th>Src Destination</th>
                <th>Train</th>
                <th>Pay Mode</th>
                <th>MAC ID</th>
                <?php if($_SESSION['role'] == 'main_admin'){ ?>
                  <th>Key ID</th>
                <?php } ?>
                <th>IP Address</th>
                <th>TDate</th>
                <th>PNR</th>
                <th>IMG</th>
              </tr>
            </thead>

            <tbody>
              <?php
                $todaydate = date('Y-m-d');

                $query = "SELECT * FROM `tickets3`";
                $results = $conn->query($query);

                if ($results && $results->num_rows > 0) {
                  while ($rowpan = $results->fetch_assoc()) {

                    $todate  = $rowpan['tDate'];
                    $dataImg = $rowpan['img'];
                    $todate  = date("Y-m-d", strtotime($todate));

                    if ($todaydate == $todate) {
              ?>
                      <tr>
                        <td><?php echo (int)$rowpan['ID']; ?></td>
                        <td><?php echo htmlspecialchars($rowpan['SrcDest']); ?></td>
                        <td><?php echo htmlspecialchars($rowpan['TrainNo']); ?></td>
                        <td><?php echo htmlspecialchars($rowpan['PayMode']); ?></td>
                        <td>#######<?php // echo htmlspecialchars($rowpan['Macid']); ?></td>

                        <?php if($_SESSION['role'] == 'main_admin'){ ?>
                          <td><?php echo htmlspecialchars($rowpan['userid']); ?></td>
                        <?php } ?>

                        <td><?php echo htmlspecialchars($rowpan['ip']); ?></td>
                        <td><?php echo htmlspecialchars($rowpan['tDate']); ?></td>
                        <td><?php echo htmlspecialchars($rowpan['pnr']); ?></td>

                        <td style="min-width:160px;">
                          <?php 
                            if (!empty($dataImg)) {
                              echo '<img class="img-fluid rounded" style="max-width:150px; border:1px solid rgba(0,0,0,.12);" src="data:image/gif;base64,' . $dataImg . '" />';
                            } else {
                              echo "<span class='text-muted'>No Image</span>";
                            }
                          ?>
                        </td>
                      </tr>
              <?php
                    }
                  }
                }
              ?>
            </tbody>

            <tfoot>
              <tr>
                <th>ID</th>
                <th>Src Destination</th>
                <th>Train</th>
                <th>Pay Mode</th>
                <th>MAC ID</th>
                <?php if($_SESSION['role'] == 'main_admin'){ ?>
                  <th>Key ID</th>
                <?php } ?>
                <th>IP Address</th>
                <th>TDate</th>
                <th>PNR</th>
                <th>IMG</th>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>
    </div>

  </div>
</section>

<?php include("./footer_table.php"); ?>
