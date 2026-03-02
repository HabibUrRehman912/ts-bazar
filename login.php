<?php
include("config.php");
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Portal Login</title>

  <!-- Google Font -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="./plugins/fontawesome-free/css/all.min.css">
  <!-- icheck bootstrap -->
  <link rel="stylesheet" href="./plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- AdminLTE -->
  <link rel="stylesheet" href="./dist/css/adminlte.min.css">

<style>
:root{
  --bgA:#f7f8fc;
  --bgB:#eef2ff;
  --ink:#0f172a;
  --muted:#667085;
  --card:#ffffffcc;
  --border:rgba(15,23,42,.10);
  --shadow: 0 30px 80px rgba(2,6,23,.12);
  --p1:#6d28d9;
  --p2:#2563eb;
  --p3:#22c55e;
  --danger:#ef4444;
}

body.login-page{
  min-height:100vh;
  margin:0;
  font-family:"Source Sans Pro",sans-serif;
  display:flex;
  align-items:center;
  justify-content:center;
  color:var(--ink);
  background:
    radial-gradient(900px 500px at 15% 20%, rgba(109,40,217,.12), transparent 55%),
    radial-gradient(800px 500px at 85% 75%, rgba(37,99,235,.10), transparent 60%),
    linear-gradient(180deg, var(--bgA), var(--bgB));
  overflow:hidden;
}

/* abstract shapes */
.shape{
  position:absolute;
  border-radius:24px;
  filter: blur(0px);
  opacity:.9;
  z-index:0;
  transform:rotate(12deg);
  border:1px solid rgba(255,255,255,.55);
  background: linear-gradient(135deg, rgba(255,255,255,.55), rgba(255,255,255,.20));
  backdrop-filter: blur(10px);
  box-shadow: 0 18px 60px rgba(2,6,23,.10);
}
.shape.s1{ width:360px; height:220px; left:-90px; top:90px; }
.shape.s2{ width:420px; height:260px; right:-140px; top:-60px; }
.shape.s3{ width:520px; height:300px; right:-170px; bottom:-120px; opacity:.75; }

/* wrapper */
.auth-wrap{
  position:relative;
  z-index:1;
  width:960px;
  max-width:96%;
  display:grid;
  grid-template-columns: 1.1fr 1fr;
  gap:22px;
  align-items:stretch;
}

/* left panel */
.auth-hero{
  border-radius:28px;
  padding:34px;
  background: linear-gradient(135deg, rgba(109,40,217,.92), rgba(37,99,235,.88));
  color:#fff;
  box-shadow: var(--shadow);
  position:relative;
  overflow:hidden;
}
.hero-badge{
  display:inline-flex;
  align-items:center;
  gap:10px;
  padding:10px 14px;
  border-radius:999px;
  background: rgba(255,255,255,.16);
  border:1px solid rgba(255,255,255,.22);
  font-weight:700;
  letter-spacing:.2px;
}
.hero-title{
  margin:18px 0 8px;
  font-size:36px;
  font-weight:900;
  line-height:1.08;
}
.hero-sub{
  margin:0;
  color: rgba(255,255,255,.82);
  font-size:15px;
  max-width:42ch;
}
.hero-points{
  margin:18px 0 0;
  padding:0;
  list-style:none;
  display:grid;
  gap:10px;
}
.hero-points li{
  display:flex;
  gap:10px;
  align-items:flex-start;
  color: rgba(255,255,255,.90);
  font-size:14px;
}
.hero-points i{ margin-top:2px; opacity:.95; }

.auth-hero::after{
  content:"";
  position:absolute;
  inset:-120px -120px auto auto;
  width:380px;
  height:380px;
  border-radius:50%;
  background: radial-gradient(circle, rgba(34,197,94,.35), transparent 62%);
  filter: blur(2px);
  transform: rotate(18deg);
  opacity:.85;
}

/* right panel */
.auth-card{
  border-radius:28px;
  padding:30px 28px;
  background: var(--card);
  border:1px solid var(--border);
  backdrop-filter: blur(14px);
  box-shadow: var(--shadow);
}

.card-head{
  display:flex;
  align-items:center;
  justify-content:space-between;
  gap:10px;
  margin-bottom:14px;
}
.brand-mini{
  display:flex;
  align-items:center;
  gap:10px;
}
.brand-mark{
  width:42px; height:42px;
  border-radius:14px;
  display:grid; place-items:center;
  color:#fff;
  background: linear-gradient(135deg, var(--p1), var(--p2));
  box-shadow: 0 14px 40px rgba(37,99,235,.25);
}
.brand-mini h1{
  margin:0;
  font-size:16px;
  font-weight:900;
  letter-spacing:.4px;
}
.brand-mini p{
  margin:0;
  font-size:12px;
  color: var(--muted);
}

.card-msg{
  margin:10px 0 18px;
  color: var(--muted);
  font-size:13px;
}

/* fields */
.f-row{ margin-bottom:14px; }
.f-label{
  display:block;
  font-size:12px;
  color: var(--muted);
  margin-bottom:6px;
  font-weight:700;
}
.f-control{
  position:relative;
}
.f-control .ico{
  position:absolute;
  left:14px;
  top:50%;
  transform:translateY(-50%);
  color: rgba(15,23,42,.55);
  font-size:16px;
  pointer-events:none;
}
.f-control input{
  width:100%;
  height:46px;
  border-radius:14px;
  border:1px solid rgba(15,23,42,.12);
  background: rgba(255,255,255,.85);
  padding:0 14px 0 42px;
  font-size:14px;
  color: var(--ink);
  box-sizing:border-box;
}
.f-control input:focus{
  outline:none;
  border-color: rgba(37,99,235,.45);
  box-shadow: 0 0 0 5px rgba(37,99,235,.12);
}

/* actions */
#errorMessage{
  display:none;
  margin:10px 0 0;
  padding:10px 12px;
  border-radius:14px;
  font-size:13px;
  color:#7f1d1d;
  background: rgba(239,68,68,.12);
  border: 1px solid rgba(239,68,68,.22);
}

.btn-primaryX{
  width:100%;
  height:46px;
  border-radius:14px;
  border:none;
  cursor:pointer;
  font-weight:900;
  letter-spacing:.3px;
  color:#fff;
  background: linear-gradient(90deg, var(--p1), var(--p2));
  box-shadow: 0 18px 44px rgba(37,99,235,.22);
}
.btn-primaryX:hover{ transform: translateY(-1px); }

.btn-ghostX{
  width:100%;
  height:44px;
  border-radius:14px;
  border:1px dashed rgba(15,23,42,.18);
  background: rgba(255,255,255,.65);
  color: var(--ink);
  font-weight:800;
  margin-top:12px;
}

.hrX{
  margin:18px 0;
  border:none;
  height:1px;
  background: rgba(15,23,42,.10);
}

.linkBox{
  display:flex;
  gap:10px;
  align-items:center;
  justify-content:space-between;
  padding:12px 12px;
  border-radius:16px;
  border:1px solid rgba(15,23,42,.10);
  background: rgba(255,255,255,.70);
}
.linkBox a{
  text-decoration:none;
  font-weight:900;
  color: rgba(37,99,235, .95);
}
.linkBox small{ color: var(--muted); font-weight:700; }

@media(max-width:900px){
  .auth-wrap{ grid-template-columns: 1fr; }
}
</style>
</head>

<body class="hold-transition login-page">

  <div class="shape s1"></div>
  <div class="shape s2"></div>
  <div class="shape s3"></div>

  <div class="auth-wrap">

    <!-- LEFT HERO -->
    <section class="auth-hero">
      <div class="hero-badge">
        <i class="fas fa-shield-alt"></i>
        <span>Secure Access Portal</span>
      </div>

      <h2 class="hero-title">Sign in to manage your workspace</h2>
      <p class="hero-sub">
        Use your authorized credentials to continue. If demo access is enabled, you can generate a short-term key.
      </p>

      <ul class="hero-points">
        <li><i class="fas fa-check-circle"></i> Consistent layout across all pages (header/footer/theme)</li>
        <li><i class="fas fa-bolt"></i> Fast, responsive and clean UI components</li>
        <li><i class="fas fa-lock"></i> Focused login flow with clear feedback states</li>
      </ul>
    </section>

    <!-- RIGHT CARD -->
    <section class="auth-card">

      <div class="card-head">
        <div class="brand-mini">
          <div class="brand-mark"><i class="fas fa-user-shield"></i></div>
          <div>
            <h1>Account Login</h1>
            <p>Enter credentials to continue</p>
          </div>
        </div>
        <div style="text-align:right;">
          <div style="font-weight:900; font-size:12px; color:rgba(15,23,42,.7);">v2</div>
          <div style="font-size:11px; color:var(--muted); font-weight:700;">panel</div>
        </div>
      </div>

      <div class="card-msg">Sign in to start your session.</div>

      <form action="./login" method="post" autocomplete="off">
        <div class="f-row">
          <label class="f-label">Username</label>
          <div class="f-control">
            <span class="ico fas fa-user"></span>
            <input type="text" name="username" placeholder="Enter username" required>
          </div>
        </div>

        <div class="f-row">
          <label class="f-label">Password</label>
          <div class="f-control">
            <span class="ico fas fa-lock"></span>
            <input type="password" name="password" placeholder="Enter password" required>
          </div>
        </div>

        <p id="errorMessage"></p>

        <button type="submit" class="btn-primaryX">Continue</button>
      </form>

      <?php
      $allow = $conn->query("SELECT allow_demo FROM app_settings WHERE id = 1")
                    ->fetch_assoc()['allow_demo'];
      if ($allow) {
      ?>
        <button type="button" id="openDemoModal" class="btn-ghostX">
          <i class="fas fa-key"></i> Generate 2-Day Demo Key
        </button>
      <?php } ?>

      <div class="hrX"></div>

      <div class="linkBox">
        <small>Need the package?</small>
        <a href="https://www.mediafire.com/file/54pf4m2xykqyb5e/SpaceX_V2.0.zip/file">
          Download zip <i class="fas fa-download"></i>
        </a>
      </div>

    </section>
  </div>

<script>
  const urlParams = new URLSearchParams(window.location.search);
  const errorMessage = urlParams.get("err");
  const errorEl = document.getElementById("errorMessage");
  if (errorMessage) {
    errorEl.style.display = "block";
    errorEl.textContent = errorMessage;
    errorEl.style.animation = "shake .35s ease";
  }
</script>

<!-- Demo Modal (logic same, only look will be fine even if inline styles stay) -->
<div id="demoModal" style="display:none; position:fixed; inset:0; background:rgba(2,6,23,0.65); z-index:9999;">
  <div style="
      width:420px; max-width:92%;
      margin:10vh auto; padding:22px;
      background:rgba(255,255,255,0.92);
      border:1px solid rgba(15,23,42,0.10);
      border-radius:18px; color:#0f172a;
      box-shadow:0 25px 70px rgba(2,6,23,0.25);
      position:relative;
      animation: popIn .25s ease;
  ">
    <style>
      @keyframes popIn { from {transform:scale(.96); opacity:0;} to {transform:scale(1); opacity:1;} }
    </style>

    <h4 style="margin:0 0 12px; font-weight:900; color:#111827;">Create Demo Key</h4>

    <label style="font-size:12px; color:#667085; font-weight:800;">Client Name (optional)</label>
    <input id="demoClientName" type="text" placeholder="demo_user"
      style="
        width:100%; height:44px; margin-top:6px;
        border-radius:12px; border:1px solid rgba(15,23,42,0.14);
        background:rgba(255,255,255,0.95); color:#0f172a; padding:0 12px;
        box-sizing:border-box;
      "/>

    <button id="createDemoBtn" class="btn-primaryX" style="margin-top:12px; height:44px;">
      Generate Key
    </button>

    <div id="demoResult" style="margin-top:14px; display:none;">
      <div style="font-size:12px; color:#667085; margin-bottom:6px; font-weight:800;">Your Demo Key</div>

      <div style="
          display:flex; gap:8px; align-items:center;
          background:rgba(2,6,23,0.04);
          padding:10px; border-radius:12px;
          border:1px solid rgba(15,23,42,0.10);
      ">
        <input id="demoKeyBox" readonly
          style="
            flex:1; background:transparent; border:none; color:#0f172a;
            font-weight:900; letter-spacing:1px; font-size:14px;
            outline:none;
          " />
        <button id="copyDemoBtn"
          style="
            background:linear-gradient(90deg,#6d28d9,#2563eb); border:none; color:#fff;
            padding:8px 12px; border-radius:10px; font-weight:900;
            cursor:pointer;
          ">Copy</button>
      </div>

      <div id="demoExpiry" style="margin-top:8px; font-size:12px; color:#667085; font-weight:700;"></div>
    </div>

    <div id="demoError" style="margin-top:10px; color:#b91c1c; font-size:13px; font-weight:700;"></div>

    <button id="closeDemoModal"
      style="
        position:absolute; top:10px; right:10px;
        background:rgba(2,6,23,0.04); border:1px solid rgba(15,23,42,0.10);
        color:#334155; width:34px; height:34px; border-radius:10px;
        font-size:18px; cursor:pointer;
      ">&times;</button>
  </div>
</div>

<script>
  // Modal controls
  const demoModal = document.getElementById("demoModal");
  const openDemoModal = document.getElementById("openDemoModal");
  const closeDemoModal = document.getElementById("closeDemoModal");

  if(openDemoModal){
    openDemoModal.onclick = () => {
      demoModal.style.display = "block";
      document.getElementById("demoError").textContent = "";
      document.getElementById("demoResult").style.display = "none";
    };
  }
  closeDemoModal.onclick = () => demoModal.style.display = "none";
  demoModal.onclick = (e) => { if(e.target === demoModal) demoModal.style.display = "none"; };

  // Create demo key via AJAX
  const createBtn = document.getElementById("createDemoBtn");
  createBtn.onclick = async () => {
    createBtn.disabled = true;
    createBtn.textContent = "Generating...";

    const clientName = document.getElementById("demoClientName").value.trim() || "demo_user";

    try {
      const res = await fetch("create_demo_key.php", {
        method: "POST",
        headers: {
          "Content-Type": "application/x-www-form-urlencoded",
          "X-Requested-With": "XMLHttpRequest",
          "Accept": "application/json"
        },
        body: new URLSearchParams({client_name: clientName})
      });

      const data = await res.json();

      if(!data.ok){
        document.getElementById("demoError").textContent = data.msg || "Failed to create key.";
      } else {
        document.getElementById("demoError").textContent = "";
        document.getElementById("demoResult").style.display = "block";
        document.getElementById("demoKeyBox").value = data.key;
        document.getElementById("demoExpiry").textContent = "Expires on: " + data.expiry;
      }
    } catch (err) {
      document.getElementById("demoError").textContent = "Network error. Try again.";
    }

    createBtn.disabled = false;
    createBtn.textContent = "Generate Key";
  };

  // Copy key
  document.getElementById("copyDemoBtn").onclick = async () => {
    const key = document.getElementById("demoKeyBox").value;
    await navigator.clipboard.writeText(key);
    document.getElementById("copyDemoBtn").textContent = "Copied!";
    setTimeout(()=> document.getElementById("copyDemoBtn").textContent="Copy", 1200);
  };
</script>

</body>
</html>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

  $username = strtolower($_POST['username']);
  $password = $_POST['password'];

  $sql = "SELECT * FROM users WHERE user_name = '$username'";
  $result = $conn->query($sql);

  if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();

    if (password_verify($password, $row['password'])) {

      $rolee = $row['role'];

      if($rolee!='main_admin') {
        $duesss =$row['wallet_balance']; 

        if($duesss>0) {
          $userId =  $row['id']; 
          $sqlQuer= "";

          switch($rolee) {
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
          }

          $resultSub = $conn->query($sqlQuer);

          if ($resultSub && $resultSub->num_rows > 0) {

            $registration = $row['registration'];
            $registrationDate = new DateTime($registration); 
            $currentDate = new DateTime(); 
            $interval = $currentDate->diff($registrationDate); 
            $daysDifference = $interval->days;

            if(
              ($rolee=="seller" && $daysDifference>1) || 
              ($rolee=="super" && $daysDifference>2) || 
              ($rolee=="admin" && $daysDifference>3) || 
              ($rolee=="master_admin" && $daysDifference>4)
            ) {
              echo "<script>alert('AAP AAPNA DUE CLEAR KARBAYE NHI TO AAPKA PANNEL KA CONTROL DUSRE SELLER KO DEKAR USS SELLER KA NUMBER SHOW KARBA DUGA APKE USER K PASS');</script>";
              exit;
            }
          } 
        }
      }

      $_SESSION['user_id'] = $row['id'];
      $_SESSION['username'] = $row['user_name'];
      $_SESSION['role']= $row['role'];
      $_SESSION['wallet_balance']= $row['wallet_balance'];

      if ($row['status'] == 1) {
        header("Location: home");
      } else {
        echo "<script>alert('AAP AAPNA DUE CLEAR KARBAYE NHI TO AAPKA PANNEL KA CONTROL DUSRE SELLER KO DEKAR USS SELLER KA NUMBER SHOW KARBA DUGA APKE USER K PASS');</script>";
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
