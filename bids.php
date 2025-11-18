<?php
// ✅ 確保 session 永遠啟動
if (session_status() == PHP_SESSION_NONE) { session_start(); }
include("db.php");

// ✅ 防止 username 未定義
$username = isset($_SESSION['username']) ? trim($_SESSION['username']) : '';
$role = isset($_SESSION['role']) ? $_SESSION['role'] : '';

if(empty($username)){
    header("Location: login.php");
    exit;
}

// ✅ 專案 ID 防呆
$pid = isset($_GET['pid']) ? intval($_GET['pid']) : 0;
if($pid <= 0){
    die("<p class='error'>⚠️ 無效的專案 ID。</p>");
}

// ✅ 查詢專案資訊
$proj = $conn->query("SELECT * FROM projects WHERE id=$pid")->fetch_assoc();
$assigned_worker = $proj['assigned_worker'] ?? null;

// ✅ 接案人送出報價
if(isset($_POST['submit']) && $role == 'worker'){
    $price = $_POST['price'];
    $note = $_POST['note'];

    $sql = "INSERT INTO bids (project_id, worker, bid_amount, note, created_at)
            VALUES ('$pid', '$username', '$price', '$note', NOW())";

    if($conn->query($sql) === TRUE){
        echo "<p class='success'>✅ 報價成功！</p>";
        $conn->query("UPDATE projects SET status='bidding' WHERE id='$pid'");
        echo "<meta http-equiv='refresh' content='1'>";
    } else {
        echo "<p class='error'>❌ 錯誤：" . $conn->error . "</p>";
    }
}

// ✅ 委託人接受報價
if(isset($_GET['accept']) && $role == 'client'){
    $worker = $_GET['accept'];
    $conn->query("UPDATE projects SET worker='$worker', status='accepted' WHERE id='$pid'");
    echo "<p class='success'>✅ 已接受「$worker」的報價！</p>";
    echo "<meta http-equiv='refresh' content='1'>";
}

// ✅ 委託人退件
if(isset($_GET['reject']) && $role == 'client'){
    $conn->query("UPDATE projects SET worker=NULL, status='rejected' WHERE id='$pid'");
    echo "<p class='error'>❌ 已退件！</p>";
    echo "<meta http-equiv='refresh' content='1'>";
}

// ✅ 接案人接受 / 拒絕 被指派的專案
if($role == 'worker'){
    if(isset($_GET['accept_task'])){
        $conn->query("UPDATE projects SET worker='$username', status='accepted' WHERE id='$pid' AND assigned_worker='$username'");
        echo "<p class='success'>✅ 你已接受此專案！</p>";
        echo "<meta http-equiv='refresh' content='1'>";
    }
    if(isset($_GET['reject_task'])){
        $conn->query("UPDATE projects SET status='rejected' WHERE id='$pid' AND assigned_worker='$username'");
        echo "<p class='error'>❌ 你已拒絕此專案！</p>";
        echo "<meta http-equiv='refresh' content='1'>";
    }
}
?>

<!DOCTYPE html>
<html lang="zh-Hant">
<head>
<meta charset="utf-8">
<title>報價管理</title>
<style>
  body {
    font-family: "Poppins", "Microsoft JhengHei", sans-serif;
    background: linear-gradient(135deg, #f1f8ff, #ffffff);
    margin: 0;
    padding: 0;
    text-align: center;
  }

  header {
    background: #1565c0;
    color: white;
    padding: 15px 40px;
    text-align: left;
  }

  a {
    color: #1565c0;
    text-decoration: none;
    font-weight: 600;
  }

  a:hover {
    color: #0d47a1;
    text-decoration: underline;
  }

  h2 {
    color: #0d47a1;
    margin-top: 30px;
  }

  h3 {
    color: #1565c0;
    margin-top: 20px;
  }

  table {
    border-collapse: collapse;
    width: 80%;
    margin: 25px auto;
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
  }

  th, td {
    border: 1px solid #e0e0e0;
    padding: 12px;
    text-align: center;
  }

  th {
    background: #e3f2fd;
    color: #0d47a1;
  }

  tr:nth-child(even) {
    background: #f9f9f9;
  }

  form {
    margin-top: 20px;
    background: #fff;
    display: inline-block;
    padding: 25px 40px;
    border-radius: 10px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.05);
  }

  input, textarea, button {
    width: 100%;
    padding: 10px;
    margin: 8px 0;
    border: 1px solid #ccc;
    border-radius: 6px;
    box-sizing: border-box;
  }

  button {
    background-color: #1565c0;
    color: white;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
  }

  button:hover {
    background-color: #0d47a1;
  }

  .success {
    color: #2e7d32;
    font-weight: bold;
  }

  .error {
    color: #c62828;
    font-weight: bold;
  }
</style>
</head>

<body>
  <header>
    <a href="<?php echo $role=='client' ? 'dashboard_client.php' : 'dashboard_worker.php'; ?>" style="color:white;">← 返回首頁</a>
  </header>

  <h2>💰 專案報價管理</h2>

  <?php
  // ✅ 如果是委託人，顯示所有報價 + 接受 / 退件 按鈕
  if($role == 'client'){
      echo "<h3>📋 專案編號：$pid 的所有報價</h3>";
      $res = $conn->query("SELECT * FROM bids WHERE project_id='$pid'");
      
      if($res->num_rows > 0){
          echo "<table>
                  <tr><th>接案人</th><th>報價金額</th><th>備註</th><th>時間</th><th>操作</th></tr>";
          while($r = $res->fetch_assoc()){
              echo "<tr>
                      <td>{$r['worker']}</td>
                      <td>{$r['bid_amount']}</td>
                      <td>{$r['note']}</td>
                      <td>{$r['created_at']}</td>
                      <td>
                        <a href='bids.php?pid=$pid&accept={$r['worker']}'><button>✅ 接受</button></a>
                        <a href='bids.php?pid=$pid&reject=1'><button style='background:#c62828'>❌ 退件</button></a>
                      </td>
                    </tr>";
          }
          echo "</table>";
      } else {
          echo "<p>目前還沒有報價。</p>";
      }
  }

  // ✅ 如果是接案人
  elseif($role == 'worker'){
      // 被指派者可直接決定是否接案
      if(!empty($assigned_worker) && $assigned_worker == $username && $proj['status']=='open'){
          echo "<h3>📌 你被指派到這個專案</h3>
                <a href='bids.php?pid=$pid&accept_task=1'><button>✅ 接受專案</button></a>
                <a href='bids.php?pid=$pid&reject_task=1'><button style='background:#c62828;'>❌ 拒絕專案</button></a>";
      }
      // 不是被指派者 → 可自行報價
      elseif(empty($assigned_worker)){
  ?>
  <h3>📝 提出報價</h3>
  <form method="POST">
    <label>報價金額：</label>
    <input type="number" name="price" required><br>
    <label>備註：</label>
    <textarea name="note" placeholder="可補充說明時程或細節..."></textarea><br>
    <button type="submit" name="submit">送出報價</button>
  </form>
  <?php
      } else {
          echo "<p>⚠️ 你不是此專案的指派對象，無法操作。</p>";
      }
  }
  ?>
</body>
</html>






