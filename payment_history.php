<?php
include("./header.php");
include("./sister.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $priceRaw = $_POST['price'] ?? null;
    if (!is_numeric($priceRaw)) {
        echo "<script>alert('Invalid amount');</script>";
        exit;
    }
    $price = (float)$priceRaw;
    if ($price <= 0) {
        echo "<script>alert('Amount must be greater than 0');</script>";
        exit;
    }

    $sender = (int)$_SESSION['user_id'];

    // receiver = top operator (main_admin) so payment goes directly upward
    $receiver = 0;

    $stmt = $conn->prepare("SELECT id FROM users WHERE role = 'main_admin' ORDER BY id ASC LIMIT 1");
    $stmt->execute();
    $stmt->bind_result($receiver);
    $stmt->fetch();
    $stmt->close();

    // Fallback: highest parent in hierarchy for current sender
    if ((int)$receiver <= 0) {
        $currentUser = $sender;
        $loopGuard = 0;

        while ($loopGuard < 20) {
            $loopGuard++;
            $stmt = $conn->prepare("SELECT created_by FROM users WHERE id = ? LIMIT 1");
            $stmt->bind_param("i", $currentUser);
            $stmt->execute();
            $stmt->bind_result($createdBy);

            if (!$stmt->fetch()) {
                $stmt->close();
                break;
            }
            $stmt->close();

            if ((int)$createdBy <= 0 || (int)$createdBy === (int)$currentUser) {
                $receiver = $currentUser;
                break;
            }

            $receiver = (int)$createdBy;
            $currentUser = (int)$createdBy;
        }
    }

    if ((int)$receiver <= 0 || (int)$receiver === (int)$sender) {
        echo "<script>alert('Could not resolve receiver');</script>";
        exit;
    }

    $conn->begin_transaction();

    try {
        // lock wallet
        $stmt = $conn->prepare("SELECT wallet_balance FROM users WHERE id = ? FOR UPDATE");
        $stmt->bind_param("i", $sender);
        $stmt->execute();
        $stmt->bind_result($wallet_balance);
        if (!$stmt->fetch()) {
            throw new Exception("Wallet not found for user.");
        }
        $stmt->close();

        // pending sum
        $stmt = $conn->prepare("
            SELECT COALESCE(SUM(amount_paid), 0)
            FROM payment_history
            WHERE sender_id = ? AND receiver_id = ? AND status = 'pending'
            FOR UPDATE
        ");
        $stmt->bind_param("ii", $sender, $receiver);
        $stmt->execute();
        $stmt->bind_result($pending_sum);
        $stmt->fetch();
        $stmt->close();

        $available = (float)$wallet_balance - (float)$pending_sum;

        if ($available <= 0) {
            throw new Exception("Insufficient available balance (reserved by pending requests).");
        }
        if ($price > $available) {
            throw new Exception("Requested amount exceeds available balance. Available: ".$available);
        }

        // prevent duplicate pending exact amount
        $stmt = $conn->prepare("
            SELECT id
            FROM payment_history
            WHERE sender_id = ? AND receiver_id = ? AND amount_paid = ? AND status = 'pending'
            LIMIT 1
        ");
        $stmt->bind_param("iid", $sender, $receiver, $price);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $stmt->close();
            throw new Exception("A pending request for this exact amount already exists.");
        }
        $stmt->close();

        // insert pending request
        $stmt = $conn->prepare("
            INSERT INTO payment_history (sender_id, receiver_id, amount_paid, status, payment_date)
            VALUES (?, ?, ?, 'pending', NOW())
        ");
        $stmt->bind_param("iid", $sender, $receiver, $price);
        if (!$stmt->execute()) {
            throw new Exception("Insert failed: ".$conn->error);
        }
        $stmt->close();

        $conn->commit();
        echo "<script>alert('Payment request added successfully. Reserved from available balance.');</script>";

    } catch (Throwable $e) {
        $conn->rollback();
        echo "<script>alert('Error: ".htmlspecialchars($e->getMessage(), ENT_QUOTES)."');</script>";
    }
}
?>

<section class="content">
  <div class="container-fluid">

    <!-- ADD PAYMENT -->
    <div class="dash-card">
      <div class="dash-card-head d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center">
          <div class="dash-ico mr-2"><i class="fas fa-paper-plane"></i></div>
          <div>
            <div class="dash-title">Add New Payment</div>
            <div class="dash-sub">Send payment request</div>
          </div>
        </div>
      </div>

      <div class="dash-card-body">
        <form id="quickForm" method="post" action="./payment_history">
          <div class="row align-items-end">

            <div class="col-md-6">
              <div class="form-group">
                <label>Amount</label>
                <input type="number" step="0.01" name="price" class="form-control"
                       value="<?php echo $_SESSION['wallet_balance']; ?>"
                       placeholder="Enter Amount" required>
                <small class="form-text text-muted">
                  Your current wallet balance:
                  <b><?php echo $_SESSION['wallet_balance']; ?></b>
                </small>
              </div>
            </div>

            <div class="col-md-6 text-right">
              <button type="submit" class="btn btn-pro">
                <i class="fas fa-paper-plane mr-1"></i> Send Request
              </button>
            </div>

          </div>
        </form>
      </div>
    </div>

    <!-- PAYMENT HISTORY -->
    <div class="dash-card mt-3">
      <div class="dash-card-head d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center">
          <div class="dash-ico mr-2"><i class="fas fa-history"></i></div>
          <div>
            <div class="dash-title">Payment History</div>
            <div class="dash-sub">All requests & approvals</div>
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
                $sql = "
                  SELECT p.*,
                         u1.user_name as Sender,
                         u2.user_name as Receiver
                  FROM payment_history p
                  LEFT JOIN users u1 on u1.id = p.sender_id
                  LEFT JOIN users u2 on u2.id = p.receiver_id
                  WHERE p.sender_id = ".$_SESSION['user_id']."
                     OR p.receiver_id = ".$_SESSION['user_id']."
                  ORDER BY p.id DESC
                ";

                $result = $conn->query($sql);

                if ($result && $result->num_rows > 0) {
                  while ($row = $result->fetch_assoc()) {
                    $isPending  = ($row['status'] == 'pending');
                    $isReceiver = ((int)$row['receiver_id'] === (int)$_SESSION['user_id']);
              ?>
                    <tr>
                      <td><?php echo htmlspecialchars($row['Sender']); ?></td>
                      <td><?php echo htmlspecialchars($row['Receiver']); ?></td>
                      <td><?php echo htmlspecialchars($row['amount_paid']); ?></td>
                      <td><?php echo htmlspecialchars($row['payment_date']); ?></td>
                      <td><?php echo htmlspecialchars($row['receive_date']); ?></td>

                      <td>
                        <?php if ($isReceiver && $isPending) { ?>
                          <a class="btn btn-sm btn-pro" href="./status_update?p_id=<?php echo (int)$row['id']; ?>">
                            Approve Pending
                          </a>
                        <?php } else { ?>
                          <?php if ($isPending) { ?>
                            <span class="badge badge-warning">Pending</span>
                          <?php } else { ?>
                            <span class="badge badge-success"><?php echo ucfirst($row['status']); ?></span>
                          <?php } ?>
                        <?php } ?>
                      </td>
                    </tr>
              <?php
                  }
                }
                $conn->close();
              } catch (Throwable $e) {
                echo "<tr><td colspan='6'>Connection failed: ".htmlspecialchars($e->getMessage(),ENT_QUOTES)."</td></tr>";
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
